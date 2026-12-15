<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register_via_web_and_must_verify_before_restricted_access(): void
    {
        Event::fake([Registered::class]);

        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'Test@Example.com',
            'phone' => '08123456789',
            'password' => 'password123!',
            'password_confirmation' => 'password123!',
            'consent_version' => '1.0',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('verification.notice', absolute: false));

        /** @var User $user */
        $user = User::query()->where('email', 'test@example.com')->firstOrFail();

        $this->assertSame('pending_verification', $user->status);
        $this->assertTrue(Hash::check('password123!', $user->password));
        $this->assertDatabaseHas('consents', [
            'user_id' => $user->id,
            'purpose' => 'terms_privacy',
            'version' => '1.0',
        ]);
        $this->assertDatabaseHas('user_profiles', [
            'user_id' => $user->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->id,
            'action' => 'm01.user.registered',
        ]);

        Event::assertDispatched(Registered::class);

        $this->actingAs($user)
            ->get(route('dashboard', absolute: false))
            ->assertRedirect(route('verification.notice', absolute: false));

        $this->actingAs($user)
            ->get(route('app.settings', absolute: false))
            ->assertRedirect(route('verification.notice', absolute: false));
    }

    public function test_api_register_creates_unverified_account_without_session_and_rejects_duplicates(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Peserta API',
            'email' => 'peserta@akulolos.test',
            'phone' => '081200001111',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'consent_version' => '1.0',
        ]);

        $response
            ->assertCreated()
            ->assertJson([
                'verification_required' => true,
            ])
            ->assertJsonStructure(['user_id', 'verification_required']);

        $this->assertGuest();

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Duplikat Email',
            'email' => 'peserta@akulolos.test',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'consent_version' => '1.0',
        ])->assertUnprocessable()->assertJsonValidationErrors(['email']);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Duplikat HP',
            'email' => 'baru@akulolos.test',
            'phone' => '081200001111',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'consent_version' => '1.0',
        ])->assertUnprocessable()->assertJsonValidationErrors(['phone']);

        $this->postJson('/api/v1/auth/register', [
            'name' => 'Tanpa Consent',
            'email' => 'noconsent@akulolos.test',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
            'consent_version' => '0.9',
        ])->assertUnprocessable()->assertJsonValidationErrors(['consent_version']);
    }

    public function test_expired_email_verification_link_cannot_be_used(): void
    {
        $user = User::factory()->unverified()->create();

        $expiredUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinutes(5),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        $this->actingAs($user)
            ->get($expiredUrl)
            ->assertForbidden();

        $this->assertFalse($user->fresh()->hasVerifiedEmail());
        $this->assertSame('pending_verification', $user->fresh()->status);
    }
}
