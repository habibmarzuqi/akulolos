<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Cms\Services\HtmlSanitizer;
use App\Domain\Security\Services\AuditLogger;
use App\Models\Article;
use App\Models\Page;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class HomepageAction
{
    public const HOME_SLUG = 'home';

    public const PUBLIC_CACHE_KEY = 'cms.homepage.public.v1';

    public function __construct(
        private readonly HtmlSanitizer $sanitizer,
        private readonly AuditLogger $audit,
        private readonly BannerAction $banners,
        private readonly TestimoniAction $testimonials,
    ) {}

    /**
     * Build and cache only sanitized, published, non-private homepage data.
     *
     * @return array{
     *     page: array{title: string, body_html: string, published_at: string|null}|null,
     *     banners: list<array{id: int, title: string, target_url: string|null, image_url: string|null}>,
     *     articles: list<array{id: int, slug: string, title: string, excerpt: string, published_at: string|null}>,
     *     catalog: list<array{code: string, name: string, summary: string, cta_href: string}>
     * }
     */
    public function publicSnapshot(): array
    {
        /** @var array{page: array{title: string, body_html: string, published_at: string|null}|null, articles: list<array{id: int, slug: string, title: string, excerpt: string, published_at: string|null}>, catalog: list<array{code: string, name: string, summary: string, cta_href: string}>} $snapshot */
        $snapshot = Cache::remember(self::PUBLIC_CACHE_KEY, now()->addMinutes(5), function (): array {
            $now = now('UTC')->format('Y-m-d H:i:s.u');

            /** @var Page|null $homePage */
            $homePage = Page::query()
                ->where('slug', self::HOME_SLUG)
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $now)
                ->first();

            $articles = Article::query()
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $now)
                ->orderByDesc('published_at')
                ->limit(3)
                ->get(['id', 'slug', 'title', 'body', 'published_at'])
                ->map(static function (Article $article): array {
                    $plain = trim(strip_tags($article->body));
                    $excerpt = mb_strlen($plain) > 140 ? mb_substr($plain, 0, 137).'...' : $plain;

                    return [
                        'id' => $article->id,
                        'slug' => $article->slug,
                        'title' => $article->title,
                        'excerpt' => $excerpt,
                        'published_at' => $article->published_at?->toISOString(),
                    ];
                })
                ->all();

            return [
                'page' => $homePage !== null ? [
                    'title' => $homePage->title,
                    'body_html' => $this->sanitizer->sanitize($homePage->body),
                    'published_at' => $homePage->published_at?->toISOString(),
                ] : null,
                'articles' => $articles,
                'catalog' => [
                    [
                        'code' => 'CPNS',
                        'name' => 'Tryout & Pembahasan CPNS SKD',
                        'summary' => 'Simulasi TWK, TIU, dan TKP berbasis CAT dengan evaluasi topik terarah.',
                        'cta_href' => '/register',
                    ],
                    [
                        'code' => 'SNBT',
                        'name' => 'Persiapan UTBK-SNBT',
                        'summary' => 'Latihan TPS dan literasi dengan analisis kesiapan kompetensi bertahap.',
                        'cta_href' => '/register',
                    ],
                    [
                        'code' => 'PPPK',
                        'name' => 'Paket Seleksi PPPK & Kedinasan',
                        'summary' => 'Bank soal terkurasi dan pemantauan progres belajar terstruktur.',
                        'cta_href' => '/register',
                    ],
                ],
            ];
        });

        return [
            ...$snapshot,
            'banners' => $this->banners->activePublicBanners(5),
            'testimonials' => $this->testimonials->publicTestimonials(6),
        ];
    }

    public function saveDraft(User $actor, string $title, string $body): Page
    {
        $sanitizedBody = $this->sanitizer->sanitize($body);
        $cleanTitle = trim($title);

        if ($cleanTitle === '') {
            throw new InvalidArgumentException('Judul homepage tidak boleh kosong.');
        }

        return DB::transaction(function () use ($actor, $cleanTitle, $sanitizedBody): Page {
            $page = Page::query()->updateOrCreate(
                ['slug' => self::HOME_SLUG],
                [
                    'title' => $cleanTitle,
                    'body' => $sanitizedBody,
                    'status' => 'draft',
                    'published_at' => null,
                ]
            );

            Cache::forget(self::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.homepage.draft_saved',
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
            $page = Page::query()->where('slug', self::HOME_SLUG)->lockForUpdate()->first();
            if ($page === null) {
                throw new InvalidArgumentException('Draft homepage belum tersedia untuk diterbitkan.');
            }

            $publishTimestamp = $publishedAt ?? now('UTC');

            $page->forceFill([
                'status' => 'published',
                'published_at' => $publishTimestamp,
            ])->save();

            Cache::forget(self::PUBLIC_CACHE_KEY);

            $this->audit->log(
                action: 'm02.homepage.published',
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
