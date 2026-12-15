<?php

namespace App\Domain\Security\Services;

use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\User;

/**
 * Default-deny resolver used until M01-007 (RBAC) binds database-backed role permissions.
 */
class DefaultDenyPermissionResolver implements PermissionResolver
{
    public function hasPermission(User $user, string $permission): bool
    {
        return false;
    }
}
