<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    // Lokasi restoran palsu untuk ujian
    private const RESTAURANT_LAT = 3.0;
    private const RESTAURANT_LNG = 101.0;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'attendance.restaurant_latitude' => self::RESTAURANT_LAT,
            'attendance.restaurant_longitude' => self::RESTAURANT_LNG,
            'attendance.allowed_radius_meters' => 100,
            'attendance.max_accuracy_meters' => 100,
        ]);

        // Masa default untuk semua ujian: 23/11/2026 2:05 PM (shift mula 2:00 PM)
        $this->travelTo(Carbon::parse('2026-11-23 14:05:00'));
    }

    // ---------- Fungsi bantuan ----------

    private function clockIn(User $staff, array $overrides = []): TestResponse
    {
        return $this->actingAs($staff)->post(route('staff.clock-in'), array_merge([
            'latitude' => self::RESTAURANT_LAT,
            'longitude' => self::RESTAURANT_LNG,
            'accuracy' => 10,
        ], $overrides));
    }

    private function clockOut(User $staff, array $overrides = []): TestResponse
    {
        return $this->actingAs($staff)->post(route('staff.clock-out'), array_merge([
            'latitude' => self::RESTAURANT_LAT,
            'longitude' => self::RESTAURANT_LNG,
            'accuracy' => 10,
        ], $overrides));
    }

    private function createSession(User $staff, string $in, ?string $out = null): Attendance
    {
        return $staff->attendances()->create([
            'work_date' => Carbon::parse($in)->toDateString(),
            'clock_in_at' => $in,
            'clock_out_at' => $out,
            'clock_in_latitude' => self::RESTAURANT_LAT,
            'clock_in_longitude' => self::RESTAURANT_LNG,
        ]);
    }

    // ---------- Clock In ----------

    public function test_staff_can_clock_in_at_the_restaurant(): void
    {
        $staff = User::factory()->create();

        $this->clockIn($staff)->assertRedirect(route('staff.dashboard'));

        $this->assertDatabaseHas('attendances', [
            'user_id' => $staff->id,
            'work_date' => '2026-11-23',
            'clock_in_at' => '2026-11-23 14:05:00',
            'clock_out_at' => null,
        ]);
    }

    public function test_clock_in_time_comes_from_the_server_not_the_browser(): void
    {
        $staff = User::factory()->create();

        // 😈 Cuba hantar masa palsu dari browser
        $this->clockIn($staff, ['clock_in_at' => '2026-11-23 08:00:00']);

        $this->assertDatabaseHas('attendances', ['clock_in_at' => '2026-11-23 14:05:00']);
        $this->assertDatabaseMissing('attendances', ['clock_in_at' => '2026-11-23 08:00:00']);
    }

    public function test_staff_cannot_clock_in_twice_without_clocking_out(): void
    {
        $staff = User::factory()->create();
        $this->createSession($staff, '2026-11-23 14:00:00');

        $this->clockIn($staff)->assertSessionHas('error');

        $this->assertSame(1, $staff->attendances()->count());
    }

    public function test_staff_cannot_exceed_two_sessions_per_day(): void
    {
        $staff = User::factory()->create();
        $this->createSession($staff, '2026-11-23 10:00:00', '2026-11-23 11:00:00');
        $this->createSession($staff, '2026-11-23 12:00:00', '2026-11-23 13:00:00');

        $this->clockIn($staff)->assertSessionHas('error');

        $this->assertSame(2, $staff->attendances()->count());
    }

    // ---------- GPS ----------

    public function test_clock_in_is_rejected_outside_the_radius(): void
    {
        $staff = User::factory()->create();

        // +0.002 darjah latitude ≈ 222 meter
        $this->clockIn($staff, ['latitude' => self::RESTAURANT_LAT + 0.002])
            ->assertSessionHasErrors('latitude');

        $this->assertSame(0, Attendance::count());
    }

    public function test_clock_in_is_rejected_when_gps_accuracy_is_too_weak(): void
    {
        $staff = User::factory()->create();

        $this->clockIn($staff, ['accuracy' => 500])->assertSessionHasErrors('latitude');

        $this->assertSame(0, Attendance::count());
    }

    public function test_clock_in_is_rejected_without_location(): void
    {
        $staff = User::factory()->create();

        $this->actingAs($staff)->post(route('staff.clock-in'), [])
            ->assertSessionHasErrors(['latitude', 'longitude', 'accuracy']);

        $this->assertSame(0, Attendance::count());
    }

    // ---------- Lewat ----------

    public function test_clock_in_within_grace_period_is_not_late(): void
    {
        $this->travelTo(Carbon::parse('2026-11-23 14:19:00'));
        $staff = User::factory()->create();

        $this->clockIn($staff);

        $this->assertDatabaseHas('attendances', ['user_id' => $staff->id, 'is_late' => false]);
    }

    public function test_clock_in_at_exactly_twenty_minutes_is_late(): void
    {
        $this->travelTo(Carbon::parse('2026-11-23 14:20:00'));
        $staff = User::factory()->create();

        $this->clockIn($staff);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $staff->id,
            'is_late' => true,
            'late_minutes' => 20,
        ]);
    }

    public function test_second_session_after_break_is_never_late(): void
    {
        $this->travelTo(Carbon::parse('2026-11-23 18:30:00'));
        $staff = User::factory()->create();
        $this->createSession($staff, '2026-11-23 13:55:00', '2026-11-23 18:00:00');

        $this->clockIn($staff);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $staff->id,
            'clock_in_at' => '2026-11-23 18:30:00',
            'is_late' => false,
        ]);
    }

    public function test_late_calculation_follows_the_owner_shift_setting(): void
    {
        Setting::setValue('shift_start', '15:00');
        $this->travelTo(Carbon::parse('2026-11-23 15:30:00'));
        $staff = User::factory()->create();

        $this->clockIn($staff);

        $this->assertDatabaseHas('attendances', [
            'user_id' => $staff->id,
            'is_late' => true,
            'late_minutes' => 30,
        ]);
    }

    // ---------- Clock Out ----------

    public function test_staff_can_clock_out_an_open_session(): void
    {
        $staff = User::factory()->create();
        $session = $this->createSession($staff, '2026-11-23 14:00:00');

        $this->travelTo(Carbon::parse('2026-11-23 18:00:00'));
        $this->clockOut($staff)->assertRedirect(route('staff.dashboard'));

        $this->assertSame('2026-11-23 18:00:00', $session->fresh()->clock_out_at->format('Y-m-d H:i:s'));
    }

    public function test_staff_cannot_clock_out_without_an_open_session(): void
    {
        $staff = User::factory()->create();

        $this->clockOut($staff)->assertSessionHas('error');
    }

    public function test_staff_cannot_clock_out_another_staff_session(): void
    {
        $ali = User::factory()->create();
        $siti = User::factory()->create();
        $sitiSession = $this->createSession($siti, '2026-11-23 14:00:00');

        // Ali (tiada sesi terbuka) cuba Clock Out
        $this->clockOut($ali)->assertSessionHas('error');

        // Sesi Siti mesti masih terbuka
        $this->assertNull($sitiSession->fresh()->clock_out_at);
    }
}