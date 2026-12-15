<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Actions\FaqAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_faq_excludes_drafts_and_future_categories_and_supports_filters(): void
    {
        Page::query()->create([
            'slug' => FaqAction::SLUG_PREFIX.'akun',
            'title' => 'Akun & Keamanan',
            'body' => json_encode([
                'items' => [
                    ['question' => 'Bagaimana mengaktifkan MFA?', 'answer_html' => '<p>Buka menu Pengaturan Keamanan.</p>'],
                    ['question' => 'Bagaimana reset sandi?', 'answer_html' => '<p>Gunakan fitur lupa kata sandi.</p>'],
                ],
            ], JSON_THROW_ON_ERROR),
            'status' => 'published',
            'published_at' => now('UTC')->subHour(),
        ]);

        Page::query()->create([
            'slug' => FaqAction::SLUG_PREFIX.'tryout',
            'title' => 'Pelaksanaan Tryout',
            'body' => json_encode([
                'items' => [
                    ['question' => 'Apakah jawaban tersimpan otomatis?', 'answer_html' => '<p>Ya, autosave berjalan berkala.</p>'],
                ],
            ], JSON_THROW_ON_ERROR),
            'status' => 'published',
            'published_at' => now('UTC')->subMinutes(30),
        ]);

        Page::query()->create([
            'slug' => FaqAction::SLUG_PREFIX.'draft-cat',
            'title' => 'Draft Kategori',
            'body' => json_encode([
                'items' => [['question' => 'Rahasia', 'answer_html' => '<p>Hidden</p>']],
            ], JSON_THROW_ON_ERROR),
            'status' => 'draft',
            'published_at' => null,
        ]);

        Page::query()->create([
            'slug' => FaqAction::SLUG_PREFIX.'future-cat',
            'title' => 'Kategori Masa Depan',
            'body' => json_encode([
                'items' => [['question' => 'Belum Terbit', 'answer_html' => '<p>Future</p>']],
            ], JSON_THROW_ON_ERROR),
            'status' => 'published',
            'published_at' => now('UTC')->addDay(),
        ]);

        $this->get(route('faq.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('public/faq')
                ->has('categories', 2)
                ->has('available_categories', 2)
            );

        $this->get(route('faq.index', ['category' => 'tryout']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('categories', 1)
                ->where('categories.0.slug', 'tryout')
            );

        $this->get(route('faq.index', ['q' => 'MFA']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('categories', 1)
                ->has('categories.0.items', 1)
                ->where('categories.0.items.0.question', 'Bagaimana mengaktifkan MFA?')
            );
    }

    public function test_editor_can_save_sanitized_faq_draft_and_publish_while_unauthorized_is_denied(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $unauthorized = User::factory()->create();
        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'faq_editor', 'global', ['m02.faq']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        $this->actingAs($unauthorized)
            ->put(route('admin.cms.faqs.draft', ['category' => 'pembayaran']), [
                'title' => 'Pembayaran',
                'items' => [['question' => 'Cara bayar?', 'answer' => '<p>VA</p>']],
            ])
            ->assertForbidden();

        $this->actingAs($unauthorized)
            ->post(route('admin.cms.faqs.publish', ['category' => 'pembayaran']))
            ->assertForbidden();

        $this->actingAs($editor)
            ->put(route('admin.cms.faqs.draft', ['category' => 'pembayaran']), [
                'title' => 'Pembayaran & Refund',
                'items' => [
                    [
                        'question' => 'Metode apa saja yang didukung?',
                        'answer' => '<p onclick="evil()">Transfer <strong>VA</strong> dan QRIS.</p><script>xss()</script>',
                    ],
                ],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // Draft not shown publicly
        $this->get(route('faq.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('categories', 0));

        $this->actingAs($editor)
            ->post(route('admin.cms.faqs.publish', ['category' => 'pembayaran']))
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->get(route('faq.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('categories', 1)
                ->where('categories.0.title', 'Pembayaran & Refund')
                ->where('categories.0.items.0.answer_html', '<p>Transfer <strong>VA</strong> dan QRIS.</p>')
            );

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.faq.published',
        ]);
    }
}
