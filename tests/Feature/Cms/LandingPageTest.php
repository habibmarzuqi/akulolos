<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Actions\LandingPageAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Banner;
use App\Models\MediaFile;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_missing_draft_and_future_landing_pages_return_404(): void
    {
        $this->get(route('programs.show', ['slug' => 'cpns']))->assertNotFound();

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'cpns',
            'title' => 'Draft CPNS',
            'body' => '<p>Draft only</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get(route('programs.show', ['slug' => 'cpns']))->assertNotFound();

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'snbt',
            'title' => 'Future SNBT',
            'body' => '<p>Scheduled</p>',
            'status' => 'published',
            'published_at' => now('UTC')->addDay(),
        ]);

        $this->get(route('programs.show', ['slug' => 'snbt']))->assertNotFound();
    }

    public function test_editor_can_save_sanitized_draft_and_publish_program_landing_page(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $unauthorized = User::factory()->create();
        $editor = User::factory()->create();
        $editorRole = $rbac->createRole($editor, 'landing_editor', 'global', ['m02.landing-page']);
        $rbac->assignGlobalRole($editor, $editor, $editorRole);

        $publicMedia = MediaFile::query()->create([
            'owner_id' => $editor->id,
            'disk' => 'public',
            'path' => 'banners/cpns.png',
            'mime' => 'image/png',
            'size_bytes' => 512,
            'sha256' => str_repeat('c', 64),
            'visibility' => 'public',
        ]);
        $privateMedia = MediaFile::query()->create([
            'owner_id' => $editor->id,
            'disk' => 'local',
            'path' => 'private/cpns-hidden.png',
            'mime' => 'image/png',
            'size_bytes' => 512,
            'sha256' => str_repeat('d', 64),
            'visibility' => 'private',
        ]);

        Banner::query()->create([
            'media_id' => $publicMedia->id,
            'title' => 'Promo CPNS',
            'target_url' => '/register',
            'start_at' => now('UTC')->subHour(),
            'end_at' => now('UTC')->addHour(),
            'status' => 'active',
        ]);
        Banner::query()->create([
            'media_id' => $privateMedia->id,
            'title' => 'Banner Rahasia',
            'target_url' => '/secret',
            'start_at' => now('UTC')->subHour(),
            'end_at' => now('UTC')->addHour(),
            'status' => 'active',
        ]);

        $this->actingAs($unauthorized)
            ->put(route('admin.cms.landing_pages.draft', ['slug' => 'cpns']), [
                'title' => 'Unauthorized',
                'body' => '<p>Nope</p>',
            ])
            ->assertForbidden();

        $this->actingAs($unauthorized)
            ->post(route('admin.cms.landing_pages.publish', ['slug' => 'cpns']))
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.cms.landing_pages.draft', ['slug' => 'cpns']), [
                'title' => 'Program Persiapan CPNS 2026',
                'body' => '<h2 onmouseover="alert(1)">Kurikulum</h2><p>Fokus <strong>SKD</strong>.</p><script>alert(1)</script>',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // Draft still 404 publicly
        $this->get(route('programs.show', ['slug' => 'cpns']))->assertNotFound();

        $this->actingAs($editor)
            ->post(route('admin.cms.landing_pages.publish', ['slug' => 'cpns']))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->get(route('programs.show', ['slug' => 'cpns']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/program-landing')
                ->where('program_slug', 'cpns')
                ->where('title', 'Program Persiapan CPNS 2026')
                ->where('body_html', '<h2>Kurikulum</h2><p>Fokus <strong>SKD</strong>.</p>')
                ->has('banners', 1)
                ->where('banners.0.title', 'Promo CPNS')
            );

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.landing_page.published',
        ]);
    }
}
