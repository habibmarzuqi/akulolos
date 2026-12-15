<?php

namespace App\Http\Controllers\Auth;

use App\Domain\Identity\Actions\RequestPasswordReset;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PasswordResetLinkController extends Controller
{
    /**
     * Show the password reset link request page (PG-043).
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/forgot-password', [
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Handle an incoming password reset link request.
     */
    public function store(Request $request, RequestPasswordReset $requestPasswordReset): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        $requestPasswordReset->execute((string) $validated['email']);

        return back()->with('status', __('A reset link will be sent if the account exists.'));
    }
}
