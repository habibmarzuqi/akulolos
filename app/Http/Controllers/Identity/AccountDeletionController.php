<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\PenghapusanAkunAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Identity\RequestAccountDeletionRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class AccountDeletionController extends Controller
{
    public function store(RequestAccountDeletionRequest $request, PenghapusanAkunAction $deletionAction): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $deletionAction->requestDeletion($user);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['deletion' => $e->getMessage()]);
        }

        $graceDays = $deletionAction->graceDays();

        return back()->with('status', "Pengajuan penghapusan akun dicatat. Masa retensi {$graceDays} hari dimulai; Anda masih dapat membatalkannya sebelum diproses final.");
    }

    public function destroy(Request $request, PenghapusanAkunAction $deletionAction): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $deletionAction->cancelDeletion($user);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['deletion' => $e->getMessage()]);
        }

        return back()->with('status', 'Pengajuan penghapusan akun dibatalkan.');
    }
}
