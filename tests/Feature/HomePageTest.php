<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $response = $this->get('/');

        // "/" → "/dashboard" → middleware auth → "/login"
        $response->assertRedirect(route('dashboard'));
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_login_page_can_be_displayed(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Log Masuk');
    }

    public function test_factory_creates_active_staff_by_default(): void
    {
        $user = User::factory()->create();

        $this->assertSame('staff', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertNotNull($user->staff_code);
    }
}