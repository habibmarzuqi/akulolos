<?php

namespace App\Policies;

use App\Domain\Security\Contracts\PermissionResolver;
use App\Models\User;

class SecurityPolicy
{
    public function __construct(
        private readonly PermissionResolver $permissions,
    ) {}

    public function viewAny(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm21.enkripsi')
            || $this->permissions->hasPermission($user, 'm21.secrets')
            || $this->permissions->hasPermission($user, 'm21.backup')
            || $this->permissions->hasPermission($user, 'm21.restore')
            || $this->permissions->hasPermission($user, 'm21.rate-limit');
    }

    public function manageEncryption(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm21.enkripsi');
    }

    public function manageSecrets(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm21.secrets');
    }

    public function createBackup(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm21.backup');
    }

    public function verifyRestore(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm21.restore');
    }

    public function manageRateLimit(User $user): bool
    {
        return $this->permissions->hasPermission($user, 'm21.rate-limit');
    }
}
