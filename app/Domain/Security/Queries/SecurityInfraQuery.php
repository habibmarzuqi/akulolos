<?php

namespace App\Domain\Security\Queries;

use App\Domain\Security\Actions\BackupAction;
use App\Domain\Security\Actions\RateLimitAction;
use App\Domain\Security\Services\EnkripsiService;
use App\Domain\Security\Services\SecretsService;
use App\Models\AuditLog;
use App\Models\OutboxEvent;
use App\Models\SecurityIncident;
use Throwable;

class SecurityInfraQuery
{
    public function __construct(
        private readonly EnkripsiService $encryption,
        private readonly SecretsService $secrets,
        private readonly BackupAction $backups,
        private readonly RateLimitAction $rateLimits,
    ) {}

    /**
     * Build allowlisted read model for PG-040 (/admin/security-and-infra).
     *
     * @return array<string, mixed>
     */
    public function summary(string $search = '', string $severity = ''): array
    {
        $encryptionReady = false;
        try {
            $this->encryption->assertEncryptionReady();
            $encryptionReady = true;
        } catch (Throwable) {
            $encryptionReady = false;
        }

        $auditQuery = AuditLog::query()
            ->select(['id', 'actor_id', 'action', 'resource_type', 'resource_id', 'request_id', 'created_at'])
            ->latest('id');

        if ($search !== '') {
            $auditQuery->where(function ($query) use ($search): void {
                $query->where('action', 'like', "%{$search}%")
                    ->orWhere('resource_type', 'like', "%{$search}%")
                    ->orWhere('resource_id', 'like', "%{$search}%")
                    ->orWhere('request_id', 'like', "%{$search}%");
            });
        }

        $incidentsQuery = SecurityIncident::query()
            ->select(['id', 'category', 'severity', 'status', 'details', 'detected_at'])
            ->latest('id');

        if ($severity !== '') {
            $incidentsQuery->where('severity', $severity);
        }

        return [
            'filters' => [
                'search' => $search,
                'severity' => $severity,
            ],
            'status' => [
                'encryption_ready' => $encryptionReady,
                'cipher' => (string) config('app.cipher'),
                'require_tls' => (bool) config('akulolos.security.require_tls', false),
                'private_disk' => $this->encryption->resolvePrivateDisk(),
                'app_key_valid' => $this->secrets->hasValidSecret('app.key'),
                'open_incidents_count' => SecurityIncident::query()->where('status', 'open')->count(),
                'pending_outbox_count' => OutboxEvent::query()->where('status', 'pending')->count(),
            ],
            'backups' => $this->backups->listBackups(),
            'rate_limits' => $this->rateLimits->tiers(),
            'audit_logs' => $auditQuery->limit(20)->get()->map(static fn (AuditLog $log): array => [
                'id' => $log->id,
                'actor_id' => $log->actor_id,
                'action' => $log->action,
                'resource_type' => $log->resource_type,
                'resource_id' => $log->resource_id,
                'request_id' => $log->request_id,
                'created_at' => $log->created_at?->toISOString(),
            ])->all(),
            'incidents' => $incidentsQuery->limit(20)->get()->map(static fn (SecurityIncident $incident): array => [
                'id' => $incident->id,
                'category' => $incident->category,
                'severity' => $incident->severity,
                'status' => $incident->status,
                'details' => $incident->details,
                'detected_at' => $incident->detected_at?->toISOString(),
            ])->all(),
        ];
    }
}
