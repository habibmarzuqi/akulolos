<?php

namespace App\Policies;

use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\User;

class MasterDataPolicy
{
    public function __construct(
        private readonly PermissionResolver $permissions,
    ) {}

    public function viewAny(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm03.program')
            || $this->permissions->hasPermission($user, 'm03.periode')
            || $this->permissions->hasPermission($user, 'm03.subtes')
            || $this->permissions->hasPermission($user, 'm03.kompetensi')
            || $this->permissions->hasPermission($user, 'm03.instansi')
            || $this->permissions->hasPermission($user, 'm03.skoring')
            || $this->permissions->hasPermission($user, 'm03.kisi-kisi')
            || $this->permissions->hasPermission($user, 'm03.feature-flag');
    }

    public function manageProgram(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm03.program');
    }
}
