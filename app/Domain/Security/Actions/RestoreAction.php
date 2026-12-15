<?php

namespace App\Domain\Security\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Domain\Security\Services\EnkripsiService;
use App\Models\SecurityIncident;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use InvalidArgumentException;
use JsonException;
use RuntimeException;

class RestoreAction
{
    public const REQUIRED_CONFIRMATION = 'RESTORE_VERIFIED';

    public function __construct(
        private readonly EnkripsiService $encryption,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Verify and decrypt a private backup artifact for restore readiness without blindly overwriting production data.
     *
     * @return array{backup_id: string, path: string, checksum: string, tables_count: int, verified_at: string}
     */
    public function verify(User $actor, string $path, string $confirmation): array
    {
        if ($confirmation !== self::REQUIRED_CONFIRMATION) {
            $this->audit->log(
                action: 'm21.restore.rejected',
                resourceType: 'backup',
                resourceId: $path,
                actor: $actor,
                metadata: ['reason' => 'missing_confirmation'],
            );

            throw new InvalidArgumentException('Restore verification requires explicit confirmation.');
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');
        $dir = trim((string) config('akulolos.security.backup_directory', 'backups'), '/');

        if (str_contains($normalizedPath, '..') || ! str_starts_with($normalizedPath, $dir.'/')) {
            throw new InvalidArgumentException('Invalid backup path.');
        }

        try {
            $plaintext = $this->encryption->readEncrypted($normalizedPath);
            /** @var array<string, mixed> $envelope */
            $envelope = json_decode($plaintext, true, 512, JSON_THROW_ON_ERROR);
        } catch (DecryptException|JsonException|RuntimeException $e) {
            $this->recordFailure($actor, $normalizedPath, $e->getMessage());

            throw new RuntimeException('Backup decryption or parsing failed.', previous: $e);
        }

        $checksum = $envelope['checksum'] ?? null;
        $body = $envelope['body'] ?? null;

        if (! is_string($checksum) || ! is_array($body)) {
            $this->recordFailure($actor, $normalizedPath, 'Malformed backup envelope.');

            throw new RuntimeException('Malformed backup envelope.');
        }

        $computedChecksum = hash('sha256', json_encode($body, JSON_THROW_ON_ERROR));
        if (! hash_equals($checksum, $computedChecksum)) {
            $this->recordFailure($actor, $normalizedPath, 'Backup checksum mismatch.');

            throw new RuntimeException('Backup integrity check failed (checksum mismatch).');
        }

        $backupId = (string) ($body['backup_id'] ?? $normalizedPath);
        $tables = is_array($body['tables'] ?? null) ? $body['tables'] : [];
        $verifiedAt = now('UTC')->format('Y-m-d\TH:i:s.u\Z');

        $this->audit->log(
            action: 'm21.restore.verified',
            resourceType: 'backup',
            resourceId: $backupId,
            actor: $actor,
            metadata: [
                'path' => $normalizedPath,
                'checksum' => $checksum,
                'tables_count' => count($tables),
            ],
        );

        return [
            'backup_id' => $backupId,
            'path' => $normalizedPath,
            'checksum' => $checksum,
            'tables_count' => count($tables),
            'verified_at' => $verifiedAt,
        ];
    }

    private function recordFailure(User $actor, string $path, string $reason): void
    {
        SecurityIncident::query()->create([
            'category' => 'backup_integrity',
            'severity' => 'high',
            'status' => 'open',
            'details' => "Restore verification failed for [{$path}]: {$reason}",
            'detected_at' => now('UTC'),
        ]);

        $this->audit->log(
            action: 'm21.restore.failed',
            resourceType: 'backup',
            resourceId: $path,
            actor: $actor,
            metadata: ['reason' => $reason],
        );
    }
}
