<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\LandingPageAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PublishLandingPageRequest;
use App\Http\Requests\Cms\SaveLandingPageDraftRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class LandingPageController extends Controller
{
    public function show(string $slug, LandingPageAction $landingPage, SeoAction $seo): Response
    {
        $data = $landingPage->publicLandingPage($slug);

        if ($data === null) {
            abort(404);
        }

        return Inertia::render('public/program-landing', [
            ...$data,
            'seo' => $seo->resolveForRoute("program:{$data['program_slug']}", "/programs/{$data['program_slug']}", $data['title']),
        ]);
    }

    public function saveDraft(
        SaveLandingPageDraftRequest $request,
        string $slug,
        LandingPageAction $landingPage,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $landingPage->saveDraft(
                $actor,
                $slug,
                (string) $request->validated('title'),
                (string) $request->validated('body'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Draft landing page '{$slug}' disimpan.");
    }

    public function publish(
        PublishLandingPageRequest $request,
        string $slug,
        LandingPageAction $landingPage,
    ): RedirectResponse {
        /** @var User $actor */
        $actor = $request->user();
        $rawPublishedAt = $request->validated('published_at');
        $publishedAt = is_string($rawPublishedAt) && $rawPublishedAt !== ''
            ? CarbonImmutable::parse($rawPublishedAt, 'UTC')
            : null;

        try {
            $landingPage->publish($actor, $slug, $publishedAt);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', "Landing page '{$slug}' berhasil diterbitkan.");
    }
}
