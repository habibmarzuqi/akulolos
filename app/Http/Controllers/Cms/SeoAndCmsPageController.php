<?php

namespace App\Http\Controllers\Cms;

use App\Domain\Cms\Actions\SeoAction;
use App\Domain\Cms\Queries\CmsOverviewQuery;
use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\PublishSeoRequest;
use App\Http\Requests\Cms\SaveSeoDraftRequest;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response as HttpResponse;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class SeoAndCmsPageController extends Controller
{
    public function index(Request $request, CmsOverviewQuery $query): Response
    {
        Gate::authorize('cms.viewAny');

        $user = $request->user();

        return Inertia::render('admin/website-and-cms', [
            ...$query->summary(),
            'abilities' => [
                'canManageHomepage' => $user?->can('m02.homepage') ?? false,
                'canManageSeo' => $user?->can('m02.seo') ?? false,
                'canManageBanners' => $user?->can('m02.banner') ?? false,
                'canManageTestimonials' => $user?->can('m02.testimoni') ?? false,
                'canManageMedia' => $user?->can('m02.media-library') ?? false,
            ],
            'status' => $request->session()->get('status'),
        ]);
    }

    public function saveSeoDraft(SaveSeoDraftRequest $request, SeoAction $seo): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        /** @var array<string, array{meta_title?: string|null, meta_description?: string|null, canonical_url?: string|null, robots?: string|null}> $entries */
        $entries = $request->validated('entries');

        try {
            $seo->saveDraft($actor, $entries);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Draft konfigurasi SEO disimpan.');
    }

    public function publishSeo(PublishSeoRequest $request, SeoAction $seo): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();
        $rawPublishedAt = $request->validated('published_at');
        $publishedAt = is_string($rawPublishedAt) && $rawPublishedAt !== ''
            ? CarbonImmutable::parse($rawPublishedAt, 'UTC')
            : null;

        try {
            $seo->publish($actor, $publishedAt);
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['cms' => $e->getMessage()]);
        }

        return back()->with('status', 'Konfigurasi SEO berhasil diterbitkan.');
    }

    public function sitemap(SeoAction $seo): HttpResponse
    {
        return response($seo->buildSitemapXml(), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
