<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\BannerAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\SaveBannerRequest;
use App\Models\Banner;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use InvalidArgumentException;

class BannerController extends Controller
{
    public function store(SaveBannerRequest $request, BannerAction $bannerAction): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        /** @var array{media_id: int, title: string, target_url?: string|null, start_at: string, end_at: string, status: string} $validated */
        $validated = $request->validated();

        try {
            $banner = $bannerAction->create($actor, $validated);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Banner '{$banner->title}' berhasil dibuat.");
    }

    public function update(
        SaveBannerRequest $request,
        Banner $banner,
        BannerAction $bannerAction,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();
        /** @var array{media_id: int, title: string, target_url?: string|null, start_at: string, end_at: string, status: string} $validated */
        $validated = $request->validated();

        try {
            $updated = $bannerAction->update($actor, $banner, $validated);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Banner '{$updated->title}' diperbarui.");
    }
}
