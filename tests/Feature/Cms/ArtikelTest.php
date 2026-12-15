<?php

namespace Tests\Feature\Cms;

use App\Domain\Identity\Actions\RbacAction;
use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ArtikelTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_articles_exclude_drafts_and_honor_scheduled_publish_window(): void
    {
        $author = User::factory()->create();

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'draft-tersembunyi',
            'title' => 'Artikel Draft',
            'body' => '<p>Draft</p>',
            'status' => 'draft',
            'published_at' => null,
        ]);

        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-terbit-awal',
            'title' => 'Panduan TWK',
            'body' => '<p>Materi pilar kebangsaan.</p>',
            'status' => 'published',
            'published_at' => now('UTC')->subHour(),
        ]);

        $scheduledTime = now('UTC')->addSeconds(5);
        Article::query()->create([
            'author_id' => $author->id,
            'slug' => 'artikel-terjadwal',
            'title' => 'Artikel Terjadwal Dekat',
            'body' => '<p>Tayang sesuai jadwal.</p>',
            'status' => 'published',
            'published_at' => $scheduledTime,
        ]);

        // Before scheduled time: only 1 published article visible; scheduled returns 404
        $this->get(route('articles.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/articles')
                ->has('articles', 1)
                ->where('articles.0.slug', 'artikel-terbit-awal')
            );

        $this->get(route('articles.show', ['slug' => 'draft-tersembunyi']))->assertNotFound();
        $this->get(route('articles.show', ['slug' => 'artikel-terjadwal']))->assertNotFound();

        // Advance time past scheduledTime -> cache TTL expires cleanly and scheduled article is visible
        $this->travel(6)->seconds();

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('articles', 2)
                ->where('articles.0.slug', 'artikel-terjadwal')
            );

        $this->get(route('articles.show', ['slug' => 'artikel-terjadwal']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/article-show')
                ->where('article.title', 'Artikel Terjadwal Dekat')
            );
    }

    public function test_editor_can_create_update_and_publish_articles_while_unauthorized_is_denied(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $unauthorized = User::factory()->create();
        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'article_editor', 'global', ['m02.artikel']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        $this->actingAs($unauthorized)
            ->post(route('admin.cms.articles.store'), [
                'slug' => 'ilegal',
                'title' => 'Ilegal',
                'body' => '<p>Test</p>',
            ])
            ->assertForbidden();

        // Editor creates draft (spoofed author_id ignored)
        $this->actingAs($editor)
            ->post(route('admin.cms.articles.store'), [
                'author_id' => $unauthorized->id,
                'slug' => 'strategi-tiu',
                'title' => 'Strategi TIU Cepat',
                'body' => '<p onclick="alert(1)">Gunakan <strong>latihan</strong> terukur.</p><script>xss()</script>',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $article = Article::query()->where('slug', 'strategi-tiu')->firstOrFail();
        $this->assertSame($editor->id, $article->author_id);
        $this->assertSame('draft', $article->status);
        $this->assertStringNotContainsString('<script', $article->body);
        $this->assertStringNotContainsString('onclick', $article->body);

        // Editor updates draft
        $this->actingAs($editor)
            ->put(route('admin.cms.articles.update', ['article' => $article->id]), [
                'title' => 'Strategi TIU Terbaru',
                'body' => '<p>Pembahasan <em>lengkap</em> numerik.</p>',
            ])
            ->assertSessionHasNoErrors();

        // Still hidden before publish
        $this->get(route('articles.show', ['slug' => 'strategi-tiu']))->assertNotFound();

        // Publish immediately
        $this->actingAs($editor)
            ->post(route('admin.cms.articles.publish', ['article' => $article->id]))
            ->assertSessionHasNoErrors();

        $this->get(route('articles.show', ['slug' => 'strategi-tiu']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('article.title', 'Strategi TIU Terbaru')
                ->where('article.body_html', '<p>Pembahasan <em>lengkap</em> numerik.</p>')
            );

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.article.published',
        ]);
    }
}
