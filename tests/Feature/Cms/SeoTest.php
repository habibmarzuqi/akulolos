<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Actions\LandingPageAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Article;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_pg021_and_seo_endpoints_default_deny_unauthorized_users(): void
    {
        $ordinaryUser = User::factory()->create();

        $this->actingAs($ordinaryUser)
            ->get(route('admin.cms.index'))
            ->assertForbidden();

        $this->actingAs($ordinaryUser)
            ->put(route('admin.cms.seo.draft'), [
                'entries' => [
                    'home' => [
                        'meta_title' => 'Unauthorized',
                        'meta_description' => 'Nope',
                        'canonical_url' => '/',
                        'robots' => 'index,follow',
                    ],
                ],
            ])
            ->assertForbidden();

        $this->actingAs($ordinaryUser)
            ->post(route('admin.cms.seo.publish'))
            ->assertForbidden();
    }

    public function test_sitemap_xml_contains_only_published_public_urls(): void
    {
        $author = User::factory()->create();

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'cpns',
            'title' => 'CPNS Terbit',
            'body' => '<p>Konten</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subHour(),
        ]);

        Page::query()->create([
            'slug' => LandingPageAction::SLUG_PREFIX.'draft-program',
            'title' => 'Program Draft',
            'body' => '<p>Draft</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-publik',
            'title' => 'Artikel Publik',
            'body' => '<p>Konten</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subMinutes(30),
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-terjadwal-nanti',
            'title' => 'Artikel Masa Depan',
            'body' => '<p>Belum tayang</p>',
            'status' => 'published',
            'published_at' => now('UTC')->addDay(),
        ]);

        $response = $this->get(route('sitemap.xml'));

        $response
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

        $xml = $response->getContent();
        $this->assertIsString($xml);
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xml);
        $this->assertStringContainsString('/programs/cpns</loc>', $xml);
        $this->assertStringContainsString('/articles/artikel-publik</loc>', $xml);
        $this->assertStringNotContainsString('draft-program', $xml);
        $this->assertStringNotContainsString('artikel-terjadwal-nanti', $xml);
        $this->assertStringNotContainsString('/admin/', $xml);
    }

    public function test_seo_editor_can_save_validated_draft_publish_and_apply_canonical_and_noindex(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'seo_editor', 'global', ['m02.seo']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        $this->actingAs($editor)
            ->get(route('admin.cms.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/website-and-cms')
                ->where('abilities.canManageSeo', true)
            );

        // Reject unsafe canonical URL
        $this->actingAs($editor)
            ->put(route('admin.cms.seo.draft'), [
                'entries' => [
                    'home' => [
                        'meta_title' => 'Beranda',
                        'meta_description' => 'Deskripsi',
                        'canonical_url' => 'javascript:alert(1)',
                        'robots' => 'index,follow',
                    ],
                ],
            ])
            ->assertSessionHasErrors('cms');

        // Save valid draft
        $this->actingAs($editor)
            ->put(route('admin.cms.seo.draft'), [
                'entries' => [
                    'home' => [
                        'meta_title' => 'AKULOLOS — Tryout & Seleksi Nasional',
                        'meta_description' => 'Platform tryout CPNS, PPPK, dan SNBT.',
                        'canonical_url' => 'https://akulolos.id/',
                        'robots' => 'index,follow',
                    ],
                    'faq' => [
                        'meta_title' => 'FAQ AKULOLOS',
                        'meta_description' => 'Bantuan peserta.',
                        'canonical_url' => '/faq',
                        'robots' => 'noindex,follow',
                    ],
                ],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // Draft does not affect public homepage yet
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where('seo.meta_title', 'Beranda AKULOLOS'));

        // Publish SEO
        $this->actingAs($editor)
            ->post(route('admin.cms.seo.publish'))
            ->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('seo.meta_title', 'AKULOLOS — Tryout & Seleksi Nasional')
                ->where('seo.canonical_url', 'https://akulolos.id/')
                ->where('seo.robots', 'index,follow')
            );

        $sitemapXml = $this->get(route('sitemap.xml'))->assertOk()->getContent();
        $this->assertIsString($sitemapXml);
        $this->assertStringContainsString('<loc>https://akulolos.id/</loc>', $sitemapXml);
        $this->assertStringNotContainsString('/faq</loc>', $sitemapXml);

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.seo.published',
        ]);
    }
}
