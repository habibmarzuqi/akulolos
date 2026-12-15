<?php

namespace App\Http\Controllers\Identity;

use App\Domain\Identity\Actions\ProfilAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Identity\UpdateProfileSettingsRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class ProfileSettingsController extends Controller
{
    public function update(UpdateProfileSettingsRequest $request, ProfilAction $profilAction): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        /** @var array{name: string, phone: string|null, education: string|null, region: string|null, timezone: string} $validated */
        $validated = $request->validated();

        $profilAction->update($user, $validated);

        return back()->with('status', 'Profil dan preferensi berhasil diperbarui.');
    }
}
