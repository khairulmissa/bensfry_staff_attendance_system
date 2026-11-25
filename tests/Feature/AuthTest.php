<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_login_with_correct_credentials(): void
    {
        // Arrange: cipta staff (password factory = "password")
        $staff = User::factory()->create(['username' => 'ali']);

        // Act: cuba login
        $response = $this->post('/login', [
            'username' => 'ali',
            'password' => 'password',
        ]);

        // Assert: dibawa ke dashboard, dan login sebagai staff tu
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($staff);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['username' => 'ali']);

        $response = $this->from('/login')->post('/login', [
            'username' => 'ali',
            'password' => 'salah123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_inactive_staff_cannot_login(): void
    {
        User::factory()->inactive()->create(['username' => 'ali']);

        $response = $this->post('/login', [
            'username' => 'ali',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $staff = User::factory()->create();

        $response = $this->actingAs($staff)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_login_is_blocked_after_five_failed_attempts(): void
    {
        User::factory()->create(['username' => 'ali']);

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', ['username' => 'ali', 'password' => 'salah123']);
        }

        $response = $this->post('/login', ['username' => 'ali', 'password' => 'salah123']);

        $response->assertStatus(429);
    }
}