<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\HomepageAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PublishHomepageRequest;
use App\Http\Requests\Cms\SaveHomepageDraftRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class HomepageController extends Controller
{
    public function index(HomepageAction $homepage, SeoAction $seo): Response
    {
        $snapshot = $homepage->publicSnapshot();

        return Inertia::render('welcome', [
            ...$snapshot,
            'seo' => $seo->resolveForRoute('home', '/', $snapshot['page']['title'] ?? 'Beranda AKULOLOS'),
        ]);
    }

    public function saveDraft(SaveHomepageDraftRequest $request, HomepageAction $homepage): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        try {
            $homepage->saveDraft(
                $actor,
                (string) $request->validated('title'),
                (string) $request->validated('body'),
            );
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Draft homepage disimpan.');
    }

    public function publish(PublishHomepageRequest $request, HomepageAction $homepage): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $rawPublishedAt = $request->validated('published_at');
        $publishedAt = is_string($rawPublishedAt) && $rawPublishedAt !== ''
            ? CarbonImmutable::parse($rawPublishedAt, 'UTC')
            : null;

        try {
            $homepage->publish($actor, $publishedAt);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Homepage berhasil diterbitkan.');
    }
}
