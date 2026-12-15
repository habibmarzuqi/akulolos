<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\MfaAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;
use RuntimeException;

class MfaController extends Controller
{
    public function setup(Request $request, MfaAction $mfaAction): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $setup = $mfaAction->beginSetup($user);
        } catch (RuntimeException $e) {
            return back()->withErrors(['mfa' => $e->getMessage()]);
        }

        return back()->with('mfa_setup', $setup);
    }

    public function confirm(Request $request, MfaAction $mfaAction): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:16'],
        ]);

        /** @var User $user */
        $user = $request->user();

        try {
            $mfaAction->confirmSetup($user, (string) $validated['code']);
        } catch (InvalidArgumentException|RuntimeException $e) {
            return back()->withErrors(['code' => $e->getMessage()]);
        }

        return back()->with('status', 'MFA berhasil diaktifkan.');
    }

    public function destroy(Request $request, MfaAction $mfaAction): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        /** @var User $user */
        $user = $request->user();

        $mfaAction->disable($user);

        return back()->with('status', 'MFA dinonaktifkan.');
    }
}
