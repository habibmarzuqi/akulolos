<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Cms\Services\HtmlSanitizer;
use App\Domain\Security\Services\AuditLogger;
use App\Models\Article;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ArtikelAction
{
    public const PUBLIC_CACHE_KEY = 'cms.articles.public.v1';

    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $audit,
    ) {}

    public function normalizeSlug(string $slug): string
    {
        $normalized = strtolower(trim($slug));
        if ($normalized === '' || preg_match('/^[a-z0-9-]+$/', $normalized) !== 1) {
            throw new InvalidArgumentException('Slug artikel tidak valid.');
        }

        return $normalized;
    }

    /**
     * @return array{
     *     filters: array{q: string},
     *     articles: list<array{id: int, slug: string, title: string, excerpt: string, published_at: string|null}>
     * }
     */
    public function publicIndex(string $search = ''): array
    {
        $normalizedSearch = mb_substr(trim($search), 0, 100);
        $articles = $this->cachedPublishedList();

        if ($normalizedSearch !== '') {
            $needle = mb_strtolower($normalizedSearch);
            $articles = array_values(array_filter(
                $articles,
                static fn (array $item): bool => str_contains(
                    mb_strtolower($item['title'].' '.$item['excerpt'].' '.$item['slug']),
                    $needle
                )
            ));
        }

        return [
            'filters' => ['q' => $normalizedSearch],
            'articles' => $articles,
        ];
    }

    /**
     * @return array{id: int, slug: string, title: string, body_html: string, published_at: string|null}|null
     */
    public function publicShow(string $slug): ?array
    {
        try {
            $normalizedSlug = $this->normalizeSlug($slug);
        } catch (InvalidArgumentException) {
            return null;
        }

        $now = now('UTC')->format('Y-m-d H:i:s.u');

        /** @var Article|null $article */
        $article = Article::query()
            ->where('slug', $normalizedSlug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now)
            ->first();

        if ($article === null) {
            return null;
        }

        return [
            'id' => $article->id,
            'slug' => $article->slug,
            'title' => $article->title,
            'body_html' => $this->sanitizer->sanitize($article->body),
            'published_at' => $article->published_at?->toISOString(),
        ];
    }

    public function createDraft(User $actor, string $slug, string $title, string $body): Article
    {
        $normalizedSlug = $this->normalizeSlug($slug);
        $cleanTitle = trim($title);
        if ($cleanTitle === '') {
            throw new InvalidArgumentException('Judul artikel tidak boleh kosong.');
        }

        $sanitizedBody = $this->sanitizer->sanitize($body);

        return DB::transaction(function () use ($actor, $normalizedSlug, $cleanTitle, $sanitizedBody): Article {
            if (Article::query()->where('slug', $normalizedSlug)->exists()) {
                throw new InvalidArgumentException("Slug artikel '{$normalizedSlug}' sudah digunakan.");
            }

            $article = Article::query()->create([
                'author_id' => $actor->id,
                'slug' => $normalizedSlug,
                'title' => $cleanTitle,
                'body' => $sanitizedBody,
                'status' => 'draft',
                'published_at' => null,
            ]);

            $this->invalidateCaches();

            $this->audit->log(
                action: 'm02.article.created',
                resourceType: 'article',
                resourceId: $article->id,
                actor: $actor,
                metadata: ['slug' => $article->slug],
            );

            return $article;
        });
    }

    public function update(User $actor, Article $article, string $title, string $body): Article
    {
        $cleanTitle = trim($title);
        if ($cleanTitle === '') {
            throw new InvalidArgumentException('Judul artikel tidak boleh kosong.');
        }

        $sanitizedBody = $this->sanitizer->sanitize($body);

        return DB::transaction(function () use ($actor, $article, $cleanTitle, $sanitizedBody): Article {
            $article->forceFill([
                'title' => $cleanTitle,
                'body' => $sanitizedBody,
            ])->save();

            $this->invalidateCaches();

            $this->audit->log(
                action: 'm02.article.updated',
                resourceType: 'article',
                resourceId: $article->id,
                actor: $actor,
                metadata: ['slug' => $article->slug],
            );

            return $article->refresh();
        });
    }

    public function publish(User $actor, Article $article, ?CarbonImmutable $publishedAt = null): Article
    {
        return DB::transaction(function () use ($actor, $article, $publishedAt): Article {
            $publishTimestamp = $publishedAt ?? now('UTC');

            $article->forceFill([
                'status' => 'published',
                'published_at' => $publishTimestamp,
            ])->save();

            $this->invalidateCaches();

            $this->audit->log(
                action: 'm02.article.published',
                resourceType: 'article',
                resourceId: $article->id,
                actor: $actor,
                metadata: [
                    'slug' => $article->slug,
                    'published_at' => $publishTimestamp->toISOString(),
                ],
            );

            return $article->refresh();
        });
    }

    /**
     * @return list<array{id: int, slug: string, title: string, excerpt: string, published_at: string|null}>
     */
    private function cachedPublishedList(): array
    {
        /** @var list<array{id: int, slug: string, title: string, excerpt: string, published_at: string|null}>|null $cached */
        $cached = Cache::get(self::PUBLIC_CACHE_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        $nowUtc = CarbonImmutable::now('UTC');
        $nowSql = $nowUtc->format('Y-m-d H:i:s.u');

        $items = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $nowSql)
            ->orderByDesc('published_at')
            ->limit(50)
            ->get(['id', 'slug', 'title', 'body', 'published_at'])
            ->map(function (Article $article): array {
                $plain = trim(strip_tags($this->sanitizer->sanitize($article->body)));
                $excerpt = mb_strlen($plain) > 160 ? mb_substr($plain, 0, 157).'...' : $plain;

                return [
                    'id' => $article->id,
                    'slug' => $article->slug,
                    'title' => $article->title,
                    'excerpt' => $excerpt,
                    'published_at' => $article->published_at?->toISOString(),
                ];
            })
            ->all();

        $nextScheduled = Article::query()
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '>', $nowSql)
            ->min('published_at');

        $ttl = $nowUtc->addMinutes(5);
        if (is_string($nextScheduled) && $nextScheduled !== '') {
            $nextCarbon = CarbonImmutable::parse($nextScheduled, 'UTC');
            if ($nextCarbon->greaterThan($nowUtc) && $nextCarbon->lessThan($ttl)) {
                $ttl = $nextCarbon;
            }
        }

        Cache::put(self::PUBLIC_CACHE_KEY, $items, $ttl);

        return $items;
    }

    private function invalidateCaches(): void
    {
        Cache::forget(self::PUBLIC_CACHE_KEY);
        Cache::forget(HomepageAction::PUBLIC_CACHE_KEY);
        Cache::forget(SeoAction::SITEMAP_CACHE_KEY);
        Cache::forget(PencarianAction::PUBLIC_CACHE_KEY);
    }
}
