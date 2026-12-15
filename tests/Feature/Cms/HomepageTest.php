<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Actions\HomepageAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Article;
use App\Models\Banner;
use App\Models\MediaFile;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_homepage_renders_catalog_and_excludes_drafts_future_content_and_private_banners(): void
    {
        $author = User::factory()->create();

        Page::query()->create([
            'slug' => HomepageAction::HOME_SLUG,
            'title' => 'Judul Draft Rahasia',
            'body' => '<p>Konten draft</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-draft',
            'title' => 'Artikel Draft',
            'body' => '<p>Tidak boleh tampil</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-masa-depan',
            'title' => 'Artikel Terjadwal',
            'body' => '<p>Belum waktunya</p>',
            'status' => 'published',
            'published_at' => now('UTC')->addDay(),
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-terbit',
            'title' => 'Tips Lulus SKD 2026',
            'body' => '<p>Strategi belajar terukur untuk CPNS.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subHour(),
        ]);

        $publicMedia = MediaFile::query()->create([
            'owner_id' => $author->id,
            'disk' => 'public',
            'path' => 'banners/promo.png',
            'mime' => 'image/png',
            'size_bytes' => 1024,
            'sha256' => str_repeat('a', 64),
            'visibility' => 'public',
        ]);

        $privateMedia = MediaFile::query()->create([
            'owner_id' => $author->id,
            'disk' => 'local',
            'path' => 'private/secret.png',
            'mime' => 'image/png',
            'size_bytes' => 1024,
            'sha256' => str_repeat('b', 64),
            'visibility' => 'private',
        ]);

        Banner::query()->create([
            'media_id' => $publicMedia->id,
            'title' => 'Banner Aktif Publik',
            'target_url' => '/register',
            'start_at' => now('UTC')->subHour(),
            'end_at' => now('UTC')->addHour(),
            'status' => 'active',
        ]);

        Banner::query()->create([
            'media_id' => $privateMedia->id,
            'title' => 'Banner Media Privat',
            'target_url' => '/secret',
            'start_at' => now('UTC')->subHour(),
            'end_at' => now('UTC')->addHour(),
            'status' => 'active',
        ]);

        Banner::query()->create([
            'media_id' => $publicMedia->id,
            'title' => 'Banner Kedaluwarsa',
            'target_url' => '/old',
            'start_at' => now('UTC')->subDays(2),
            'end_at' => now('UTC')->subDay(),
            'status' => 'active',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('welcome')
                ->where('page', null)
                ->has('catalog', 3)
                ->has('articles', 1)
                ->where('articles.0.slug', 'artikel-terbit')
                ->has('banners', 1)
                ->where('banners.0.title', 'Banner Aktif Publik')
            );
    }

    public function test_cms_editor_can_save_sanitized_draft_and_publish_homepage_while_unauthorized_user_is_denied(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $unauthorized = User::factory()->create();
        $editor = User::factory()->create();
        $editorRole = $rbac->createRole($editor, 'cms_editor', 'global', ['m02.homepage']);
        $rbac->assignGlobalRole($editor, $editor, $editorRole);

        // Unauthorized rejected
        $this->actingAs($unauthorized)
            ->put(route('admin.cms.homepage.draft'), [
                'title' => 'Hack',
                'body' => '<p>Nope</p>',
            ])
            ->assertForbidden();

        $this->actingAs($unauthorized)
            ->post(route('admin.cms.homepage.publish'))
            ->assertForbidden();

        // Warm public cache first
        $this->get(route('home'))->assertOk();
        $this->assertTrue(Cache::has(HomepageAction::PUBLIC_CACHE_KEY));

        // Save sanitized draft
        $this->actingAs($editor)
            ->put(route('admin.cms.homepage.draft'), [
                'title' => 'Selamat Datang di AKULOLOS',
                'body' => '<p onclick="alert(1)">Belajar <strong>terarah</strong></p><script>alert("xss")</script><a href="javascript:alert(1)">Klik</a> <a href="https://akulolos.test">Resmi</a>',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $savedPage = Page::query()->where('slug', HomepageAction::HOME_SLUG)->firstOrFail();
        $this->assertSame('draft', $savedPage->status);
        $this->assertStringNotContainsString('<script', $savedPage->body);
        $this->assertStringNotContainsString('onclick', $savedPage->body);
        $this->assertStringNotContainsString('javascript:', $savedPage->body);
        $this->assertStringContainsString('<strong>terarah</strong>', $savedPage->body);

        // Draft still hidden from public
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('page', null));

        // Publish homepage
        $this->actingAs($editor)
            ->post(route('admin.cms.homepage.publish'))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('welcome')
                ->where('page.title', 'Selamat Datang di AKULOLOS')
                ->where('page.body_html', '<p>Belajar <strong>terarah</strong></p><a>Klik</a> <a href="https://akulolos.test" rel="noopener noreferrer">Resmi</a>')
            );

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.homepage.published',
        ]);
    }
}
