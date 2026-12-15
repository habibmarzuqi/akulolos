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

class KatalogAction
{
    public const CATALOG_SLUG = 'catalog';

    public const PUBLIC_CACHE_KEY = 'cms.catalog.public.v1';

    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Build and filter published public program catalog entries from non-private cache.
     *
     * @return array{
     *     intro: array{title: string, body_html: string, published_at: string|null}|null,
     *     filters: array{q: string, program: string},
     *     available_programs: list<string>,
     *     items: list<array{slug: string, title: string, excerpt: string, published_at: string|null}>
     * }
     */
    public function publicCatalog(string $search = '', string $programFilter = ''): array
    {
        $normalizedSearch = mb_substr(trim($search), 0, 100);
        $normalizedProgram = strtolower(trim($programFilter));
        if ($normalizedProgram === 'all' || preg_match('/^[a-z0-9-]*$/', $normalizedProgram) !== 1) {
            $normalizedProgram = '';
        }

        /** @var array{intro: array{title: string, body_html: string, published_at: string|null}|null, items: list<array{slug: string, title: string, excerpt: string, published_at: string|null}>} $snapshot */
        $snapshot = Cache::remember(self::PUBLIC_CACHE_KEY, now()->addMinutes(5), function (): array {
            $now = now('UTC')->format('Y-m-d H:i:s.u');

            /** @var Page|null $introPage */
            $introPage = Page::query()
                ->where('slug', self::CATALOG_SLUG)
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $now)
                ->first();

            $programPages = Page::query()
                ->where('slug', 'like', LandingPageAction::SLUG_PREFIX.'%')
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $now)
                ->orderBy('title')
                ->get(['slug', 'title', 'body', 'published_at']);

            $items = $programPages->map(function (Page $page): array {
                $programSlug = substr($page->slug, strlen(LandingPageAction::SLUG_PREFIX));
                $plain = trim(strip_tags($this->sanitizer->sanitize($page->body)));
                $excerpt = mb_strlen($plain) > 160 ? mb_substr($plain, 0, 157).'...' : $plain;

                return [
                    'slug' => $programSlug,
                    'title' => $page->title,
                    'excerpt' => $excerpt,
                    'published_at' => $page->published_at?->toISOString(),
                ];
            })->all();

            return [
                'intro' => $introPage !== null ? [
                    'title' => $introPage->title,
                    'body_html' => $this->sanitizer->sanitize($introPage->body),
                    'published_at' => $introPage->published_at?->toISOString(),
                ] : null,
                'items' => $items,
            ];
        });

        $availablePrograms = array_values(array_unique(array_map(
            static fn (array $item): string => $item['slug'],
            $snapshot['items'],
        )));

        $filteredItems = array_values(array_filter(
            $snapshot['items'],
            static function (array $item) use ($normalizedSearch, $normalizedProgram): bool {
                if ($normalizedProgram !== '' && $item['slug'] !== $normalizedProgram) {
                    return false;
                }

                if ($normalizedSearch !== '') {
                    $needle = mb_strtolower($normalizedSearch);
                    $haystack = mb_strtolower($item['title'].' '.$item['excerpt'].' '.$item['slug']);

                    return str_contains($haystack, $needle);
                }

                return true;
            }
        ));

        return [
            'intro' => $snapshot['intro'],
            'filters' => [
                'q' => $normalizedSearch,
                'program' => $normalizedProgram,
            ],
            'available_programs' => $availablePrograms,
            'items' => $filteredItems,
        ];
    }

    public function saveDraft(User $actor, string $title, string $body): Page
    {
        $cleanTitle = trim($title);
        if ($cleanTitle === '') {
            throw new InvalidArgumentException('Judul katalog tidak boleh kosong.');
        }

        $sanitizedBody = $this->sanitizer->sanitize($body);

        return DB::transaction(function () use ($actor, $cleanTitle, $sanitizedBody): Page {
            $page = Page::query()->updateOrCreate(
                ['slug' => self::CATALOG_SLUG],
                [
                    'title' => $cleanTitle,
                    'body' => $sanitizedBody,
                    'status' => 'draft',
                    'published_at' => null,
                ]
            );

            Cache::forget(self::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.catalog.draft_saved',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: ['slug' => $page->slug],
            );

            return $page;
        });
    }

    public function publish(User $actor, ?CarbonImmutable $publishedAt = null): Page
    {
        return DB::transaction(function () use ($actor, $publishedAt): Page {
            /** @var Page|null $page */
            $page = Page::query()->where('slug', self::CATALOG_SLUG)->lockForUpdate()->first();
            if ($page === null) {
                throw new InvalidArgumentException('Draft pengantar katalog belum tersedia.');
            }

            $publishTimestamp = $publishedAt ?? now('UTC');

            $page->forceFill([
                'status' => 'published',
                'published_at' => $publishTimestamp,
            ])->save();

            Cache::forget(self::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.catalog.published',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: [
                    'slug' => $page->slug,
                    'published_at' => $publishTimestamp->toISOString(),
                ],
            );

            return $page;
        });
    }
}
