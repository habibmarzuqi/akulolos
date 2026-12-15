<?php

namespace Tests\Feature\Cms;

use App\Domain\Cms\Actions\HomepageAction;
use App\Domain\Cms\Actions\TestimoniAction;
use App\Domain\Identity\Actions\RbacAction;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TestimoniTest extends TestCase
{
    use RefreshDatabase;

    public function test_participant_submission_is_pending_until_moderated_and_unauthorized_moderation_is_denied(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $participant = User::factory()->create();
        $moderator = User::factory()->create();
        $role = $rbac->createRole($moderator, 'testimonial_mod', 'global', ['m02.testimoni']);
        $rbac->assignGlobalRole($moderator, $moderator, $role);

        // Participant submits testimonial (HTML stripped, enters pending draft)
        $this->actingAs($participant)
            ->post(route('app.testimonials.store'), [
                'author_name' => 'Budi Santoso',
                'program_label' => 'CPNS 2026',
                'quote' => 'Tryout sangat membantu <script>xss()</script>!',
                'rating' => 5,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $testimonial = Page::query()
            ->where('slug', 'like', TestimoniAction::SLUG_PREFIX.'%')
            ->firstOrFail();

        $this->assertSame('draft', $testimonial->status);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $participant->id,
            'action' => 'm02.testimonial.submitted',
        ]);

        // Pending testimonial hidden from public homepage
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('testimonials', 0));

        // Participant cannot moderate or access admin testimonial endpoint
        $this->actingAs($participant)
            ->post(route('admin.cms.testimonials.moderate', ['page' => $testimonial->id]), [
                'decision' => 'approve',
            ])
            ->assertForbidden();

        // Moderator approves and verifies testimonial
        $this->actingAs($moderator)
            ->post(route('admin.cms.testimonials.moderate', ['page' => $testimonial->id]), [
                'decision' => 'approve',
                'note' => 'Lolos verifikasi peserta',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // Public homepage shows approved testimonial without exposing user_id or internal note
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('testimonials', 1)
                ->where('testimonials.0.author_name', 'Budi Santoso')
                ->where('testimonials.0.program_label', 'CPNS 2026')
                ->where('testimonials.0.rating', 5)
                ->missing('testimonials.0.user_id')
                ->missing('testimonials.0.moderation_note')
            );

        // Reject removes it from public homepage
        $this->actingAs($moderator)
            ->post(route('admin.cms.testimonials.moderate', ['page' => $testimonial->id]), [
                'decision' => 'reject',
            ])
            ->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('testimonials', 0));

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $moderator->id,
            'action' => 'm02.testimonial.rejected',
        ]);
    }

    public function test_invalid_rating_and_non_testimonial_page_moderation_are_rejected(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $moderator = User::factory()->create();
        $role = $rbac->createRole($moderator, 'testimonial_mod', 'global', ['m02.testimoni']);
        $rbac->assignGlobalRole($moderator, $moderator, $role);

        $this->actingAs($moderator)
            ->post(route('admin.cms.testimonials.store'), [
                'author_name' => 'Test',
                'program_label' => 'SNBT',
                'quote' => 'Bagus',
                'rating' => 6,
            ])
            ->assertSessionHasErrors('rating');

        $homePage = Page::query()->create([
            'slug' => HomepageAction::HOME_SLUG,
            'title' => 'Home',
            'body' => '<p>Home</p>',
            'status' => 'draft',
        ]);

        $this->actingAs($moderator)
            ->post(route('admin.cms.testimonials.moderate', ['page' => $homePage->id]), [
                'decision' => 'approve',
            ])
            ->assertSessionHasErrors('cms');
    }
}
