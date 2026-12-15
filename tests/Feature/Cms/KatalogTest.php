<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Actions\KatalogAction;
use App\Domain\Cms\Actions\LandingPageAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class KatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_lists_only_published_programs_and_supports_filters(): void
    {
        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'cpns',
            'title' => 'Persiapan CPNS SKD',
            'body' => '<p>Latihan TWK, TIU, dan TKP intensif.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subHour(),
        ]);

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'snbt',
            'title' => 'Bootcamp UTBK SNBT',
            'body' => '<p>Simulasi TPS dan literasi kuantitatif.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subMinutes(30),
        ]);

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'pppk-draft',
            'title' => 'Draft PPPK',
            'body' => '<p>Jangan tampilkan draft.</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'kedinasan-future',
            'title' => 'Kedinasan Terjadwal',
            'body' => '<p>Belum terbit.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->addDay(),
        ]);

        // Unfiltered shows only the 2 published programs
        $this->get(route('programs.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/programs')
                ->has('items', 2)
                ->has('available_programs', 2)
            );

        // Search filter
        $this->get(route('programs.index', ['q' => 'SNBT']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('items', 1)
                ->where('items.0.slug', 'snbt')
            );

        // Program slug filter
        $this->get(route('programs.index', ['program' => 'cpns']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('items', 1)
                ->where('items.0.slug', 'cpns')
            );
    }

    public function test_editor_can_save_sanitized_catalog_intro_and_publish_while_unauthorized_is_denied(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $unauthorized = User::factory()->create();
        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'catalog_editor', 'global', ['m02.katalog']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        $this->actingAs($unauthorized)
            ->put(route('admin.cms.catalog.draft'), [
                'title' => 'Hack',
                'body' => '<p>Nope</p>',
            ])
            ->assertForbidden();

        $this->actingAs($unauthorized)
            ->post(route('admin.cms.catalog.publish'))
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.cms.catalog.draft'), [
                'title' => 'Katalog Resmi AKULOLOS',
                'body' => '<p onclick="evil()">Program terkurasi.</p><script>alert(1)</script>',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // Draft not exposed publicly
        $this->get(route('programs.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('intro', null));

        $this->actingAs($editor)
            ->post(route('admin.cms.catalog.publish'))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->get(route('programs.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('intro.title', 'Katalog Resmi AKULOLOS')
                ->where('intro.body_html', '<p>Program terkurasi.</p>')
            );

        $savedIntro = Page::query()->where('slug', KatalogAction::CATALOG_SLUG)->firstOrFail();
        $this->assertSame('published', $savedIntro->status);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.catalog.published',
        ]);
    }
}
