<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Article;
use App\Models\Page;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SeoAction
{
    public const SEO_SLUG = 'seo-config';

    public const PUBLIC_CACHE_KEY = 'cms.seo.public.v1';

    public const SITEMAP_CACHE_KEY = 'cms.sitemap.xml.v1';

    /**
     * @var list<string>
     */
    public const ALLOWED_ROBOTS = [
        'index,follow',
        'noindex,follow',
        'index,nofollow',
        'noindex,nofollow',
    ];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * @return array<string, array{meta_title: string, meta_description: string, canonical_url: string, robots: string}>
     */
    public function publishedConfig(): array
    {
        /** @var array<string, array{meta_title: string, meta_description: string, canonical_url: string, robots: string}> */
        return Cache::remember(self::PUBLIC_CACHE_KEY, now()->addMinutes(5), function (): array {
            $nowSql = now('UTC')->format('Y-m-d H:i:s.u');

            /** @var Page|null $page */
            $page = Page::query()
                ->where('slug', self::SEO_SLUG)
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $nowSql)
                ->first();

            if ($page === null) {
                return [];
            }

            $decoded = json_decode($page->body, true);
            if (! is_array($decoded) || ! isset($decoded['entries']) || ! is_array($decoded['entries'])) {
                return [];
            }

            return $decoded['entries'];
        });
    }

    /**
     * @return array{meta_title: string|null, meta_description: string|null, canonical_url: string, robots: string}
     */
    public function resolveForRoute(string $routeKey, string $defaultPath, ?string $fallbackTitle = null): array
    {
        $entries = $this->publishedConfig();
        $entry = $entries[$routeKey] ?? null;

        return [
            'meta_title' => is_array($entry) && ($entry['meta_title'] ?? '') !== '' ? $entry['meta_title'] : $fallbackTitle,
            'meta_description' => is_array($entry) && ($entry['meta_description'] ?? '') !== '' ? $entry['meta_description'] : null,
            'canonical_url' => is_array($entry) && ($entry['canonical_url'] ?? '') !== '' ? $entry['canonical_url'] : url($defaultPath),
            'robots' => is_array($entry) && ($entry['robots'] ?? '') !== '' ? $entry['robots'] : 'index,follow',
        ];
    }

    /**
     * @param  array<string, array{meta_title?: string|null, meta_description?: string|null, canonical_url?: string|null, robots?: string|null}>  $entries
     */
    public function saveDraft(User $actor, array $entries): Page
    {
        $sanitized = [];

        foreach ($entries as $routeKey => $entry) {
            $cleanKey = strtolower(trim((string) $routeKey));
            if ($cleanKey === '' || preg_match('/^[a-z0-9:_-]+$/', $cleanKey) !== 1) {
                throw new InvalidArgumentException("Route key SEO '{$routeKey}' tidak valid.");
            }

            $metaTitle = mb_substr(trim((string) ($entry['meta_title'] ?? '')), 0, 160);
            $metaDescription = mb_substr(trim((string) ($entry['meta_description'] ?? '')), 0, 320);
            $canonicalRaw = trim((string) ($entry['canonical_url'] ?? ''));
            $robots = trim((string) ($entry['robots'] ?? 'index,follow'));

            if ($canonicalRaw !== '' && ! $this->isValidCanonical($canonicalRaw)) {
                throw new InvalidArgumentException("Canonical URL '{$canonicalRaw}' tidak valid.");
            }

            if (! in_array($robots, self::ALLOWED_ROBOTS, true)) {
                throw new InvalidArgumentException("Directive robots '{$robots}' tidak valid.");
            }

            $sanitized[$cleanKey] = [
                'meta_title' => $metaTitle,
                'meta_description' => $metaDescription,
                'canonical_url' => $canonicalRaw,
                'robots' => $robots,
            ];
        }

        $encoded = json_encode(['entries' => $sanitized], JSON_THROW_ON_ERROR);

        return DB::transaction(function () use ($actor, $encoded, $sanitized): Page {
            $page = Page::query()->updateOrCreate(
                ['slug' => self::SEO_SLUG],
                [
                    'title' => 'Konfigurasi SEO Publik',
                    'body' => $encoded,
                    'status' => 'draft',
                    'published_at' => null,
                ]
            );

            $this->invalidateCaches();

            $this->audit->log(
                action: 'm02.seo.draft_saved',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: ['routes_count' => count($sanitized)],
            );

            return $page;
        });
    }

    public function publish(User $actor, ?CarbonImmutable $publishedAt = null): Page
    {
        return DB::transaction(function () use ($actor, $publishedAt): Page {
            /** @var Page|null $page */
            $page = Page::query()->where('slug', self::SEO_SLUG)->lockForUpdate()->first();
            if ($page === null) {
                throw new InvalidArgumentException('Draft konfigurasi SEO belum tersedia.');
            }

            $publishTimestamp = $publishedAt ?? now('UTC');

            $page->forceFill([
                'status' => 'published',
                'published_at' => $publishTimestamp,
            ])->save();

            $this->invalidateCaches();

            $this->audit->log(
                action: 'm02.seo.published',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: ['published_at' => $publishTimestamp->toISOString()],
            );

            return $page;
        });
    }

    public function buildSitemapXml(): string
    {
        /** @var string|null $cached */
        $cached = Cache::get(self::SITEMAP_CACHE_KEY);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        $nowUtc = CarbonImmutable::now('UTC');
        $nowSql = $nowUtc->format('Y-m-d H:i:s.u');
        $publishedSeo = $this->publishedConfig();

        $urls = [];
        $staticRoutes = [
            'home' => '/',
            'programs' => '/programs',
            'articles' => '/articles',
            'faq' => '/faq',
        ];

        foreach ($staticRoutes as $key => $path) {
            $robots = $publishedSeo[$key]['robots'] ?? 'index,follow';
            if (str_starts_with($robots, 'noindex')) {
                continue;
            }
            $canonical = ($publishedSeo[$key]['canonical_url'] ?? '') !== ''
                ? $this->toAbsoluteUrl($publishedSeo[$key]['canonical_url'])
                : url($path);
            $urls[] = ['loc' => $canonical, 'lastmod' => null];
        }

        $programPages = Page::query()
            ->where('slug', 'like', LandingPageAction::SLUG_PREFIX.'%')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $nowSql)
            ->orderBy('slug')
            ->get(['slug', 'updated_at']);

        foreach ($programPages as $page) {
            $programSlug = substr($page->slug, strlen(LandingPageAction::SLUG_PREFIX));
            $urls[] = [
                'loc' => url("/programs/{$programSlug}"),
                'lastmod' => $page->updated_at->toAtomString(),
            ];
        }

        $articles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $nowSql)
            ->orderByDesc('published_at')
            ->get(['slug', 'updated_at']);

        foreach ($articles as $article) {
            $urls[] = [
                'loc' => url("/articles/{$article->slug}"),
                'lastmod' => $article->updated_at->toAtomString(),
            ];
        }

        $lines = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">',
        ];

        foreach ($urls as $item) {
            $lines[] = '  <url>';
            $lines[] = '    <loc>'.htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</loc>';
            if ($item['lastmod'] !== null) {
                $lines[] = '    <lastmod>'.htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8').'</lastmod>';
            }
            $lines[] = '  </url>';
        }

        $lines[] = '</urlset>';
        $xml = implode("\n", $lines);

        Cache::put(self::SITEMAP_CACHE_KEY, $xml, $nowUtc->addMinutes(5));

        return $xml;
    }

    private function invalidateCaches(): void
    {
        Cache::forget(self::PUBLIC_CACHE_KEY);
        Cache::forget(self::SITEMAP_CACHE_KEY);
    }

    private function isValidCanonical(string $url): bool
    {
        if (str_starts_with($url, '/')) {
            return ! str_starts_with($url, '//');
        }

        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true);
    }

    private function toAbsoluteUrl(string $canonical): string
    {
        if (str_starts_with($canonical, '/')) {
            return url($canonical);
        }

        return $canonical;
    }
}
