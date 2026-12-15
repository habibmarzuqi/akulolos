<?php

namespace App\Domain\Security\Contracts;

use App\Models\User;

interface PermissionResolver
{
    public function hasPermission(User $user, string $permission): bool;
}
