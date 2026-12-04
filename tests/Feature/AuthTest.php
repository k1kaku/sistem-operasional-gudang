<?php

namespace Tests\Feature;

use App\Models\Akun;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Pengelolaan');
        $response->assertSee('Operasional Gudang');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('username');
    }

    public function test_admin_can_access_admin_protected_route(): void
    {
        $admin = Akun::where('username', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->get('/test-admin-access');
        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);
    }

    public function test_regular_user_is_forbidden_from_admin_protected_route(): void
    {
        $user = Akun::where('username', 'user')->first();
        $this->actingAs($user);

        $response = $this->get('/test-admin-access');
        $response->assertStatus(403);
    }

    public function test_user_can_logout(): void
    {
        $admin = Akun::where('username', 'admin')->first();
        $this->actingAs($admin);

        $response = $this->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/login');
    }

    public function test_regular_user_can_login_with_valid_credentials(): void
    {
        $response = $this->post('/login', [
            'username' => 'user',
            'password' => 'user123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
    }
}
