<?php

namespace App\Domain\Security\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Domain\Security\Services\EnkripsiService;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BackupAction
{
    public function __construct(
        private readonly EnkripsiService $encryption,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Create an encrypted backup snapshot on private storage and record an audit log.
     *
     * @return array{backup_id: string, path: string, checksum: string, tables_count: int, created_at: string}
     */
    public function execute(User $actor, string $label = 'manual'): array
    {
        $backupId = (string) Str::uuid();
        $createdAt = now('UTC')->format('Y-m-d\TH:i:s.u\Z');
        $connection = DB::getDefaultConnection();

        $tables = Schema::getTableListing();
        sort($tables);

        $rowCounts = [];
        foreach ($tables as $table) {
            $rowCounts[$table] = DB::table($table)->count();
        }

        $body = [
            'backup_id' => $backupId,
            'label' => $label,
            'created_at' => $createdAt,
            'actor_id' => $actor->id,
            'database_connection' => $connection,
            'tables' => $rowCounts,
        ];

        $bodyJson = json_encode($body, JSON_THROW_ON_ERROR);
        $checksum = hash('sha256', $bodyJson);

        $envelope = json_encode([
            'version' => 1,
            'checksum' => $checksum,
            'body' => $body,
        ], JSON_THROW_ON_ERROR);

        $dir = trim((string) config('akulolos.security.backup_directory', 'backups'), '/');
        $filename = sprintf('%s/akulolos-%s-%s.enc', $dir, now('UTC')->format('Ymd-His'), substr($backupId, 0, 8));

        $this->encryption->storeEncrypted($filename, $envelope);

        $this->audit->log(
            action: 'm21.backup.created',
            resourceType: 'backup',
            resourceId: $backupId,
            actor: $actor,
            metadata: [
                'path' => $filename,
                'checksum' => $checksum,
                'tables_count' => count($tables),
                'label' => $label,
            ],
        );

        return [
            'backup_id' => $backupId,
            'path' => $filename,
            'checksum' => $checksum,
            'tables_count' => count($tables),
            'created_at' => $createdAt,
        ];
    }

    /**
     * List encrypted backup files stored on private storage.
     *
     * @return list<array{path: string, size_bytes: int, last_modified: int}>
     */
    public function listBackups(): array
    {
        $disk = $this->encryption->resolvePrivateDisk();
        $dir = trim((string) config('akulolos.security.backup_directory', 'backups'), '/');
        $storage = Storage::disk($disk);

        if (! $storage->exists($dir)) {
            return [];
        }

        $files = array_values(array_filter(
            $storage->files($dir),
            static fn (string $file): bool => str_ends_with($file, '.enc')
        ));

        rsort($files);

        return array_map(static fn (string $file): array => [
            'path' => $file,
            'size_bytes' => $storage->size($file),
            'last_modified' => $storage->lastModified($file),
        ], $files);
    }
}
