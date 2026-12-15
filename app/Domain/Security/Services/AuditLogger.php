<?php

namespace App\Domain\Security\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Str;

class AuditLogger
{
    public function __construct(
        private readonly SecretsService $secrets,
    ) {}

    /**
     * Record an immutable audit log entry with secret redaction.
     *
     * @param  array<string, mixed>  $metadata
     */
    public function log(
        string $action,
        string $resourceType,
        string|int $resourceId,
        ?User $actor = null,
        array $metadata = [],
        ?string $requestId = null,
    ): AuditLog {
        $resolvedRequestId = $requestId
            ?? (request()?->attributes->get('request_id') ?: null)
            ?? (string) Str::uuid();

        return AuditLog::query()->create([
            'actor_id' => $actor?->id,
            'action' => $action,
            'resource_type' => $resourceType,
            'resource_id' => (string) $resourceId,
            'request_id' => (string) $resolvedRequestId,
            'metadata' => $metadata === [] ? null : $this->secrets->redactArray($metadata),
        ]);
    }
}
