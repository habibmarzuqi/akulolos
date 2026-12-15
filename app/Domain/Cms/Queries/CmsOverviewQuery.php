<?php

namespace App\Domain\Cms\Queries;

use App\Domain\Cms\Actions\HomepageAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Domain\Cms\Actions\TestimoniAction;
use App\Models\Article;
use App\Models\Banner;
use App\Models\MediaFile;
use App\Models\Page;

class CmsOverviewQuery
{
    /**
     * @return array<string, mixed>
     */
    public function summary(): array
    {
        $homePage = Page::query()->where('slug', HomepageAction::HOME_SLUG)->first();
        $seoPage = Page::query()->where('slug', SeoAction::SEO_SLUG)->first();

        $seoEntries = [];
        if ($seoPage !== null) {
            $decoded = json_decode($seoPage->body, true);
            if (is_array($decoded) && isset($decoded['entries']) && is_array($decoded['entries'])) {
                $seoEntries = $decoded['entries'];
            }
        }

        return [
            'stats' => [
                'published_pages' => Page::query()->where('status', 'published')->count(),
                'draft_pages' => Page::query()->where('status', 'draft')->count(),
                'published_articles' => Article::query()->where('status', 'published')->count(),
                'active_banners' => Banner::query()->where('status', 'active')->count(),
                'media_files' => MediaFile::query()->count(),
            ],
            'homepage' => [
                'title' => $homePage?->title ?? 'Persiapan Seleksi Nasional & Karier Lebih Terukur',
                'body' => $homePage?->body ?? '<p>Latih kemampuan menghadapi CPNS, PPPK, dan UTBK-SNBT bersama AKULOLOS.</p>',
                'status' => $homePage?->status ?? 'draft',
                'published_at' => $homePage?->published_at?->toISOString(),
            ],
            'seo' => [
                'status' => $seoPage?->status ?? 'draft',
                'published_at' => $seoPage?->published_at?->toISOString(),
                'entries' => $seoEntries,
                'allowed_robots' => SeoAction::ALLOWED_ROBOTS,
            ],
            'banners' => Banner::query()
                ->with('media:id,path,visibility')
                ->latest('id')
                ->limit(25)
                ->get()
                ->map(static fn (Banner $banner): array => [
                    'id' => $banner->id,
                    'media_id' => $banner->media_id,
                    'media_path' => $banner->media?->path,
                    'title' => $banner->title,
                    'target_url' => $banner->target_url,
                    'start_at' => $banner->start_at->toISOString(),
                    'end_at' => $banner->end_at->toISOString(),
                    'status' => $banner->status,
                ])
                ->all(),
            'public_media' => MediaFile::query()
                ->where('visibility', 'public')
                ->latest('id')
                ->limit(50)
                ->get(['id', 'path', 'mime'])
                ->map(static fn (MediaFile $media): array => [
                    'id' => $media->id,
                    'path' => $media->path,
                    'mime' => $media->mime,
                ])
                ->all(),
            'media_items' => MediaFile::query()
                ->latest('id')
                ->limit(30)
                ->get(['id', 'disk', 'path', 'mime', 'size_bytes', 'sha256', 'visibility', 'created_at'])
                ->map(static fn (MediaFile $media): array => [
                    'id' => $media->id,
                    'disk' => $media->disk,
                    'path' => $media->path,
                    'mime' => $media->mime,
                    'size_bytes' => $media->size_bytes,
                    'sha256' => $media->sha256,
                    'visibility' => $media->visibility,
                    'created_at' => $media->created_at?->toISOString(),
                ])
                ->all(),
            'testimonials' => Page::query()
                ->where('slug', 'like', TestimoniAction::SLUG_PREFIX.'%')
                ->latest('id')
                ->limit(30)
                ->get(['id', 'title', 'body', 'status', 'published_at'])
                ->map(static function (Page $page): array {
                    $decoded = json_decode($page->body, true);

                    return [
                        'id' => $page->id,
                        'author_name' => $page->title,
                        'program_label' => is_array($decoded) ? (string) ($decoded['program_label'] ?? '') : '',
                        'quote' => is_array($decoded) ? (string) ($decoded['quote'] ?? '') : '',
                        'rating' => is_array($decoded) ? (int) ($decoded['rating'] ?? 5) : 5,
                        'moderation_status' => is_array($decoded) ? (string) ($decoded['moderation_status'] ?? 'pending') : 'pending',
                        'verified' => is_array($decoded) && (($decoded['verified'] ?? false) === true),
                        'status' => $page->status,
                    ];
                })
                ->all(),
        ];
    }
}
