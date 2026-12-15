<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Actions\FaqAction;
use App\Domain\Cms\Actions\LandingPageAction;
use App\Domain\Cms\Actions\SeoAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Article;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PencarianTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_search_indexes_only_published_content_and_honors_filters(): void
    {
        $author = User::factory()->create();

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'cpns',
            'title' => 'Program CPNS SKD 2026',
            'body' => '<p>Persiapan TWK TIU TKP.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subHour(),
        ]);

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'draft-rahasia',
            'title' => 'Draft Rahasia',
            'body' => '<p>Jangan terindeks.</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        Page::query()->create([
            'slug' => SeoAction::SEO_SLUG,
            'title' => 'Konfigurasi SEO',
            'body' => json_encode(['entries' => []], JSON_THROW_ON_ERROR),
            'status' => 'published',
            'published_at' => now('UTC')->subHour(),
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'tips-tiu',
            'title' => 'Tips Cepat TIU Numerik',
            'body' => '<p>Trik berhitung cepat.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subMinutes(30),
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-terjadwal',
            'title' => 'Artikel Masa Depan',
            'body' => '<p>Akan terbit nanti.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->addSeconds(5),
        ]);

        Page::query()->create([
            'slug' => FaqAction::SLUG_PREFIX.'akun',
            'title' => 'FAQ Akun & MFA',
            'body' => json_encode([
                'items' => [['question' => 'Cara aktifkan MFA?', 'answer_html' => '<p>Buka PG-018.</p>']],
            ], JSON_THROW_ON_ERROR),
            'status' => 'published',
            'published_at' => now('UTC')->subMinutes(10),
        ]);

        // Only 3 published items are indexed before scheduled article becomes due
        $this->get(route('search.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/search')
                ->where('total_indexed', 3)
                ->has('results', 3)
            );

        // Search query + type filter
        $this->get(route('search.index', ['q' => 'TIU', 'type' => 'article']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('results', 1)
                ->where('results.0.slug', 'tips-tiu')
                ->where('results.0.type', 'article')
            );

        $this->get(route('search.index', ['q' => 'Draft Rahasia']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('results', 0));

        // Scheduled article enters search index automatically after publish time
        $this->travel(6)->seconds();
        $this->get(route('search.index', ['q' => 'Masa Depan']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('total_indexed', 4)
                ->has('results', 1)
                ->where('results.0.slug', 'artikel-terjadwal')
            );
    }

    public function test_only_authorized_editor_can_trigger_search_reindex(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $unauthorized = User::factory()->create();
        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'search_editor', 'global', ['m02.pencarian']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        $this->actingAs($unauthorized)
            ->post(route('admin.cms.search.reindex'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->post(route('admin.cms.search.reindex'))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.search.reindexed',
        ]);
    }
}
