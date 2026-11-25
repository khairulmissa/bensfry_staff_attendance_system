<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Senarai page OWNER sahaja.
     */
    public static function ownerRoutes(): array
    {
        return [
            'dashboard owner' => ['owner.dashboard'],
            'rekod kehadiran' => ['owner.attendances.index'],
            'export csv' => ['owner.attendances.export'],
            'laporan' => ['owner.reports.index'],
            'senarai staff' => ['owner.staff.index'],
            'tambah staff' => ['owner.staff.create'],
            'off day' => ['owner.day-offs.index'],
            'tetapan' => ['owner.settings.edit'],
        ];
    }

    /**
     * Senarai page STAFF sahaja.
     */
    public static function staffRoutes(): array
    {
        return [
            'dashboard staff' => ['staff.dashboard'],
            'sejarah' => ['staff.history'],
        ];
    }

    // ---------- Page OWNER ----------

    #[DataProvider('ownerRoutes')]
    public function test_owner_can_open_owner_pages(string $routeName): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->get(route($routeName))->assertOk();
    }

    #[DataProvider('ownerRoutes')]
    public function test_staff_cannot_open_owner_pages(string $routeName): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)->get(route($routeName))->assertForbidden();
    }

    #[DataProvider('ownerRoutes')]
    public function test_guest_is_redirected_to_login_from_owner_pages(string $routeName): void
    {
        $this->get(route($routeName))->assertRedirect(route('login'));
    }

    // ---------- Page STAFF ----------

    #[DataProvider('staffRoutes')]
    public function test_staff_can_open_staff_pages(string $routeName): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)->get(route($routeName))->assertOk();
    }

    #[DataProvider('staffRoutes')]
    public function test_owner_cannot_open_staff_pages(string $routeName): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->get(route($routeName))->assertForbidden();
    }

    #[DataProvider('staffRoutes')]
    public function test_guest_is_redirected_to_login_from_staff_pages(string $routeName): void
    {
        $this->get(route($routeName))->assertRedirect(route('login'));
    }

    // ---------- Kes khas ----------

    public function test_owner_cannot_clock_in(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->post(route('staff.clock-in'))->assertForbidden();
    }

    public function test_deactivated_staff_is_logged_out_on_next_request(): void
    {
        $staff = User::factory()->create();
        $this->actingAs($staff);

        // Owner nyahaktifkan akaun semasa staff masih login
        $staff->update(['is_active' => false]);

        $this->get(route('staff.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_owner_account_cannot_be_edited_from_staff_management(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->get(route('owner.staff.edit', $owner))->assertNotFound();
    }

    public function test_new_staff_cannot_be_given_owner_role_through_the_form(): void
    {
        $owner = User::factory()->owner()->create();

        $this->actingAs($owner)->post(route('owner.staff.store'), [
            'name' => 'Penggodam',
            'username' => 'hacker',
            'staff_code' => 'BF-999',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'owner', // 😈 cubaan naik pangkat
        ])->assertRedirect(route('owner.staff.index'));

        $this->assertDatabaseHas('users', [
            'username' => 'hacker',
            'role' => 'staff',
        ]);
    }
}