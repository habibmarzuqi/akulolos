<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResetPassword
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Consume a single-use password reset token, update credentials, and revoke active sessions.
     *
     * @param  array{token: string, email: string, password: string, password_confirmation: string}  $credentials
     *
     * @throws ValidationException
     */
    public function execute(array $credentials): string
    {
        $credentials['email'] = strtolower(trim($credentials['email']));

        $status = Password::reset(
            $credentials,
            function (User $user) use ($credentials): void {
                DB::transaction(function () use ($user, $credentials): void {
                    $user->forceFill([
                        'password' => Hash::make($credentials['password']),
                        'remember_token' => Str::random(60),
                    ])->save();

                    DB::table('sessions')->where('user_id', $user->id)->delete();

                    $this->audit->log(
                        action: 'm01.password.reset',
                        resourceType: 'user',
                        resourceId: $user->id,
                        actor: $user,
                    );
                });

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PasswordReset) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return $status;
    }
}
