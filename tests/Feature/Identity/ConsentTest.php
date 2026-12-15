<?php

namespace Tests\Feature\Identity;

use App\Models\Consent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ConsentTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_user_cannot_manage_consents(): void
    {
        $unverified = User::factory()->unverified()->create();

        $this->actingAs($unverified)
            ->post(route('app.settings.consents.store'), [
                'purpose' => 'marketing_updates',
                'version' => '1.0',
            ])
            ->assertRedirect(route('verification.notice', absolute: false));

        $this->actingAs($unverified)
            ->delete(route('app.settings.consents.destroy', ['purpose' => 'marketing_updates']))
            ->assertRedirect(route('verification.notice', absolute: false));
    }

    public function test_user_can_grant_upgrade_version_and_revoke_optional_consent_only(): void
    {
        $otherUser = User::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('app.settings'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('app/settings')
                ->has('consents.purposes', 3)
                ->has('consents.history')
            );

        // Grant optional consent (spoofed user_id ignored)
        $this->actingAs($user)
            ->post(route('app.settings.consents.store'), [
                'user_id' => $otherUser->id,
                'purpose' => 'marketing_updates',
                'version' => '1.0',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('consents', [
            'user_id' => $user->id,
            'purpose' => 'marketing_updates',
            'version' => '1.0',
            'revoked_at' => null,
        ]);
        $this->assertDatabaseMissing('consents', [
            'user_id' => $otherUser->id,
            'purpose' => 'marketing_updates',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->id,
            'action' => 'm01.consent.granted',
        ]);

        // Idempotent repeat does not duplicate active row
        $this->actingAs($user)
            ->post(route('app.settings.consents.store'), [
                'purpose' => 'marketing_updates',
                'version' => '1.0',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(
            1,
            Consent::query()
                ->where('user_id', $user->id)
                ->where('purpose', 'marketing_updates')
                ->whereNull('revoked_at')
                ->count()
        );

        // Reject unknown purpose & outdated version
        $this->actingAs($user)
            ->post(route('app.settings.consents.store'), [
                'purpose' => 'unknown_purpose',
                'version' => '1.0',
            ])
            ->assertSessionHasErrors('consent');

        $this->actingAs($user)
            ->post(route('app.settings.consents.store'), [
                'purpose' => 'marketing_updates',
                'version' => '0.9',
            ])
            ->assertSessionHasErrors('consent');

        // Upgrading active version preserves previous record with revoked_at
        $this->actingAs($user)
            ->post(route('app.settings.consents.store'), [
                'purpose' => 'terms_privacy',
                'version' => '1.0',
            ])
            ->assertSessionHasNoErrors();

        config()->set('akulolos.identity.active_consent_version', '2.0');

        $this->actingAs($user)
            ->post(route('app.settings.consents.store'), [
                'purpose' => 'terms_privacy',
                'version' => '2.0',
            ])
            ->assertSessionHasNoErrors();

        $v1 = Consent::query()
            ->where('user_id', $user->id)
            ->where('purpose', 'terms_privacy')
            ->where('version', '1.0')
            ->firstOrFail();
        $v2 = Consent::query()
            ->where('user_id', $user->id)
            ->where('purpose', 'terms_privacy')
            ->where('version', '2.0')
            ->firstOrFail();

        $this->assertNotNull($v1->revoked_at);
        $this->assertNull($v2->revoked_at);

        // Cannot revoke required terms_privacy
        $this->actingAs($user)
            ->delete(route('app.settings.consents.destroy', ['purpose' => 'terms_privacy']))
            ->assertSessionHasErrors('consent');

        // Can revoke optional consent
        $this->actingAs($user)
            ->delete(route('app.settings.consents.destroy', ['purpose' => 'marketing_updates']))
            ->assertSessionHasNoErrors();

        $revokedMarketing = Consent::query()
            ->where('user_id', $user->id)
            ->where('purpose', 'marketing_updates')
            ->firstOrFail();

        $this->assertNotNull($revokedMarketing->revoked_at);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $user->id,
            'action' => 'm01.consent.revoked',
        ]);
    }
}
