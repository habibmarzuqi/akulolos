<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Banner;
use App\Models\MediaFile;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;

class BannerAction
{
    public const PUBLIC_CACHE_KEY = 'cms.banners.active.v1';

    /**
     * @var list<string>
     */
    public const ALLOWED_STATUSES = ['draft', 'active', 'archived'];

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Return active public banners within their publish window, cached with dynamic boundary TTL.
     *
     * @return list<array{id: int, title: string, target_url: string|null, image_url: string|null}>
     */
    public function activePublicBanners(int $limit = 5): array
    {
        /** @var list<array{id: int, title: string, target_url: string|null, image_url: string|null}>|null $cached */
        $cached = Cache::get(self::PUBLIC_CACHE_KEY);
        if (! is_array($cached)) {
            $nowUtc = CarbonImmutable::now('UTC');
            $nowSql = $nowUtc->format('Y-m-d H:i:s.u');

            $cached = Banner::query()
                ->with('media')
                ->where('status', 'active')
                ->where('start_at', '<=', $nowSql)
                ->where('end_at', '>=', $nowSql)
                ->whereHas('media', static fn ($query) => $query->where('visibility', 'public'))
                ->orderBy('start_at')
                ->limit(10)
                ->get()
                ->map(static function (Banner $banner): array {
                    $media = $banner->media;
                    $imageUrl = $media !== null && $media->visibility === 'public'
                        ? Storage::disk($media->disk)->url($media->path)
                        : null;

                    return [
                        'id' => $banner->id,
                        'title' => $banner->title,
                        'target_url' => $banner->target_url,
                        'image_url' => $imageUrl,
                    ];
                })
                ->all();

            $nextStart = Banner::query()
                ->where('status', 'active')
                ->where('start_at', '>', $nowSql)
                ->min('start_at');

            $nextEnd = Banner::query()
                ->where('status', 'active')
                ->where('start_at', '<=', $nowSql)
                ->where('end_at', '>', $nowSql)
                ->min('end_at');

            $ttl = $nowUtc->addMinutes(5);
            foreach ([$nextStart, $nextEnd] as $boundary) {
                if (is_string($boundary) && $boundary !== '') {
                    $boundaryCarbon = CarbonImmutable::parse($boundary, 'UTC');
                    if ($boundaryCarbon->greaterThan($nowUtc) && $boundaryCarbon->lessThan($ttl)) {
                        $ttl = $boundaryCarbon;
                    }
                }
            }

            Cache::put(self::PUBLIC_CACHE_KEY, $cached, $ttl);
        }

        return array_slice($cached, 0, max(1, $limit));
    }

    /**
     * @param  array{media_id: int, title: string, target_url?: string|null, start_at: string, end_at: string, status: string}  $input
     */
    public function create(User $actor, array $input): Banner
    {
        $validated = $this->validatePayload($input);

        return DB::transaction(function () use ($actor, $validated): Banner {
            $banner = Banner::query()->create($validated);

            $this->invalidateCaches();

            $this->audit->log(
                action: 'm02.banner.created',
                resourceType: 'banner',
                resourceId: $banner->id,
                actor: $actor,
                metadata: [
                    'status' => $banner->status,
                    'media_id' => $banner->media_id,
                ],
            );

            return $banner;
        });
    }

    /**
     * @param  array{media_id: int, title: string, target_url?: string|null, start_at: string, end_at: string, status: string}  $input
     */
    public function update(User $actor, Banner $banner, array $input): Banner
    {
        $validated = $this->validatePayload($input);

        return DB::transaction(function () use ($actor, $banner, $validated): Banner {
            $banner->forceFill($validated)->save();

            $this->invalidateCaches();

            $this->audit->log(
                action: 'm02.banner.updated',
                resourceType: 'banner',
                resourceId: $banner->id,
                actor: $actor,
                metadata: [
                    'status' => $banner->status,
                    'media_id' => $banner->media_id,
                ],
            );

            return $banner->refresh();
        });
    }

    /**
     * @param  array{media_id: int, title: string, target_url?: string|null, start_at: string, end_at: string, status: string}  $input
     * @return array{media_id: int, title: string, target_url: string|null, start_at: CarbonImmutable, end_at: CarbonImmutable, status: string}
     */
    private function validatePayload(array $input): array
    {
        $title = trim($input['title']);
        if ($title === '') {
            throw new InvalidArgumentException('Judul banner tidak boleh kosong.');
        }

        $status = trim($input['status']);
        if (! in_array($status, self::ALLOWED_STATUSES, true)) {
            throw new InvalidArgumentException('Status banner tidak valid.');
        }

        /** @var MediaFile|null $media */
        $media = MediaFile::query()->find($input['media_id']);
        if ($media === null || $media->visibility !== 'public') {
            throw new InvalidArgumentException('Banner hanya boleh menggunakan media dengan visibility public.');
        }

        $startAt = CarbonImmutable::parse($input['start_at'], 'UTC');
        $endAt = CarbonImmutable::parse($input['end_at'], 'UTC');
        if ($endAt->lessThanOrEqualTo($startAt)) {
            throw new InvalidArgumentException('Waktu selesai banner harus lebih lambat dari waktu mulai.');
        }

        $targetUrl = isset($input['target_url']) ? trim((string) $input['target_url']) : null;
        if ($targetUrl === '') {
            $targetUrl = null;
        }
        if ($targetUrl !== null && ! $this->isSafeUrl($targetUrl)) {
            throw new InvalidArgumentException('Target URL banner tidak valid.');
        }

        return [
            'media_id' => $media->id,
            'title' => $title,
            'target_url' => $targetUrl,
            'start_at' => $startAt,
            'end_at' => $endAt,
            'status' => $status,
        ];
    }

    private function isSafeUrl(string $url): bool
    {
        if (str_starts_with($url, '/')) {
            return ! str_starts_with($url, '//');
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        return is_string($scheme) && in_array(strtolower($scheme), ['http', 'https'], true);
    }

    private function invalidateCaches(): void
    {
        Cache::forget(self::PUBLIC_CACHE_KEY);
        Cache::forget(HomepageAction::PUBLIC_CACHE_KEY);
    }
}
