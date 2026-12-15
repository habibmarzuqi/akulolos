<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticateUser
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Authenticate user credentials, enforce status/rate limits, rotate session, and trigger MFA challenge if enabled.
     *
     * @return array{mfa_required: bool, user: User}
     *
     * @throws ValidationException
     */
    public function execute(LoginRequest $request): array
    {
        $request->authenticate();

        /** @var User|null $user */
        $user = Auth::user();

        if ($user === null || in_array($user->status, ['suspended', 'deleted'], true)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        if ($user->mfaSecret?->isEnabled()) {
            $remember = $request->boolean('remember');
            Auth::guard('web')->logout();

            $request->session()->put([
                'mfa_pending_user_id' => $user->id,
                'mfa_pending_remember' => $remember,
                'mfa_pending_expires_at' => now('UTC')->addMinutes(5)->timestamp,
            ]);

            $this->audit->log(
                action: 'm01.login.mfa_required',
                resourceType: 'user',
                resourceId: $user->id,
                actor: $user,
            );

            return ['mfa_required' => true, 'user' => $user];
        }

        $this->audit->log(
            action: 'm01.login.succeeded',
            resourceType: 'user',
            resourceId: $user->id,
            actor: $user,
        );

        return ['mfa_required' => false, 'user' => $user];
    }
}
