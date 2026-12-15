<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\SesiPerangkatAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PengaturanPageController extends Controller
{
    public function index(Request $request, SesiPerangkatAction $sessions): Response
    {
        /** @var User $user */
        $user = $request->user();
        $mfa = $user->mfaSecret;

        return Inertia::render('app/settings', [
            'mfa' => [
                'enabled' => $mfa?->isEnabled() ?? false,
                'pending_setup' => $mfa !== null && ! $mfa->isEnabled(),
                'confirmed_at' => $mfa?->confirmed_at?->toISOString(),
            ],
            'sessions' => $sessions->listForUser($user, $request->session()->getId()),
            'mfaSetup' => $request->session()->get('mfa_setup'),
            'status' => $request->session()->get('status'),
        ]);
    }
}
