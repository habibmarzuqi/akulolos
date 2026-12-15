<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Consent;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterAccount
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Register a new participant account in pending_verification state with explicit consent.
     *
     * @param  array{name: string, email: string, phone?: string|null, password: string, consent_version: string}  $input
     */
    public function execute(array $input): User
    {
        $now = now('UTC');
        $email = strtolower(trim($input['email']));
        $phone = isset($input['phone']) && trim((string) $input['phone']) !== ''
            ? trim((string) $input['phone'])
            : null;

        return DB::transaction(function () use ($input, $email, $phone, $now): User {
            $user = User::query()->create([
                'name' => trim($input['name']),
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make($input['password']),
                'status' => 'pending_verification',
            ]);

            Consent::query()->create([
                'user_id' => $user->id,
                'purpose' => 'terms_privacy',
                'version' => $input['consent_version'],
                'granted_at' => $now,
            ]);

            UserProfile::query()->create([
                'user_id' => $user->id,
                'timezone' => (string) config('akulolos.identity.default_timezone', 'Asia/Jakarta'),
            ]);

            $this->audit->log(
                action: 'm01.user.registered',
                resourceType: 'user',
                resourceId: $user->id,
                actor: $user,
                metadata: [
                    'consent_version' => $input['consent_version'],
                    'has_phone' => $phone !== null,
                ],
            );

            DB::afterCommit(static function () use ($user): void {
                event(new Registered($user));
            });

            return $user;
        });
    }
}
