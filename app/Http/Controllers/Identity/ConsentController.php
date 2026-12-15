<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\ConsentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Identity\StoreConsentRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class ConsentController extends Controller
{
    public function store(StoreConsentRequest $request, ConsentAction $consentAction): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $consent = $consentAction->grant(
                $user,
                (string) $request->validated('purpose'),
                (string) $request->validated('version'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['consent' => $e->getMessage()]);
        }

        return back()->with('status', "Persetujuan '{$consent->purpose}' versi {$consent->version} tercatat.");
    }

    public function destroy(Request $request, string $purpose, ConsentAction $consentAction): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        try {
            $consentAction->revoke($user, $purpose);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['consent' => $e->getMessage()]);
        }

        return back()->with('status', "Persetujuan '{$purpose}' berhasil dicabut.");
    }
}
