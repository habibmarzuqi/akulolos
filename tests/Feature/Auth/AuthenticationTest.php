<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen()
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password()
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_session_id_rotates_on_login_and_invalid_credentials_are_generic(): void
    {
        $user = User::factory()->create();

        $this->get('/login')->assertOk();
        $initialSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($initialSessionId, session()->getId());

        $this->post('/logout');

        $wrongPasswordResponse = $this->from('/login')->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);
        $wrongPasswordErrors = session('errors')->get('email');

        $unknownEmailResponse = $this->from('/login')->post('/login', [
            'email' => 'missing-user@example.com',
            'password' => 'wrong-password',
        ]);
        $unknownEmailErrors = session('errors')->get('email');

        $wrongPasswordResponse->assertSessionHasErrors('email');
        $unknownEmailResponse->assertSessionHasErrors('email');
        $this->assertSame([__('auth.failed')], $wrongPasswordErrors);
        $this->assertSame($wrongPasswordErrors, $unknownEmailErrors);
    }

    public function test_suspended_and_deleted_users_cannot_authenticate(): void
    {
        $suspended = User::factory()->create(['status' => 'suspended']);
        $deleted = User::factory()->create(['status' => 'deleted']);

        $this->post('/login', [
            'email' => $suspended->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/login', [
            'email' => $deleted->email,
            'password' => 'password',
        ])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
