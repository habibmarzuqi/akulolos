<?php

namespace App\Http\Controllers\Auth;

use App\Domain\Identity\Actions\ResetPassword;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class NewPasswordController extends Controller
{
    /**
     * Show the password reset page.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/reset-password', [
            'email' => $request->email,
            'token' => $request->route('token'),
        ]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */
    public function store(Request $request, ResetPassword $resetPassword): RedirectResponse
    {
        /** @var array{token: string, email: string, password: string, password_confirmation: string} $validated */
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password_confirmation'] = (string) $request->input('password_confirmation');

        $status = $resetPassword->execute($validated);

        return to_route('login')->with('status', __($status));
    }
}
