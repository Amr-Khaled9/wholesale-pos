<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_is_available(): void
    {
        $this->get('/admin/auth')->assertOk();
    }

    public function test_guest_visiting_home_is_redirected_to_admin_login(): void
    {
        $this->get('/')->assertRedirect('/admin/auth');
    }

    public function test_authenticated_user_visiting_home_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_dashboard_redirects_guests_to_admin_login(): void
    {
        $this->get('/admin/dashboard')
            ->assertRedirect('/admin/auth');
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ]);

        $this->post('/admin/auth', [
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($user);

        $this->post('/admin/logout')->assertRedirect('/admin/auth');
        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ]);

        $this->from('/admin/auth')->post('/admin/auth', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ])->assertRedirect('/admin/auth')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
