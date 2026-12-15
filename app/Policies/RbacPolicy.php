<?php

namespace App\Policies;

use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\User;

class RbacPolicy
{
    public function __construct(
        private readonly PermissionResolver $permissions,
    ) {}

    public function viewAny(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm01.rbac');
    }

    public function manage(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm01.rbac');
    }
}
