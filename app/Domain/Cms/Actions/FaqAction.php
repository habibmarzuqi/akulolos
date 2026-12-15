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

class FaqAction
{
    public const SLUG_PREFIX = 'faq-';

    public const PUBLIC_CACHE_KEY = 'cms.faq.public.v1';

    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $audit,
    ) {}

    public function normalizeCategorySlug(string $category): string
    {
        $normalized = strtolower(trim($category));
        if ($normalized === '' || preg_match('/^[a-z0-9-]+$/', $normalized) !== 1) {
            throw new InvalidArgumentException('Slug kategori FAQ tidak valid.');
        }

        return $normalized;
    }

    /**
     * @return array{
     *     filters: array{q: string, category: string},
     *     available_categories: list<array{slug: string, title: string}>,
     *     categories: list<array{slug: string, title: string, published_at: string|null, items: list<array{question: string, answer_html: string}>}>
     * }
     */
    public function publicFaqs(string $search = '', string $categoryFilter = ''): array
    {
        $normalizedSearch = mb_substr(trim($search), 0, 100);
        $normalizedCategory = strtolower(trim($categoryFilter));
        if ($normalizedCategory === 'all' || preg_match('/^[a-z0-9-]*$/', $normalizedCategory) !== 1) {
            $normalizedCategory = '';
        }

        $published = $this->cachedPublishedCategories();

        $availableCategories = array_map(
            static fn (array $category): array => [
                'slug' => $category['slug'],
                'title' => $category['title'],
            ],
            $published
        );

        $filtered = [];
        foreach ($published as $category) {
            if ($normalizedCategory !== '' && $category['slug'] !== $normalizedCategory) {
                continue;
            }

            $items = $category['items'];
            if ($normalizedSearch !== '') {
                $needle = mb_strtolower($normalizedSearch);
                $categoryMatches = str_contains(mb_strtolower($category['title']), $needle);

                if (! $categoryMatches) {
                    $items = array_values(array_filter(
                        $items,
                        static fn (array $item): bool => str_contains(
                            mb_strtolower($item['question'].' '.strip_tags($item['answer_html'])),
                            $needle
                        )
                    ));
                }

                if ($items === []) {
                    continue;
                }
            }

            $filtered[] = [
                'slug' => $category['slug'],
                'title' => $category['title'],
                'published_at' => $category['published_at'],
                'items' => $items,
            ];
        }

        return [
            'filters' => [
                'q' => $normalizedSearch,
                'category' => $normalizedCategory,
            ],
            'available_categories' => $availableCategories,
            'categories' => $filtered,
        ];
    }

    /**
     * @param  list<array{question: string, answer: string}>  $items
     */
    public function saveDraft(User $actor, string $categorySlug, string $title, array $items): Page
    {
        $normalizedSlug = $this->normalizeCategorySlug($categorySlug);
        $cleanTitle = trim($title);
        if ($cleanTitle === '') {
            throw new InvalidArgumentException('Judul kategori FAQ tidak boleh kosong.');
        }

        $sanitizedItems = [];
        foreach ($items as $item) {
            $question = trim((string) ($item['question'] ?? ''));
            $answerHtml = $this->sanitizer->sanitize((string) ($item['answer'] ?? ''));
            if ($question === '' || $answerHtml === '') {
                throw new InvalidArgumentException('Setiap pertanyaan dan jawaban FAQ wajib diisi.');
            }

            $sanitizedItems[] = [
                'question' => $question,
                'answer_html' => $answerHtml,
            ];
        }

        $encodedBody = json_encode(['items' => $sanitizedItems], JSON_THROW_ON_ERROR);
        $pageSlug = self::SLUG_PREFIX.$normalizedSlug;

        return DB::transaction(function () use ($actor, $normalizedSlug, $pageSlug, $cleanTitle, $encodedBody, $sanitizedItems): Page {
            $page = Page::query()->updateOrCreate(
                ['slug' => $pageSlug],
                [
                    'title' => $cleanTitle,
                    'body' => $encodedBody,
                    'status' => 'draft',
                    'published_at' => null,
                ]
            );

            Cache::forget(self::PUBLIC_CACHE_KEY);
            Cache::forget(PencarianAction::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.faq.draft_saved',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: [
                    'category' => $normalizedSlug,
                    'items_count' => count($sanitizedItems),
                ],
            );

            return $page;
        });
    }

    public function publish(User $actor, string $categorySlug, ?CarbonImmutable $publishedAt = null): Page
    {
        $normalizedSlug = $this->normalizeCategorySlug($categorySlug);
        $pageSlug = self::SLUG_PREFIX.$normalizedSlug;

        return DB::transaction(function () use ($actor, $normalizedSlug, $pageSlug, $publishedAt): Page {
            /** @var Page|null $page */
            $page = Page::query()->where('slug', $pageSlug)->lockForUpdate()->first();
            if ($page === null) {
                throw new InvalidArgumentException("Draft kategori FAQ '{$normalizedSlug}' belum tersedia.");
            }

            $publishTimestamp = $publishedAt ?? now('UTC');

            $page->forceFill([
                'status' => 'published',
                'published_at' => $publishTimestamp,
            ])->save();

            Cache::forget(self::PUBLIC_CACHE_KEY);
            Cache::forget(PencarianAction::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.faq.published',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: [
                    'category' => $normalizedSlug,
                    'published_at' => $publishTimestamp->toISOString(),
                ],
            );

            return $page;
        });
    }

    /**
     * @return list<array{slug: string, title: string, published_at: string|null, items: list<array{question: string, answer_html: string}>}>
     */
    private function cachedPublishedCategories(): array
    {
        /** @var list<array{slug: string, title: string, published_at: string|null, items: list<array{question: string, answer_html: string}>}>|null $cached */
        $cached = Cache::get(self::PUBLIC_CACHE_KEY);
        if (is_array($cached)) {
            return $cached;
        }

        $nowUtc = CarbonImmutable::now('UTC');
        $nowSql = $nowUtc->format('Y-m-d H:i:s.u');

        $pages = Page::query()
            ->where('slug', 'like', self::SLUG_PREFIX.'%')
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $nowSql)
            ->orderBy('title')
            ->get(['slug', 'title', 'body', 'published_at']);

        $categories = $pages->map(function (Page $page): array {
            $categorySlug = substr($page->slug, strlen(self::SLUG_PREFIX));
            $decoded = json_decode($page->body, true);
            $rawItems = is_array($decoded) && isset($decoded['items']) && is_array($decoded['items'])
                ? $decoded['items']
                : [];

            $items = [];
            foreach ($rawItems as $rawItem) {
                if (! is_array($rawItem)) {
                    continue;
                }
                $question = trim((string) ($rawItem['question'] ?? ''));
                $answerHtml = $this->sanitizer->sanitize((string) ($rawItem['answer_html'] ?? ''));
                if ($question !== '' && $answerHtml !== '') {
                    $items[] = [
                        'question' => $question,
                        'answer_html' => $answerHtml,
                    ];
                }
            }

            return [
                'slug' => $categorySlug,
                'title' => $page->title,
                'published_at' => $page->published_at?->toISOString(),
                'items' => $items,
            ];
        })->all();

        $nextScheduled = Page::query()
            ->where('slug', 'like', self::SLUG_PREFIX.'%')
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

        Cache::put(self::PUBLIC_CACHE_KEY, $categories, $ttl);

        return $categories;
    }
}
