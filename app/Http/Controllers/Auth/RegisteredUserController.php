<?php

namespace App\Http\Controllers\Auth;

use App\Domain\Identity\Actions\RegisterAccount;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterAccountRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration page (PG-006).
     */
    public function create(): Response
    {
        return Inertia::render('auth/register', [
            'activeConsentVersion' => (string) config('akulolos.identity.active_consent_version', '1.0'),
        ]);
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterAccountRequest $request, RegisterAccount $registerAccount): RedirectResponse
    {
        /** @var array{name: string, email: string, phone?: string|null, password: string, consent_version: string} $validated */
        $validated = $request->validated();

        $user = $registerAccount->execute($validated);

        Auth::login($user);

        return to_route('verification.notice');
    }
}
