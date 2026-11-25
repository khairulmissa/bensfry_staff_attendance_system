<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordSecurityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Cipta "session palsu" dalam table sessions, seolah-olah user login di peranti lain.
     */
    private function createDeviceSession(User $user, string $sessionId): void
    {
        DB::table('sessions')->insert([
            'id' => $sessionId,
            'user_id' => $user->id,
            'ip_address' => '10.0.0.1',
            'user_agent' => 'Telefon Lama',
            'payload' => '',
            'last_activity' => now()->timestamp,
        ]);
    }

    public function test_staff_can_change_password_with_correct_current_password(): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('passwordbaru123', $staff->fresh()->password));
    }

    public function test_password_change_requires_correct_current_password(): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)->put(route('profile.password'), [
            'current_password' => 'salah123',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('password', $staff->fresh()->password));
    }

    public function test_changing_own_password_logs_out_other_devices(): void
    {
        $staff = User::factory()->create();
        $this->createDeviceSession($staff, 'session-telefon-lama');

        $this->actingAs($staff)->put(route('profile.password'), [
            'current_password' => 'password',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $this->assertDatabaseMissing('sessions', ['id' => 'session-telefon-lama']);
    }

    public function test_owner_password_reset_logs_staff_out_of_all_devices(): void
    {
        $owner = User::factory()->owner()->create();
        $staff = User::factory()->create();
        $oldRememberToken = $staff->remember_token;
        $this->createDeviceSession($staff, 'session-telefon-hilang');

        $this->actingAs($owner)->put(route('owner.staff.update', $staff), [
            'name' => $staff->name,
            'username' => $staff->username,
            'staff_code' => $staff->staff_code,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
            'is_active' => '1',
        ])->assertRedirect(route('owner.staff.index'));

        $this->assertDatabaseMissing('sessions', ['id' => 'session-telefon-hilang']);
        $this->assertNotSame($oldRememberToken, $staff->fresh()->remember_token);
    }

    public function test_editing_staff_without_password_keeps_old_password(): void
    {
        $owner = User::factory()->owner()->create();
        $staff = User::factory()->create();

        $this->actingAs($owner)->put(route('owner.staff.update', $staff), [
            'name' => 'Nama Baru',
            'username' => $staff->username,
            'staff_code' => $staff->staff_code,
            'password' => '',
            'password_confirmation' => '',
            'is_active' => '1',
        ]);

        $this->assertSame('Nama Baru', $staff->fresh()->name);
        $this->assertTrue(Hash::check('password', $staff->fresh()->password));
    }
}