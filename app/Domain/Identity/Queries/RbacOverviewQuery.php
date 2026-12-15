<?php

namespace App\Domain\Identity\Queries;

use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;

class RbacOverviewQuery
{
    /**
     * @return array<string, mixed>
     */
    public function summary(string $search = ''): array
    {
        $roles = Role::query()
            ->with(['permissions:id,code'])
            ->orderBy('scope')
            ->orderBy('name')
            ->get()
            ->map(static fn (Role $role): array => [
                'id' => $role->id,
                'name' => $role->name,
                'scope' => $role->scope,
                'permissions' => $role->permissions->pluck('code')->sort()->values()->all(),
            ])
            ->all();

        $permissions = Permission::query()
            ->orderBy('code')
            ->get(['id', 'code', 'description'])
            ->map(static fn (Permission $permission): array => [
                'id' => $permission->id,
                'code' => $permission->code,
                'description' => $permission->description,
            ])
            ->all();

        $usersQuery = User::query()
            ->with([
                'globalRoles:id,name,scope',
                'tenantMemberships' => static fn ($q) => $q->with(['tenant:id,name,slug,status', 'roles:id,name,scope']),
            ])
            ->orderBy('id');

        if ($search !== '') {
            $usersQuery->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $usersQuery
            ->limit(50)
            ->get(['id', 'name', 'email', 'status'])
            ->map(static fn (User $user): array => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'status' => $user->status,
                'global_roles' => $user->globalRoles->map(static fn (Role $role): array => [
                    'id' => $role->id,
                    'name' => $role->name,
                ])->values()->all(),
                'tenant_memberships' => $user->tenantMemberships->map(static fn ($membership): array => [
                    'tenant_id' => $membership->tenant_id,
                    'tenant_name' => $membership->tenant?->name,
                    'status' => $membership->status,
                    'roles' => $membership->roles->map(static fn (Role $role): array => [
                        'id' => $role->id,
                        'name' => $role->name,
                    ])->values()->all(),
                ])->values()->all(),
            ])
            ->all();

        $tenants = Tenant::query()
            ->orderBy('name')
            ->get(['id', 'name', 'slug', 'status'])
            ->map(static fn (Tenant $tenant): array => [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'slug' => $tenant->slug,
                'status' => $tenant->status,
            ])
            ->all();

        $auditLogs = AuditLog::query()
            ->where('action', 'like', 'm01.rbac.%')
            ->latest('id')
            ->limit(20)
            ->get(['id', 'actor_id', 'action', 'resource_type', 'resource_id', 'created_at'])
            ->map(static fn (AuditLog $log): array => [
                'id' => $log->id,
                'actor_id' => $log->actor_id,
                'action' => $log->action,
                'resource_type' => $log->resource_type,
                'resource_id' => $log->resource_id,
                'created_at' => $log->created_at?->toISOString(),
            ])
            ->all();

        return [
            'filters' => [
                'search' => $search,
            ],
            'roles' => $roles,
            'permissions' => $permissions,
            'users' => $users,
            'tenants' => $tenants,
            'audit_logs' => $auditLogs,
        ];
    }
}
