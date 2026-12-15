<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Cms\Services\HtmlSanitizer;
use App\Domain\Security\Services\AuditLogger;
use App\Models\Page;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LandingPageAction
{
    public const SLUG_PREFIX = 'program-';

    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $audit,
        private readonly BannerAction $banners,
    ) {}

    public function normalizeProgramSlug(string $slug): string
    {
        $normalized = strtolower(trim($slug));
        if ($normalized === '' || preg_match('/^[a-z0-9-]+$/', $normalized) !== 1) {
            throw new InvalidArgumentException('Slug program tidak valid.');
        }

        return $normalized;
    }

    public function pageSlug(string $programSlug): string
    {
        return self::SLUG_PREFIX.$this->normalizeProgramSlug($programSlug);
    }

    public function cacheKey(string $programSlug): string
    {
        return 'cms.landing_page.'.$this->normalizeProgramSlug($programSlug).'.v1';
    }

    /**
     * Resolve published landing page for a program slug without exposing drafts or private media.
     *
     * @return array{
     *     program_slug: string,
     *     title: string,
     *     body_html: string,
     *     published_at: string|null,
     *     banners: list<array{id: int, title: string, target_url: string|null, image_url: string|null}>
     * }|null
     */
    public function publicLandingPage(string $programSlug): ?array
    {
        try {
            $normalizedSlug = $this->normalizeProgramSlug($programSlug);
        } catch (InvalidArgumentException) {
            return null;
        }

        $pageSlug = self::SLUG_PREFIX.$normalizedSlug;

        /** @var array{program_slug: string, title: string, body_html: string, published_at: string|null}|null $cachedPage */
        $cachedPage = Cache::remember($this->cacheKey($normalizedSlug), now()->addMinutes(5), function () use ($normalizedSlug, $pageSlug): ?array {
            $now = now('UTC')->format('Y-m-d H:i:s.u');

            /** @var Page|null $page */
            $page = Page::query()
                ->where('slug', $pageSlug)
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $now)
                ->first();

            if ($page === null) {
                return null;
            }

            return [
                'program_slug' => $normalizedSlug,
                'title' => $page->title,
                'body_html' => $this->sanitizer->sanitize($page->body),
                'published_at' => $page->published_at?->toISOString(),
            ];
        });

        if ($cachedPage === null) {
            return null;
        }

        return [
            ...$cachedPage,
            'banners' => $this->banners->activePublicBanners(3),
        ];
    }

    public function saveDraft(User $actor, string $programSlug, string $title, string $body): Page
    {
        $normalizedSlug = $this->normalizeProgramSlug($programSlug);
        $pageSlug = self::SLUG_PREFIX.$normalizedSlug;
        $cleanTitle = trim($title);
        if ($cleanTitle === '') {
            throw new InvalidArgumentException('Judul landing page tidak boleh kosong.');
        }

        $sanitizedBody = $this->sanitizer->sanitize($body);

        return DB::transaction(function () use ($actor, $normalizedSlug, $pageSlug, $cleanTitle, $sanitizedBody): Page {
            $page = Page::query()->updateOrCreate(
                ['slug' => $pageSlug],
                [
                    'title' => $cleanTitle,
                    'body' => $sanitizedBody,
                    'status' => 'draft',
                    'published_at' => null,
                ]
            );

            Cache::forget($this->cacheKey($normalizedSlug));
            Cache::forget(HomepageAction::PUBLIC_CACHE_KEY);
            Cache::forget(KatalogAction::PUBLIC_CACHE_KEY);
            Cache::forget(SeoAction::SITEMAP_CACHE_KEY);
            Cache::forget(PencarianAction::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.landing_page.draft_saved',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: ['program_slug' => $normalizedSlug],
            );

            return $page;
        });
    }

    public function publish(User $actor, string $programSlug, ?CarbonImmutable $publishedAt = null): Page
    {
        $normalizedSlug = $this->normalizeProgramSlug($programSlug);
        $pageSlug = self::SLUG_PREFIX.$normalizedSlug;

        return DB::transaction(function () use ($actor, $normalizedSlug, $pageSlug, $publishedAt): Page {
            /** @var Page|null $page */
            $page = Page::query()->where('slug', $pageSlug)->lockForUpdate()->first();
            if ($page === null) {
                throw new InvalidArgumentException("Draft landing page untuk '{$normalizedSlug}' belum tersedia.");
            }

            $publishTimestamp = $publishedAt ?? now('UTC');

            $page->forceFill([
                'status' => 'published',
                'published_at' => $publishTimestamp,
            ])->save();

            Cache::forget($this->cacheKey($normalizedSlug));
            Cache::forget(HomepageAction::PUBLIC_CACHE_KEY);
            Cache::forget(KatalogAction::PUBLIC_CACHE_KEY);
            Cache::forget(SeoAction::SITEMAP_CACHE_KEY);
            Cache::forget(PencarianAction::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.landing_page.published',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: [
                    'program_slug' => $normalizedSlug,
                    'published_at' => $publishTimestamp->toISOString(),
                ],
            );

            return $page;
        });
    }
}
