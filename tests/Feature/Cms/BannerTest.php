<?php

namespace Tests\Feature\Cms;

use App\Domain\Identity\Actions\RbacAction;
use App\Models\Banner;
use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BannerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthorized_user_cannot_manage_banners(): void
    {
        $ordinaryUser = User::factory()->create();
        $media = MediaFile::query()->create([
            'owner_id' => $ordinaryUser->id,
            'disk' => 'public',
            'path' => 'banners/test.png',
            'mime' => 'image/png',
            'size_bytes' => 512,
            'sha256' => str_repeat('a', 64),
            'visibility' => 'public',
        ]);

        $this->actingAs($ordinaryUser)
            ->post(route('admin.cms.banners.store'), [
                'media_id' => $media->id,
                'title' => 'Banner Ilegal',
                'target_url' => '/programs',
                'start_at' => now('UTC')->toISOString(),
                'end_at' => now('UTC')->addDay()->toISOString(),
                'status' => 'active',
            ])
            ->assertForbidden();
    }

    public function test_banner_rejects_private_media_invalid_schedule_and_unsafe_url(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'banner_editor', 'global', ['m02.banner']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        $privateMedia = MediaFile::query()->create([
            'owner_id' => $editor->id,
            'disk' => 'local',
            'path' => 'private/internal.png',
            'mime' => 'image/png',
            'size_bytes' => 512,
            'sha256' => str_repeat('b', 64),
            'visibility' => 'private',
        ]);

        $publicMedia = MediaFile::query()->create([
            'owner_id' => $editor->id,
            'disk' => 'public',
            'path' => 'banners/public.png',
            'mime' => 'image/png',
            'size_bytes' => 512,
            'sha256' => str_repeat('c', 64),
            'visibility' => 'public',
        ]);

        // Reject private media
        $this->actingAs($editor)
            ->post(route('admin.cms.banners.store'), [
                'media_id' => $privateMedia->id,
                'title' => 'Banner Media Privat',
                'target_url' => '/programs',
                'start_at' => now('UTC')->toISOString(),
                'end_at' => now('UTC')->addDay()->toISOString(),
                'status' => 'active',
            ])
            ->assertSessionHasErrors('cms');

        // Reject end_at <= start_at
        $this->actingAs($editor)
            ->post(route('admin.cms.banners.store'), [
                'media_id' => $publicMedia->id,
                'title' => 'Jadwal Terbalik',
                'target_url' => '/programs',
                'start_at' => now('UTC')->addDay()->toISOString(),
                'end_at' => now('UTC')->toISOString(),
                'status' => 'active',
            ])
            ->assertSessionHasErrors('end_at');

        // Reject unsafe target URL
        $this->actingAs($editor)
            ->post(route('admin.cms.banners.store'), [
                'media_id' => $publicMedia->id,
                'title' => 'URL Bahaya',
                'target_url' => 'javascript:alert(1)',
                'start_at' => now('UTC')->toISOString(),
                'end_at' => now('UTC')->addDay()->toISOString(),
                'status' => 'active',
            ])
            ->assertSessionHasErrors('cms');
    }

    public function test_scheduled_banner_window_and_archive_update_public_homepage(): void
    {
        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'banner_editor', 'global', ['m02.banner']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        $publicMedia = MediaFile::query()->create([
            'owner_id' => $editor->id,
            'disk' => 'public',
            'path' => 'banners/promo-snbt.png',
            'mime' => 'image/png',
            'size_bytes' => 512,
            'sha256' => str_repeat('d', 64),
            'visibility' => 'public',
        ]);

        // Schedule banner to start 5 seconds in the future and end 15 seconds in the future
        $startAt = now('UTC')->addSeconds(5);
        $endAt = now('UTC')->addSeconds(15);

        $this->actingAs($editor)
            ->post(route('admin.cms.banners.store'), [
                'media_id' => $publicMedia->id,
                'title' => 'Promo SNBT Terjadwal',
                'target_url' => '/programs/snbt',
                'start_at' => $startAt->toISOString(),
                'end_at' => $endAt->toISOString(),
                'status' => 'active',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        // Before start_at -> hidden
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('banners', 0));

        // Inside window -> visible
        $this->travel(6)->seconds();
        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('banners', 1)
                ->where('banners.0.title', 'Promo SNBT Terjadwal')
            );

        // Archive banner -> hidden immediately
        $banner = Banner::query()->firstOrFail();
        $this->actingAs($editor)
            ->put(route('admin.cms.banners.update', ['banner' => $banner->id]), [
                'media_id' => $publicMedia->id,
                'title' => 'Promo SNBT Terjadwal',
                'target_url' => '/programs/snbt',
                'start_at' => $startAt->toISOString(),
                'end_at' => $endAt->toISOString(),
                'status' => 'archived',
            ])
            ->assertSessionHasNoErrors();

        $this->get(route('home'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('banners', 0));

        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.banner.updated',
        ]);
    }
}
