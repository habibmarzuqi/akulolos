<?php

namespace App\Http\Controllers\Auth;

use App\Domain\Security\Services\AuditLogger;
use App\Http\Controllers\Controller;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;

class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    public function __invoke(EmailVerificationRequest $request, AuditLogger $audit): RedirectResponse
    {
        $user = $request->user();

        if ($user === null) {
            abort(403);
        }

        if ($user->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        if ($user->markEmailAsVerified()) {
            if ($user->status === 'pending_verification') {
                $user->forceFill(['status' => 'active'])->save();
            }

            $audit->log(
                action: 'm01.user.verified',
                resourceType: 'user',
                resourceId: $user->id,
                actor: $user,
            );

            event(new Verified($user));
        }

        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
