<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SesiPerangkatAction
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * List active database sessions owned by the given user without exposing raw payload data.
     *
     * @return list<array{id: string, ip_address: string|null, user_agent: string|null, last_activity_at: string, is_current: bool}>
     */
    public function listForUser(User $user, string $currentSessionId): array
    {
        $rows = DB::table('sessions')
            ->select(['id', 'ip_address', 'user_agent', 'last_activity'])
            ->where('user_id', $user->id)
            ->orderByDesc('last_activity')
            ->get();

        return $rows->map(static fn (object $row): array => [
            'id' => (string) $row->id,
            'ip_address' => $row->ip_address !== null ? (string) $row->ip_address : null,
            'user_agent' => $row->user_agent !== null ? (string) $row->user_agent : null,
            'last_activity_at' => CarbonImmutable::createFromTimestampUTC((int) $row->last_activity)->toISOString(),
            'is_current' => (string) $row->id === $currentSessionId,
        ])->all();
    }

    /**
     * Revoke a specific session only if it belongs to the user and is not the active session.
     */
    public function revokeSession(User $user, string $sessionId, string $currentSessionId): bool
    {
        if ($sessionId === $currentSessionId) {
            throw new InvalidArgumentException('Cannot revoke the current active session from device manager.');
        }

        $deleted = DB::table('sessions')
            ->where('id', $sessionId)
            ->where('user_id', $user->id)
            ->delete();

        if ($deleted === 0) {
            return false;
        }

        $this->audit->log(
            action: 'm01.session.revoked',
            resourceType: 'session',
            resourceId: $sessionId,
            actor: $user,
        );

        return true;
    }

    /**
     * Revoke all other sessions owned by the user.
     */
    public function revokeOtherSessions(User $user, string $currentSessionId): int
    {
        $deleted = DB::table('sessions')
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->delete();

        $this->audit->log(
            action: 'm01.sessions.revoked_others',
            resourceType: 'user',
            resourceId: $user->id,
            actor: $user,
            metadata: ['revoked_count' => $deleted],
        );

        return $deleted;
    }
}
