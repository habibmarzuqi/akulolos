<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Cms\Services\HtmlSanitizer;
use App\Domain\Security\Services\AuditLogger;
use App\Models\Article;
use App\Models\Page;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;

class PencarianAction
{
    public const PUBLIC_CACHE_KEY = 'cms.search.index.v1';

    /**
     * @var list<string>
     */
    public const ALLOWED_TYPES = ['all', 'program', 'article', 'faq'];

    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * @return array{
     *     filters: array{q: string, type: string},
     *     results: list<array{type: string, slug: string, title: string, excerpt: string, url: string, published_at: string|null}>,
     *     total_indexed: int
     * }
     */
    public function search(string $query = '', string $type = 'all'): array
    {
        $normalizedQuery = mb_substr(trim($query), 0, 100);
        $normalizedType = strtolower(trim($type));
        if (! in_array($normalizedType, self::ALLOWED_TYPES, true)) {
            $normalizedType = 'all';
        }

        $entries = $this->publicIndex();

        $results = array_values(array_filter(
            $entries,
            static function (array $entry) use ($normalizedQuery, $normalizedType): bool {
                if ($normalizedType !== 'all' && $entry['type'] !== $normalizedType) {
                    return false;
                }

                if ($normalizedQuery !== '') {
                    $needle = mb_strtolower($normalizedQuery);
                    $haystack = mb_strtolower($entry['title'].' '.$entry['excerpt'].' '.$entry['slug']);

                    return str_contains($haystack, $needle);
                }

                return true;
            }
        ));

        return [
            'filters' => [
                'q' => $normalizedQuery,
                'type' => $normalizedType,
            ],
            'results' => $results,
            'total_indexed' => count($entries),
        ];
    }

    /**
     * @return list<array{type: string, slug: string, title: string, excerpt: string, url: string, published_at: string|null}>
     */
    public function rebuildIndex(User $actor): array
    {
        Cache::forget(self::PUBLIC_CACHE_KEY);
        $entries = $this->publicIndex();

        $this->audit->log(
            action: 'm02.search.reindexed',
            resourceType: 'search_index',
            resourceId: self::PUBLIC_CACHE_KEY,
            actor: $actor,
            metadata: ['indexed_count' => count($entries)],
        );

        return $entries;
    }

    /**
     * @return list<array{type: string, slug: string, title: string, excerpt: string, url: string, published_at: string|null}>
     */
    private function publicIndex(): array
    {
        /** @var list<array{type: string, slug: string, title: string, excerpt: string, url: string, published_at: string|null}>|null $cached */
        $cached = Cache::get(self::PUBLIC_CACHE_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        $nowUtc = CarbonImmutable::now('UTC');
        $nowSql = $nowUtc->format('Y-m-d H:i:s.u');
        $entries = [];

        // Published program landing pages
        $programPages = Page::query()
            ->where('slug', 'like', LandingPageAction::SLUG_PREFIX.'%')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $nowSql)
            ->orderBy('title')
            ->get(['slug', 'title', 'body', 'published_at']);

        foreach ($programPages as $page) {
            $programSlug = substr($page->slug, strlen(LandingPageAction::SLUG_PREFIX));
            $plain = trim(strip_tags($this->sanitizer->sanitize($page->body)));
            $entries[] = [
                'type' => 'program',
                'slug' => $programSlug,
                'title' => $page->title,
                'excerpt' => $this->excerpt($plain),
                'url' => "/programs/{$programSlug}",
                'published_at' => $page->published_at?->toISOString(),
            ];
        }

        // Published articles
        $articles = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $nowSql)
            ->orderByDesc('published_at')
            ->get(['slug', 'title', 'body', 'published_at']);

        foreach ($articles as $article) {
            $plain = trim(strip_tags($this->sanitizer->sanitize($article->body)));
            $entries[] = [
                'type' => 'article',
                'slug' => $article->slug,
                'title' => $article->title,
                'excerpt' => $this->excerpt($plain),
                'url' => "/articles/{$article->slug}",
                'published_at' => $article->published_at?->toISOString(),
            ];
        }

        // Published FAQ categories
        $faqPages = Page::query()
            ->where('slug', 'like', FaqAction::SLUG_PREFIX.'%')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $nowSql)
            ->orderBy('title')
            ->get(['slug', 'title', 'body', 'published_at']);

        foreach ($faqPages as $faqPage) {
            $catSlug = substr($faqPage->slug, strlen(FaqAction::SLUG_PREFIX));
            $decoded = json_decode($faqPage->body, true);
            $parts = [];
            if (is_array($decoded) && isset($decoded['items']) && is_array($decoded['items'])) {
                foreach ($decoded['items'] as $item) {
                    if (! is_array($item)) {
                        continue;
                    }
                    $parts[] = trim((string) ($item['question'] ?? ''));
                    $parts[] = trim(strip_tags((string) ($item['answer_html'] ?? '')));
                }
            }

            $entries[] = [
                'type' => 'faq',
                'slug' => $catSlug,
                'title' => $faqPage->title,
                'excerpt' => $this->excerpt(implode(' ', array_filter($parts))),
                'url' => "/faq?category={$catSlug}",
                'published_at' => $faqPage->published_at?->toISOString(),
            ];
        }

        $ttl = $this->computeDynamicTtl($nowUtc, $nowSql);
        Cache::put(self::PUBLIC_CACHE_KEY, $entries, $ttl);

        return $entries;
    }

    private function computeDynamicTtl(CarbonImmutable $nowUtc, string $nowSql): CarbonImmutable
    {
        $ttl = $nowUtc->addMinutes(5);

        $nextPage = Page::query()
            ->where(static function ($query): void {
                $query->where('slug', 'like', LandingPageAction::SLUG_PREFIX.'%')
                    ->orWhere('slug', 'like', FaqAction::SLUG_PREFIX.'%');
            })
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '>', $nowSql)
            ->min('published_at');

        $nextArticle = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '>', $nowSql)
            ->min('published_at');

        foreach ([$nextPage, $nextArticle] as $candidate) {
            if (is_string($candidate) && $candidate !== '') {
                $carbon = CarbonImmutable::parse($candidate, 'UTC');
                if ($carbon->greaterThan($nowUtc) && $carbon->lessThan($ttl)) {
                    $ttl = $carbon;
                }
            }
        }

        return $ttl;
    }

    private function excerpt(string $plain): string
    {
        if (mb_strlen($plain) <= 160) {
            return $plain;
        }

        return mb_substr($plain, 0, 157).'...';
    }
}
