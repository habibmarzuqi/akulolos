<?php

namespace Tests\Feature\Cms;

use App\Domain\Identity\Actions\RbacAction;
use App\Models\Banner;
use App\Models\MediaFile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MediaLibraryTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthorized_user_cannot_upload_view_or_delete_media(): void
    {
        $ordinaryUser = User::factory()->create();
        $media = MediaFile::query()->create([
            'owner_id' => $ordinaryUser->id,
            'disk' => 'local',
            'path' => 'cms/media/2026/12/secret.png',
            'mime' => 'image/png',
            'size_bytes' => 100,
            'sha256' => str_repeat('a', 64),
            'visibility' => 'private',
        ]);

        Storage::fake('local');

        $this->actingAs($ordinaryUser)
            ->post(route('admin.cms.media.store'), [
                'file' => UploadedFile::fake()->image('hack.png'),
                'visibility' => 'private',
            ])
            ->assertForbidden();

        $this->actingAs($ordinaryUser)
            ->get(route('admin.cms.media.show', ['media' => $media->id]))
            ->assertForbidden();

        $this->actingAs($ordinaryUser)
            ->delete(route('admin.cms.media.destroy', ['media' => $media->id]))
            ->assertForbidden();
    }

    public function test_media_manager_can_upload_private_and_public_assets_reject_unsafe_types_and_enforce_banner_reference(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $rbac = app(RbacAction::class);
        $rbac->ensureBaselineCatalog();

        $editor = User::factory()->create();
        $role = $rbac->createRole($editor, 'media_manager', 'global', ['m02.media-library']);
        $rbac->assignGlobalRole($editor, $editor, $role);

        // Reject unsafe SVG/HTML upload
        $this->actingAs($editor)
            ->post(route('admin.cms.media.store'), [
                'file' => UploadedFile::fake()->create('xss.svg', 10, 'image/svg+xml'),
                'visibility' => 'public',
            ])
            ->assertSessionHasErrors('file');

        // Upload private PNG -> stored on local disk with SHA-256
        $privateFile = UploadedFile::fake()->image('materi-rahasia.png', 200, 200);
        $this->actingAs($editor)
            ->post(route('admin.cms.media.store'), [
                'file' => $privateFile,
                'visibility' => 'private',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $privateMedia = MediaFile::query()->where('visibility', 'private')->firstOrFail();
        $this->assertSame('local', $privateMedia->disk);
        $this->assertSame(64, strlen($privateMedia->sha256));
        Storage::disk('local')->assertExists($privateMedia->path);

        // Download private asset with strict non-public cache headers
        $download = $this->actingAs($editor)
            ->get(route('admin.cms.media.show', ['media' => $privateMedia->id]));
        $download
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringContainsString('no-store', (string) $download->headers->get('Cache-Control'));

        // Upload public PNG -> stored on public disk
        $this->actingAs($editor)
            ->post(route('admin.cms.media.store'), [
                'file' => UploadedFile::fake()->image('banner.png', 400, 200),
                'visibility' => 'public',
            ])
            ->assertSessionHasNoErrors();

        $publicMedia = MediaFile::query()->where('visibility', 'public')->firstOrFail();
        $this->assertSame('public', $publicMedia->disk);
        Storage::disk('public')->assertExists($publicMedia->path);

        // Attach banner -> deletion of referenced media must be rejected
        Banner::query()->create([
            'media_id' => $publicMedia->id,
            'title' => 'Banner Terpasang',
            'target_url' => '/programs',
            'start_at' => now('UTC')->subHour(),
            'end_at' => now('UTC')->addHour(),
            'status' => 'active',
        ]);

        $this->actingAs($editor)
            ->delete(route('admin.cms.media.destroy', ['media' => $publicMedia->id]))
            ->assertSessionHasErrors('cms');
        $this->assertDatabaseHas('media_files', ['id' => $publicMedia->id]);
        Storage::disk('public')->assertExists($publicMedia->path);

        // Unreferenced private media can be deleted cleanly
        $this->actingAs($editor)
            ->delete(route('admin.cms.media.destroy', ['media' => $privateMedia->id]))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('media_files', ['id' => $privateMedia->id]);
        Storage::disk('local')->assertMissing($privateMedia->path);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $editor->id,
            'action' => 'm02.media.deleted',
        ]);
    }
}
