<?php

namespace App\Domain\Identity\Actions;

use App\Domain\Identity\Services\TotpService;
use App\Domain\Security\Services\AuditLogger;
use App\Domain\Security\Services\EnkripsiService;
use App\Models\User;
use App\Models\UserMfaSecret;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;

class MfaAction
{
    public function __construct(
        private readonly TotpService $totp,
        private readonly EnkripsiService $encryption,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Generate a pending MFA secret and one-time recovery codes (returned once during setup).
     *
     * @return array{secret: string, otpauth_uri: string, recovery_codes: list<string>}
     */
    public function beginSetup(User $user): array
    {
        if ($user->mfaSecret()->first()?->isEnabled()) {
            throw new RuntimeException('MFA sudah aktif. Nonaktifkan MFA terlebih dahulu sebelum mengatur ulang.');
        }

        $secret = $this->totp->generateSecret();
        $recoveryCodes = [];
        $hashedRecoveryCodes = [];

        for ($i = 0; $i < 8; $i++) {
            $code = strtoupper(Str::random(4).'-'.Str::random(4));
            $recoveryCodes[] = $code;
            $hashedRecoveryCodes[] = Hash::make($code);
        }

        DB::transaction(function () use ($user, $secret, $hashedRecoveryCodes): void {
            UserMfaSecret::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'secret_encrypted' => $this->encryption->encryptPayload($secret),
                    'recovery_codes_encrypted' => $this->encryption->encryptPayload(
                        json_encode($hashedRecoveryCodes, JSON_THROW_ON_ERROR)
                    ),
                    'enabled_at' => null,
                    'confirmed_at' => null,
                ]
            );

            $this->audit->log(
                action: 'm01.mfa.setup_initiated',
                resourceType: 'user_mfa',
                resourceId: $user->id,
                actor: $user,
            );
        });

        $issuer = (string) config('akulolos.identity.mfa_issuer', 'AKULOLOS');

        return [
            'secret' => $secret,
            'otpauth_uri' => $this->totp->buildOtpAuthUri($issuer, $user->email, $secret),
            'recovery_codes' => $recoveryCodes,
        ];
    }

    /**
     * Confirm MFA setup with a valid TOTP code.
     */
    public function confirmSetup(User $user, string $code): void
    {
        $record = $user->mfaSecret()->first();
        if ($record === null) {
            throw new RuntimeException('MFA setup has not been initiated.');
        }

        $secret = $this->encryption->decryptPayload($record->secret_encrypted);
        if (! $this->totp->verifyCode($secret, $code)) {
            throw new InvalidArgumentException('Invalid MFA verification code.');
        }

        $now = now('UTC');
        $record->forceFill([
            'enabled_at' => $now,
            'confirmed_at' => $now,
        ])->save();

        $this->audit->log(
            action: 'm01.mfa.enabled',
            resourceType: 'user_mfa',
            resourceId: $user->id,
            actor: $user,
        );
    }

    /**
     * Verify a TOTP code or consume a single-use recovery code during login challenge.
     */
    public function verifyChallenge(User $user, string $codeOrRecovery): bool
    {
        $record = $user->mfaSecret()->first();
        if ($record === null || ! $record->isEnabled()) {
            return false;
        }

        $secret = $this->encryption->decryptPayload($record->secret_encrypted);
        if ($this->totp->verifyCode($secret, $codeOrRecovery)) {
            $this->audit->log(
                action: 'm01.mfa.verified',
                resourceType: 'user_mfa',
                resourceId: $user->id,
                actor: $user,
                metadata: ['method' => 'totp'],
            );

            return true;
        }

        $normalizedRecovery = strtoupper(trim($codeOrRecovery));
        if ($record->recovery_codes_encrypted !== null) {
            /** @var list<string> $hashes */
            $hashes = json_decode(
                $this->encryption->decryptPayload($record->recovery_codes_encrypted),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            foreach ($hashes as $index => $hash) {
                if (Hash::check($normalizedRecovery, $hash)) {
                    unset($hashes[$index]);
                    $record->forceFill([
                        'recovery_codes_encrypted' => $this->encryption->encryptPayload(
                            json_encode(array_values($hashes), JSON_THROW_ON_ERROR)
                        ),
                    ])->save();

                    $this->audit->log(
                        action: 'm01.mfa.verified',
                        resourceType: 'user_mfa',
                        resourceId: $user->id,
                        actor: $user,
                        metadata: ['method' => 'recovery_code'],
                    );

                    return true;
                }
            }
        }

        $this->audit->log(
            action: 'm01.mfa.failed',
            resourceType: 'user_mfa',
            resourceId: $user->id,
            actor: $user,
        );

        return false;
    }

    /**
     * Disable MFA for a user.
     */
    public function disable(User $user): void
    {
        $user->mfaSecret()->delete();

        $this->audit->log(
            action: 'm01.mfa.disabled',
            resourceType: 'user_mfa',
            resourceId: $user->id,
            actor: $user,
        );
    }
}
