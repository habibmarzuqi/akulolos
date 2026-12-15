<?php

namespace App\Domain\Identity\Services;

use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DbPermissionResolver implements PermissionResolver
{
    public function hasPermission(User $user, string $permission): bool
    {
        if ($user->status !== 'active') {
            return false;
        }

        return DB::table('global_user_roles')
            ->join('roles', 'roles.id', '=', 'global_user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'roles.id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('global_user_roles.user_id', $user->id)
            ->where('roles.scope', 'global')
            ->where('permissions.code', $permission)
            ->exists();
    }

    public function hasTenantPermission(User $user, int $tenantId, string $permission): bool
    {
        if ($user->status !== 'active') {
            return false;
        }

        return DB::table('tenant_members')
            ->join('tenants', 'tenants.id', '=', 'tenant_members.tenant_id')
            ->join('user_roles', 'user_roles.tenant_member_id', '=', 'tenant_members.id')
            ->join('roles', 'roles.id', '=', 'user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'roles.id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('tenant_members.user_id', $user->id)
            ->where('tenant_members.tenant_id', $tenantId)
            ->where('tenant_members.status', 'active')
            ->where('tenants.status', 'active')
            ->where('roles.scope', 'tenant')
            ->where('permissions.code', $permission)
            ->exists();
    }

    /**
     * @return list<string>
     */
    public function listGlobalPermissionCodes(User $user): array
    {
        if ($user->status !== 'active') {
            return [];
        }

        return DB::table('global_user_roles')
            ->join('roles', 'roles.id', '=', 'global_user_roles.role_id')
            ->join('role_permissions', 'role_permissions.role_id', '=', 'roles.id')
            ->join('permissions', 'permissions.id', '=', 'role_permissions.permission_id')
            ->where('global_user_roles.user_id', $user->id)
            ->where('roles.scope', 'global')
            ->distinct()
            ->orderBy('permissions.code')
            ->pluck('permissions.code')
            ->map(static fn (mixed $code): string => (string) $code)
            ->all();
    }
}
