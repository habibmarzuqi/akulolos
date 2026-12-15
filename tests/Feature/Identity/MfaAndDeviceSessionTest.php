<?php

namespace Tests\Feature\Identity;

use App\Domain\Identity\Services\TotpService;
use App\Models\User;
use App\Models\UserMfaSecret;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MfaAndDeviceSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_mfa_setup_confirmation_login_challenge_recovery_code_and_disable_flow(): void
    {
        $user = User::factory()->create();
        $totp = app(TotpService::class);

        $this->actingAs($user)
            ->get(route('app.settings'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('app/settings')
                ->where('mfa.enabled', false)
            );

        $setupResponse = $this->actingAs($user)
            ->post(route('app.settings.mfa.setup'));

        $setupResponse->assertRedirect();
        $setupData = session('mfa_setup');
        $this->assertIsArray($setupData);
        $this->assertNotEmpty($setupData['secret']);
        $this->assertCount(8, $setupData['recovery_codes']);

        $this->actingAs($user)
            ->post(route('app.settings.mfa.confirm'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $validCode = $totp->generateCode($setupData['secret']);
        $this->actingAs($user)
            ->post(route('app.settings.mfa.confirm'), ['code' => $validCode])
            ->assertSessionHasNoErrors();

        $mfaRecord = UserMfaSecret::query()->where('user_id', $user->id)->firstOrFail();
        $this->assertTrue($mfaRecord->isEnabled());
        $this->assertArrayNotHasKey('secret_encrypted', $mfaRecord->toArray());
        $this->assertArrayNotHasKey('recovery_codes_encrypted', $mfaRecord->toArray());

        $this->actingAs($user)
            ->post(route('app.settings.mfa.setup'))
            ->assertSessionHasErrors('mfa');

        $this->actingAs($user)->post('/logout');
        $this->assertGuest();

        $loginResponse = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('mfa.challenge', absolute: false));
        $this->assertGuest();

        $this->get(route('mfa.challenge'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component('auth/mfa-challenge'));

        $this->post(route('mfa.challenge.verify'), ['code' => '999999'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        $recoveryCode = $setupData['recovery_codes'][0];
        $this->post(route('mfa.challenge.verify'), ['code' => $recoveryCode])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);

        // Recovery code cannot be reused
        $this->post('/logout');
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('mfa.challenge', absolute: false));

        $this->post(route('mfa.challenge.verify'), ['code' => $recoveryCode])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        // Login with valid TOTP succeeds
        $this->post(route('mfa.challenge.verify'), ['code' => $totp->generateCode($setupData['secret'])])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);

        // Disable requires current_password
        $this->actingAs($user)
            ->delete(route('app.settings.mfa.destroy'), ['current_password' => 'wrong'])
            ->assertSessionHasErrors('current_password');

        $this->actingAs($user)
            ->delete(route('app.settings.mfa.destroy'), ['current_password' => 'password'])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('user_mfa_secrets', ['user_id' => $user->id]);
    }

    public function test_device_session_listing_and_ownership_enforced_revocation(): void
    {
        config(['session.driver' => 'database']);

        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($owner)->get(route('app.settings'))->assertOk();
        $currentSessionId = session()->getId();
        $cookieName = (string) config('session.cookie');

        DB::table('sessions')->insert([
            [
                'id' => 'owner-other-session-1',
                'user_id' => $owner->id,
                'ip_address' => '10.0.0.2',
                'user_agent' => 'Phone Browser',
                'payload' => base64_encode('secret-payload-2'),
                'last_activity' => now()->subMinutes(5)->timestamp,
            ],
            [
                'id' => 'owner-other-session-2',
                'user_id' => $owner->id,
                'ip_address' => '10.0.0.3',
                'user_agent' => 'Tablet Browser',
                'payload' => base64_encode('secret-payload-3'),
                'last_activity' => now()->subMinutes(10)->timestamp,
            ],
            [
                'id' => 'other-user-session',
                'user_id' => $otherUser->id,
                'ip_address' => '10.0.0.99',
                'user_agent' => 'Other User Browser',
                'payload' => base64_encode('other-secret'),
                'last_activity' => now()->timestamp,
            ],
        ]);

        $this->actingAs($owner)
            ->withCookie($cookieName, $currentSessionId)
            ->get(route('app.settings'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('app/settings')
                ->has('sessions', 3)
                ->where('sessions.0.id', $currentSessionId)
                ->where('sessions.0.is_current', true)
                ->missing('sessions.0.payload')
            );

        // Cannot revoke current session
        $this->actingAs($owner)
            ->withCookie($cookieName, $currentSessionId)
            ->delete(route('app.settings.sessions.destroy', ['sessionId' => $currentSessionId]))
            ->assertSessionHasErrors('session');
        $this->assertDatabaseHas('sessions', ['id' => $currentSessionId]);

        // Cannot revoke another user's session (IDOR protection)
        $this->actingAs($owner)
            ->withCookie($cookieName, $currentSessionId)
            ->delete(route('app.settings.sessions.destroy', ['sessionId' => 'other-user-session']))
            ->assertNotFound();
        $this->assertDatabaseHas('sessions', ['id' => 'other-user-session']);

        // Can revoke own other session
        $this->actingAs($owner)
            ->withCookie($cookieName, $currentSessionId)
            ->delete(route('app.settings.sessions.destroy', ['sessionId' => 'owner-other-session-1']))
            ->assertSessionHasNoErrors()
            ->assertRedirect();
        $this->assertDatabaseMissing('sessions', ['id' => 'owner-other-session-1']);

        // Can revoke all other own sessions while preserving current and other users' sessions
        $this->actingAs($owner)
            ->withCookie($cookieName, $currentSessionId)
            ->delete(route('app.settings.sessions.destroy_others'))
            ->assertSessionHasNoErrors()
            ->assertRedirect();
        $this->assertDatabaseMissing('sessions', ['id' => 'owner-other-session-2']);
        $this->assertDatabaseHas('sessions', ['id' => $currentSessionId]);
        $this->assertDatabaseHas('sessions', ['id' => 'other-user-session']);
    }
}
