<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;
    private User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(Carbon::parse('2026-12-04 15:00:00'));

        $this->owner = User::factory()->create(['role' => 'owner']);
        $this->staff = User::factory()->create(['role' => 'staff', 'name' => 'Ziela', 'username' => 'zielabens']);

        // 14:09 - 23:02 = 533 minit
        $this->makeAttendance('2026-12-01', '14:09', '23:02');
        // 13:44 - 17:04 = 200 minit
        $this->makeAttendance('2026-12-03', '13:44', '17:04');
        // Belum Clock Out
        $this->makeAttendance('2026-12-04', '13:37', null);
    }

    private function makeAttendance(string $date, string $in, ?string $out): Attendance
    {
        $attendance = new Attendance([
            'work_date' => $date,
            'clock_in_at' => "$date $in:00",
            'clock_out_at' => $out ? "$date $out:00" : null,
            'clock_in_latitude' => 1.49,
            'clock_in_longitude' => 103.95,
            'clock_out_latitude' => $out ? 1.49 : null,
            'clock_out_longitude' => $out ? 103.95 : null,
        ]);
        $attendance->user()->associate($this->staff);
        $attendance->save();

        return $attendance;
    }

    public function test_export_includes_pay_column_and_summary_at_default_rate(): void
    {
        $csv = $this->actingAs($this->owner)
            ->get(route('owner.attendances.export'))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString('"Tempoh (minit)","Gaji (RM)"', $csv);
        $this->assertStringContainsString(',533,79.95,', $csv);
        $this->assertStringContainsString(',200,30.00,', $csv);
        // Belum Clock Out: tiada gaji
        $this->assertStringContainsString('"Belum Clock Out",,,', $csv);
        // Ringkasan: 733 minit x RM9 = RM109.95
        $this->assertStringContainsString('JUMLAH,733,109.95', $csv);
        $this->assertStringContainsString('Kadar sejam: RM9.00', $csv);
    }

    public function test_owner_can_change_hourly_rate_and_pay_follows(): void
    {
        $this->actingAs($this->owner)
            ->put(route('owner.settings.update'), [
                'shift_start' => '14:00',
                'shift_end' => '23:00',
                'late_grace_minutes' => 20,
                'hourly_rate' => '10.50',
            ])
            ->assertRedirect(route('owner.settings.edit'))
            ->assertSessionHasNoErrors();

        $this->assertSame('10.50', Setting::getValue('hourly_rate'));

        $csv = $this->actingAs($this->owner)
            ->get(route('owner.attendances.export'))
            ->streamedContent();

        // 533 / 60 x 10.50 = 93.275 -> 93.28
        $this->assertStringContainsString(',533,93.28,', $csv);
    }

    public function test_invalid_hourly_rate_is_rejected(): void
    {
        $this->actingAs($this->owner)
            ->put(route('owner.settings.update'), [
                'shift_start' => '14:00',
                'shift_end' => '23:00',
                'late_grace_minutes' => 20,
                'hourly_rate' => '-1',
            ])
            ->assertSessionHasErrors('hourly_rate');
    }

    public function test_attendance_page_and_report_show_pay(): void
    {
        $this->actingAs($this->owner)
            ->get(route('owner.attendances.index'))
            ->assertOk()
            ->assertSee('RM79.95')
            ->assertSee('RM30.00')
            ->assertSee('RM109.95');

        $this->actingAs($this->owner)
            ->get(route('owner.reports.index', ['month' => '2026-12']))
            ->assertOk()
            ->assertSee('RM109.95');

        $this->actingAs($this->owner)
            ->get(route('owner.settings.edit'))
            ->assertOk()
            ->assertSee('value="9.00"', false);
    }
}
