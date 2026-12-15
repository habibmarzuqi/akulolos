<?php

namespace Tests\Feature\Identity;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProfileSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_user_cannot_view_or_update_app_profile(): void
    {
        $unverified = User::factory()->unverified()->create();

        $this->actingAs($unverified)
            ->get(route('app.settings'))
            ->assertRedirect(route('verification.notice', absolute: false));

        $this->actingAs($unverified)
            ->patch(route('app.settings.profile.update'), [
                'name' => 'Baru',
                'timezone' => 'Asia/Jakarta',
            ])
            ->assertRedirect(route('verification.notice', absolute: false));
    }

    public function test_verified_user_can_view_and_update_profile_and_preferences(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Awal',
            'phone' => null,
        ]);

        $this->actingAs($user)
            ->get(route('app.settings'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('app/settings')
                ->where('profile.name', 'Nama Awal')
                ->where('profile.email', $user->email)
                ->where('profile.timezone', 'Asia/Jakarta')
                ->has('timezones')
            );

        $this->actingAs($user)
            ->patch(route('app.settings.profile.update'), [
                'name' => 'Nama Terbarui',
                'phone' => '081234567890',
                'education' => 'S1 Teknik Informatika',
                'region' => 'DKI Jakarta',
                'timezone' => 'Asia/Makassar',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $user->refresh();
        $profile = UserProfile::query()->where('user_id', $user->id)->firstOrFail();

        $this->assertSame('Nama Terbarui', $user->name);
        $this->assertSame('081234567890', $user->phone);
        $this->assertSame('S1 Teknik Informatika', $profile->education);
        $this->assertSame('DKI Jakarta', $profile->region);
        $this->assertSame('Asia/Makassar', $profile->timezone);

        $audit = AuditLog::query()
            ->where('actor_id', $user->id)
            ->where('action', 'm01.profile.updated')
            ->latest('id')
            ->firstOrFail();

        $this->assertContains('name', $audit->metadata['changed_fields']);
        $this->assertContains('phone', $audit->metadata['changed_fields']);
        $this->assertContains('timezone', $audit->metadata['changed_fields']);
        $this->assertArrayNotHasKey('phone', $audit->metadata);

        // Clearing optional fields normalizes empty strings to null
        $this->actingAs($user)
            ->patch(route('app.settings.profile.update'), [
                'name' => 'Nama Terbarui',
                'phone' => '',
                'education' => '',
                'region' => '',
                'timezone' => 'Asia/Jakarta',
            ])
            ->assertSessionHasNoErrors();

        $user->refresh();
        $profile->refresh();

        $this->assertNull($user->phone);
        $this->assertNull($profile->education);
        $this->assertNull($profile->region);
        $this->assertSame('Asia/Jakarta', $profile->timezone);
    }

    public function test_profile_update_validates_phone_timezone_and_ignores_spoofed_user_id_or_status(): void
    {
        $otherUser = User::factory()->create([
            'name' => 'Pemilik Lain',
            'phone' => '081999888777',
        ]);
        $user = User::factory()->create([
            'status' => 'active',
        ]);

        // Duplicate phone rejected
        $this->actingAs($user)
            ->patch(route('app.settings.profile.update'), [
                'name' => 'User A',
                'phone' => '081999888777',
                'timezone' => 'Asia/Jakarta',
            ])
            ->assertSessionHasErrors('phone');

        // Invalid phone format & invalid timezone rejected
        $this->actingAs($user)
            ->patch(route('app.settings.profile.update'), [
                'name' => 'User A',
                'phone' => 'invalid-phone!!',
                'timezone' => 'Mars/Olympus',
            ])
            ->assertSessionHasErrors(['phone', 'timezone']);

        // Spoofed user_id, status, and email cannot modify other user or tamper protected fields
        $originalEmail = $user->email;
        $this->actingAs($user)
            ->patch(route('app.settings.profile.update'), [
                'user_id' => $otherUser->id,
                'status' => 'suspended',
                'email' => 'hacked@example.com',
                'name' => 'User Aman',
                'phone' => '081222333444',
                'timezone' => 'Asia/Jayapura',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('Pemilik Lain', $otherUser->fresh()->name);
        $this->assertSame('active', $user->fresh()->status);
        $this->assertSame($originalEmail, $user->fresh()->email);
        $this->assertSame('User Aman', $user->fresh()->name);
    }
}
