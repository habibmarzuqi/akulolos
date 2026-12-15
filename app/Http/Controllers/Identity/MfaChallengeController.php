<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\MfaAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class MfaChallengeController extends Controller
{
    public function show(Request $request): Response|RedirectResponse
    {
        if (! $this->hasValidPendingChallenge($request)) {
            return to_route('login');
        }

        return Inertia::render('auth/mfa-challenge');
    }

    public function verify(Request $request, MfaAction $mfaAction): RedirectResponse
    {
        if (! $this->hasValidPendingChallenge($request)) {
            return to_route('login');
        }

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:32'],
        ]);

        $userId = (int) $request->session()->get('mfa_pending_user_id');
        $remember = (bool) $request->session()->get('mfa_pending_remember', false);

        /** @var User|null $user */
        $user = User::query()->find($userId);

        if ($user === null || ! $mfaAction->verifyChallenge($user, (string) $validated['code'])) {
            return back()->withErrors([
                'code' => 'Kode autentikasi dua faktor tidak valid.',
            ]);
        }

        $request->session()->forget([
            'mfa_pending_user_id',
            'mfa_pending_remember',
            'mfa_pending_expires_at',
        ]);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    private function hasValidPendingChallenge(Request $request): bool
    {
        $userId = $request->session()->get('mfa_pending_user_id');
        $expiresAt = (int) $request->session()->get('mfa_pending_expires_at', 0);

        if (! is_int($userId) || $expiresAt < now('UTC')->timestamp) {
            $request->session()->forget([
                'mfa_pending_user_id',
                'mfa_pending_remember',
                'mfa_pending_expires_at',
            ]);

            return false;
        }

        return true;
    }
}
