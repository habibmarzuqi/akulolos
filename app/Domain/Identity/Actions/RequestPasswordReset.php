<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use Illuminate\Support\Facades\Password;

class RequestPasswordReset
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    public function execute(string $email): void
    {
        $normalized = strtolower(trim($email));

        Password::sendResetLink(['email' => $normalized]);

        $this->audit->log(
            action: 'm01.password_reset.requested',
            resourceType: 'password_reset',
            resourceId: hash('sha256', $normalized),
        );
    }
}
