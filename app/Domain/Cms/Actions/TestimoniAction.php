<?php

namespace App\Domain\Cms\Actions;

use App\Domain\Security\Services\AuditLogger;
use App\Models\Page;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class TestimoniAction
{
    public const SLUG_PREFIX = 'testimonial-';

    public const PUBLIC_CACHE_KEY = 'cms.testimonials.public.v1';

    public function __construct(
        private readonly AuditLogger $audit,
    ) {}

    /**
     * Return approved & verified public testimonials without exposing user IDs or internal notes.
     *
     * @return list<array{id: int, author_name: string, program_label: string, quote: string, rating: int, published_at: string|null}>
     */
    public function publicTestimonials(int $limit = 6): array
    {
        /** @var list<array{id: int, author_name: string, program_label: string, quote: string, rating: int, published_at: string|null}> $cached */
        $cached = Cache::remember(self::PUBLIC_CACHE_KEY, now()->addMinutes(5), function (): array {
            $nowSql = now('UTC')->format('Y-m-d H:i:s.u');

            return Page::query()
                ->where('slug', 'like', self::SLUG_PREFIX.'%')
                ->where('status', 'published')
                ->whereNotNull('published_at')
                ->where('published_at', '<=', $nowSql)
                ->orderByDesc('published_at')
                ->limit(12)
                ->get(['id', 'title', 'body', 'published_at'])
                ->map(static function (Page $page): ?array {
                    $decoded = json_decode($page->body, true);
                    if (! is_array($decoded) || ($decoded['verified'] ?? false) !== true) {
                        return null;
                    }

                    return [
                        'id' => $page->id,
                        'author_name' => $page->title,
                        'program_label' => (string) ($decoded['program_label'] ?? 'Peserta AKULOLOS'),
                        'quote' => (string) ($decoded['quote'] ?? ''),
                        'rating' => (int) ($decoded['rating'] ?? 5),
                        'published_at' => $page->published_at?->toISOString(),
                    ];
                })
                ->filter()
                ->values()
                ->all();
        });

        return array_slice($cached, 0, max(1, $limit));
    }

    /**
     * Submit a testimonial from an authenticated participant/editor into pending moderation queue.
     */
    public function submitDraft(User $actor, string $authorName, string $programLabel, string $quote, int $rating): Page
    {
        $cleanAuthor = trim(strip_tags($authorName));
        $cleanProgram = trim(strip_tags($programLabel));
        $cleanQuote = trim(strip_tags($quote));

        if ($cleanAuthor === '' || $cleanProgram === '' || $cleanQuote === '') {
            throw new InvalidArgumentException('Nama, program, dan isi testimoni wajib diisi.');
        }

        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException('Rating testimoni harus antara 1 sampai 5.');
        }

        $slug = self::SLUG_PREFIX.strtolower((string) Str::ulid());
        $payload = json_encode([
            'user_id' => $actor->id,
            'program_label' => $cleanProgram,
            'quote' => $cleanQuote,
            'rating' => $rating,
            'moderation_status' => 'pending',
            'verified' => false,
            'moderated_by' => null,
            'moderation_note' => null,
        ], JSON_THROW_ON_ERROR);

        return DB::transaction(function () use ($actor, $slug, $cleanAuthor, $payload): Page {
            $page = Page::query()->create([
                'slug' => $slug,
                'title' => $cleanAuthor,
                'body' => $payload,
                'status' => 'draft',
                'published_at' => null,
            ]);

            $this->audit->log(
                action: 'm02.testimonial.submitted',
                resourceType: 'page',
                resourceId: $page->id,
                actor: $actor,
                metadata: ['slug' => $page->slug],
            );

            return $page;
        });
    }

    public function moderate(User $moderator, Page $page, string $decision, ?string $note = null): Page
    {
        if (! str_starts_with($page->slug, self::SLUG_PREFIX)) {
            throw new InvalidArgumentException('Objek bukan entri testimoni.');
        }

        if (! in_array($decision, ['approve', 'reject'], true)) {
            throw new InvalidArgumentException('Keputusan moderasi harus approve atau reject.');
        }

        return DB::transaction(function () use ($moderator, $page, $decision, $note): Page {
            /** @var Page $locked */
            $locked = Page::query()->lockForUpdate()->findOrFail($page->id);
            $decoded = json_decode($locked->body, true);
            if (! is_array($decoded)) {
                $decoded = [];
            }

            $now = now('UTC');
            $cleanNote = $note !== null ? trim(strip_tags($note)) : null;
            if ($cleanNote === '') {
                $cleanNote = null;
            }

            $isApproved = $decision === 'approve';
            $decoded['moderation_status'] = $isApproved ? 'approved' : 'rejected';
            $decoded['verified'] = $isApproved;
            $decoded['moderated_by'] = $moderator->id;
            $decoded['moderation_note'] = $cleanNote;

            $locked->forceFill([
                'body' => json_encode($decoded, JSON_THROW_ON_ERROR),
                'status' => $isApproved ? 'published' : 'archived',
                'published_at' => $isApproved ? $now : null,
            ])->save();

            $this->invalidateCaches();

            $this->audit->log(
                action: $isApproved ? 'm02.testimonial.approved' : 'm02.testimonial.rejected',
                resourceType: 'page',
                resourceId: $locked->id,
                actor: $moderator,
                metadata: ['decision' => $decision],
            );

            return $locked->refresh();
        });
    }

    private function invalidateCaches(): void
    {
        Cache::forget(self::PUBLIC_CACHE_KEY);
        Cache::forget(HomepageAction::PUBLIC_CACHE_KEY);
    }
}
