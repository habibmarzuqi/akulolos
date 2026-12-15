<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Cms\Services\TemaService;
use App\Domain\Identity\Actions\ConsentAction;
use App\Domain\Identity\Actions\PenghapusanAkunAction;
use App\Domain\Identity\Actions\SesiPerangkatAction;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PengaturanPageController extends Controller
{
    public function index(
        Request $request,
        SesiPerangkatAction $sessions,
        ConsentAction $consents,
        PenghapusanAkunAction $deletion,
        TemaService $tema,
    ): Response {
        /** @var User $user */
        $user = $request->user();
        $mfa = $user->mfaSecret()->first();
        $profile = $user->profile()->first();

        return Inertia::render('app/settings', [
            'profile' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'education' => $profile?->education,
                'region' => $profile?->region,
                'timezone' => $profile?->timezone ?? (string) config('akulolos.identity.default_timezone', 'Asia/Jakarta'),
            ],
            'timezones' => [
                'Asia/Jakarta',
                'Asia/Makassar',
                'Asia/Jayapura',
                'UTC',
            ],
            'mfa' => [
                'enabled' => $mfa?->isEnabled() ?? false,
                'pending_setup' => $mfa !== null && ! $mfa->isEnabled(),
                'confirmed_at' => $mfa?->confirmed_at?->toISOString(),
            ],
            'sessions' => $sessions->listForUser($user, $request->session()->getId()),
            'consents' => $consents->summaryForUser($user),
            'deletionRequest' => $deletion->latestForUser($user),
            'deletionGraceDays' => $deletion->graceDays(),
            'theme' => $tema->config(),
            'mfaSetup' => $request->session()->get('mfa_setup'),
            'status' => $request->session()->get('status'),
        ]);
    }
}
