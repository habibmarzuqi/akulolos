<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Support\Facades\DB;

class ProfilAction
{
    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Update the authenticated user's identity attributes and profile preferences atomically.
     *
     * @param  array{name: string, phone: string|null, education: string|null, region: string|null, timezone: string}  $input
     */
    public function update(User $user, array $input): UserProfile
    {
        return DB::transaction(function () use ($user, $input): UserProfile {
            $changedFields = [];

            $nextName = trim($input['name']);
            if ($user->name !== $nextName) {
                $changedFields[] = 'name';
            }
            if ($user->phone !== $input['phone']) {
                $changedFields[] = 'phone';
            }

            $user->forceFill([
                'name' => $nextName,
                'phone' => $input['phone'],
            ])->save();

            /** @var UserProfile $existingProfile */
            $existingProfile = $user->profile()->firstOrNew(['user_id' => $user->id]);

            foreach (['education', 'region', 'timezone'] as $field) {
                if ($existingProfile->getAttribute($field) !== $input[$field]) {
                    $changedFields[] = $field;
                }
            }

            $profile = UserProfile::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'education' => $input['education'],
                    'region' => $input['region'],
                    'timezone' => $input['timezone'],
                ]
            );

            $this->audit->log(
                action: 'm01.profile.updated',
                resourceType: 'user_profile',
                resourceId: $user->id,
                actor: $user,
                metadata: [
                    'changed_fields' => array_values(array_unique($changedFields)),
                ],
            );

            return $profile;
        });
    }
}
