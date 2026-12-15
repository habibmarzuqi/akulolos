<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\SesiPerangkatAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class DeviceSessionController extends Controller
{
    public function destroy(Request $request, string $sessionId, SesiPerangkatAction $sessions): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $revoked = $sessions->revokeSession($user, $sessionId, $request->session()->getId());
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['session' => $e->getMessage()]);
        }

        if (! $revoked) {
            abort(404);
        }

        return back()->with('status', 'Sesi perangkat dicabut.');
    }

    public function destroyOthers(Request $request, SesiPerangkatAction $sessions): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $count = $sessions->revokeOtherSessions($user, $request->session()->getId());

        return back()->with('status', "{$count} sesi perangkat lain dicabut.");
    }
}
