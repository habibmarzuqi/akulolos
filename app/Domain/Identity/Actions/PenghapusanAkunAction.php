<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Consent;
use App\Models\PrivacyRequest;
use App\Models\TenantMember;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PenghapusanAkunAction
{
    public const REQUIRED_CONFIRMATION = 'HAPUS AKUN';

    public const REQUEST_TYPE = 'account_deletion';

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function graceDays(): int
    {
        return max(1, (int) config('akulolos.identity.account_deletion_grace_days', 7));
    }

    /**
     * @return array{id: int, status: string, requested_at: string, eligible_at: string, completed_at: string|null}|null
     */
    public function latestForUser(User $user): ?array
    {
        /** @var PrivacyRequest|null $record */
        $record = PrivacyRequest::query()
            ->where('user_id', $user->id)
            ->where('type', self::REQUEST_TYPE)
            ->latest('id')
            ->first();

        if ($record === null) {
            return null;
        }

        return [
            'id' => $record->id,
            'status' => $record->status,
            'requested_at' => $record->created_at->toISOString(),
            'eligible_at' => $record->created_at->copy()->addDays($this->graceDays())->toISOString(),
            'completed_at' => $record->completed_at?->toISOString(),
        ];
    }

    public function requestDeletion(User $user): PrivacyRequest
    {
        if ($user->status === 'deleted') {
            throw new InvalidArgumentException('Akun sudah dihapus.');
        }

        if ($this->isSoleGlobalRbacHolder($user)) {
            throw new InvalidArgumentException('Tidak dapat menghapus satu-satunya akun pengelola RBAC (m01.rbac) aktif.');
        }

        return DB::transaction(function () use ($user): PrivacyRequest {
            $existingPending = PrivacyRequest::query()
                ->where('user_id', $user->id)
                ->where('type', self::REQUEST_TYPE)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->first();

            if ($existingPending !== null) {
                throw new InvalidArgumentException('Pengajuan penghapusan akun sudah sedang diproses.');
            }

            $privacyRequest = PrivacyRequest::query()->create([
                'user_id' => $user->id,
                'type' => self::REQUEST_TYPE,
                'status' => 'pending',
                'completed_at' => null,
            ]);

            $this->audit->log(
                action: 'm01.account_deletion.requested',
                resourceType: 'privacy_request',
                resourceId: $privacyRequest->id,
                actor: $user,
                metadata: [
                    'grace_days' => $this->graceDays(),
                ],
            );

            return $privacyRequest;
        });
    }

    public function cancelDeletion(User $user): PrivacyRequest
    {
        return DB::transaction(function () use ($user): PrivacyRequest {
            /** @var PrivacyRequest|null $pending */
            $pending = PrivacyRequest::query()
                ->where('user_id', $user->id)
                ->where('type', self::REQUEST_TYPE)
                ->where('status', 'pending')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if ($pending === null) {
                throw new InvalidArgumentException('Tidak ada pengajuan penghapusan akun yang aktif.');
            }

            $pending->forceFill([
                'status' => 'cancelled',
                'completed_at' => now('UTC'),
            ])->save();

            $this->audit->log(
                action: 'm01.account_deletion.cancelled',
                resourceType: 'privacy_request',
                resourceId: $pending->id,
                actor: $user,
            );

            return $pending;
        });
    }

    public function finalizeDeletion(PrivacyRequest $privacyRequest, ?User $actor = null): PrivacyRequest
    {
        if ($privacyRequest->type !== self::REQUEST_TYPE || $privacyRequest->status !== 'pending') {
            throw new InvalidArgumentException('Permintaan privasi tidak berstatus pending untuk penghapusan akun.');
        }

        return DB::transaction(function () use ($privacyRequest, $actor): PrivacyRequest {
            /** @var PrivacyRequest $lockedRequest */
            $lockedRequest = PrivacyRequest::query()->lockForUpdate()->findOrFail($privacyRequest->id);

            if ($lockedRequest->status !== 'pending') {
                return $lockedRequest;
            }

            /** @var User $user */
            $user = User::query()->lockForUpdate()->findOrFail($lockedRequest->user_id);
            $now = now('UTC');

            $user->forceFill([
                'name' => "Deleted User #{$user->id}",
                'email' => "deleted-{$user->id}@deleted.invalid",
                'phone' => null,
                'password' => Hash::make(Str::random(64)),
                'remember_token' => null,
                'email_verified_at' => null,
                'status' => 'deleted',
            ])->save();

            UserProfile::query()
                ->where('user_id', $user->id)
                ->update([
                    'education' => null,
                    'region' => null,
                ]);

            Consent::query()
                ->where('user_id', $user->id)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => $now]);

            $user->mfaSecret()->delete();
            $user->oauthAccounts()->delete();
            $user->globalRoles()->detach();

            $membershipIds = TenantMember::query()
                ->where('user_id', $user->id)
                ->pluck('id')
                ->all();

            if ($membershipIds !== []) {
                DB::table('user_roles')->whereIn('tenant_member_id', $membershipIds)->delete();
                TenantMember::query()
                    ->whereIn('id', $membershipIds)
                    ->update(['status' => 'inactive']);
            }

            DB::table('sessions')->where('user_id', $user->id)->delete();

            $lockedRequest->forceFill([
                'status' => 'completed',
                'completed_at' => $now,
            ])->save();

            $this->audit->log(
                action: 'm01.account_deletion.completed',
                resourceType: 'privacy_request',
                resourceId: $lockedRequest->id,
                actor: $actor ?? $user,
                metadata: [
                    'anonymized_user_id' => $user->id,
                ],
            );

            return $lockedRequest;
        });
    }

    public function processDueDeletions(?int $graceDays = null): int
    {
        $cutoff = now('UTC')->subDays($graceDays ?? $this->graceDays());

        $dueRequests = PrivacyRequest::query()
            ->where('type', self::REQUEST_TYPE)
            ->where('status', 'pending')
            ->where('created_at', '<=', $cutoff)
            ->orderBy('id')
            ->get();

        $processed = 0;
        foreach ($dueRequests as $request) {
            $this->finalizeDeletion($request);
            $processed++;
        }

        return $processed;
    }

    private function isSoleGlobalRbacHolder(User $user): bool
    {
        $userHasRbac = DB::table('global_user_roles')
            ->join('roles', 'roles.id', '=', 'global_user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'roles.id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('global_user_roles.user_id', $user->id)
            ->where('roles.scope', 'global')
            ->where('permissions.code', 'm01.rbac')
            ->exists();

        if (! $userHasRbac) {
            return false;
        }

        $otherRbacHolderExists = DB::table('global_user_roles')
            ->join('users', 'users.id', '=', 'global_user_roles.user_id')
            ->join('roles', 'roles.id', '=', 'global_user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'roles.id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('users.id', '!=', $user->id)
            ->where('users.status', 'active')
            ->where('roles.scope', 'global')
            ->where('permissions.code', 'm01.rbac')
            ->exists();

        return ! $otherRbacHolderExists;
    }
}
