<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Consent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ConsentAction
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * @return array<string, array{label: string, required: bool, active_version: string}>
     */
    public function configuredPurposes(): array
    {
        /** @var array<string, array{label: string, required: bool, active_version: string}> $purposes */
        $purposes = config('akulolos.identity.consent_purposes', []);

        if (isset($purposes['terms_privacy'])) {
            $purposes['terms_privacy']['active_version'] = (string) config(
                'akulolos.identity.active_consent_version',
                $purposes['terms_privacy']['active_version']
            );
        }

        return $purposes;
    }

    /**
     * @return array{
     *     purposes: list<array{purpose: string, label: string, required: bool, active_version: string, granted_version: string|null, is_granted: bool, granted_at: string|null}>,
     *     history: list<array{id: int, purpose: string, version: string, granted_at: string, revoked_at: string|null}>
     * }
     */
    public function summaryForUser(User $user): array
    {
        $configured = $this->configuredPurposes();

        $allRecords = Consent::query()
            ->where('user_id', $user->id)
            ->orderByDesc('granted_at')
            ->orderByDesc('id')
            ->get();

        $activeByPurpose = $allRecords
            ->whereNull('revoked_at')
            ->keyBy('purpose');

        $purposesSummary = [];
        foreach ($configured as $purposeKey => $meta) {
            /** @var Consent|null $active */
            $active = $activeByPurpose->get($purposeKey);

            $purposesSummary[] = [
                'purpose' => $purposeKey,
                'label' => $meta['label'],
                'required' => $meta['required'],
                'active_version' => $meta['active_version'],
                'granted_version' => $active?->version,
                'is_granted' => $active !== null,
                'granted_at' => $active?->granted_at?->toISOString(),
            ];
        }

        $history = $allRecords
            ->take(20)
            ->values()
            ->map(static fn (Consent $record): array => [
                'id' => $record->id,
                'purpose' => $record->purpose,
                'version' => $record->version,
                'granted_at' => $record->granted_at->toISOString(),
                'revoked_at' => $record->revoked_at?->toISOString(),
            ])
            ->all();

        return [
            'purposes' => $purposesSummary,
            'history' => $history,
        ];
    }

    public function grant(User $user, string $purpose, string $version): Consent
    {
        $configured = $this->configuredPurposes();
        if (! isset($configured[$purpose])) {
            throw new InvalidArgumentException("Tujuan persetujuan '{$purpose}' tidak terdaftar.");
        }

        $activeVersion = $configured[$purpose]['active_version'];
        if ($version !== $activeVersion) {
            throw new InvalidArgumentException("Versi persetujuan harus '{$activeVersion}'.");
        }

        return DB::transaction(function () use ($user, $purpose, $version): Consent {
            $now = now('UTC');

            $existingActive = Consent::query()
                ->where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->whereNull('revoked_at')
                ->latest('id')
                ->first();

            if ($existingActive !== null && $existingActive->version === $version) {
                return $existingActive;
            }

            if ($existingActive !== null) {
                Consent::query()
                    ->where('user_id', $user->id)
                    ->where('purpose', $purpose)
                    ->whereNull('revoked_at')
                    ->update(['revoked_at' => $now]);
            }

            $consent = Consent::query()->create([
                'user_id' => $user->id,
                'purpose' => $purpose,
                'version' => $version,
                'granted_at' => $now,
            ]);

            $this->audit->log(
                action: 'm01.consent.granted',
                resourceType: 'consent',
                resourceId: $consent->id,
                actor: $user,
                metadata: [
                    'purpose' => $purpose,
                    'version' => $version,
                ],
            );

            return $consent;
        });
    }

    public function revoke(User $user, string $purpose): void
    {
        $configured = $this->configuredPurposes();
        if (! isset($configured[$purpose])) {
            throw new InvalidArgumentException("Tujuan persetujuan '{$purpose}' tidak terdaftar.");
        }

        if ($configured[$purpose]['required']) {
            throw new InvalidArgumentException('Persetujuan wajib tidak dapat dicabut melalui preferensi; gunakan penghapusan akun untuk penarikan penuh.');
        }

        DB::transaction(function () use ($user, $purpose): void {
            $now = now('UTC');

            $active = Consent::query()
                ->where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->whereNull('revoked_at')
                ->get();

            if ($active->isEmpty()) {
                throw new InvalidArgumentException('Tidak ada persetujuan aktif untuk tujuan tersebut.');
            }

            Consent::query()
                ->where('user_id', $user->id)
                ->where('purpose', $purpose)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => $now]);

            $this->audit->log(
                action: 'm01.consent.revoked',
                resourceType: 'consent',
                resourceId: $purpose,
                actor: $user,
                metadata: [
                    'purpose' => $purpose,
                    'revoked_count' => $active->count(),
                ],
            );
        });
    }
}
