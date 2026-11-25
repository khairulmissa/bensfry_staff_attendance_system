<?php

namespace App\Services;

use App\Models\DayOff;
use App\Models\User;
use Carbon\CarbonInterface;
use Carbon\CarbonPeriod;
use Illuminate\Support\Collection;

class AttendanceCalendarService
{
    /**
     * Label setiap status (warna = class CSS "status-...").
     */
    public const STATUS_LABELS = [
        'present' => 'Hadir',
        'off_day' => 'Off Day',
        'leave' => 'Cuti',
        'mc' => 'MC',
        'absent' => 'Tidak Hadir',
        'today' => 'Hari Ini',
        'future' => '',
        'not_employed' => '',
    ];

    /**
     * Status setiap hari dalam satu bulan untuk seorang staff.
     */
    public function month(User $staff, CarbonInterface $month): array
    {
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        // 2 query sahaja untuk sebulan penuh
        $attendancesByDate = $staff->attendances()
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('clock_in_at')
            ->get()
            ->groupBy(fn ($attendance) => $attendance->work_date->toDateString());

        $dayOffsByDate = $staff->dayOffs()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->get()
            ->keyBy(fn ($dayOff) => $dayOff->date->toDateString());

        $joinedDate = $staff->created_at->copy()->startOfDay();
        $today = today();

        $days = [];

        foreach (CarbonPeriod::create($start, $end) as $date) {
            $key = $date->toDateString();
            $sessions = $attendancesByDate->get($key, collect());
            $dayOff = $dayOffsByDate->get($key);

            $days[] = [
                'date' => $date->copy(),
                'status' => $this->statusFor($date, $sessions, $dayOff, $joinedDate, $today),
                'sessions' => $sessions,
                'day_off' => $dayOff,
                'is_late' => (bool) $sessions->first()?->is_late,
                'is_today' => $date->isSameDay($today),
            ];
        }

        return $days;
    }

    /**
     * Ringkasan sebulan: bilangan hari setiap status + jumlah jam.
     */
    public function summary(array $days): array
    {
        $days = collect($days);
        $sessions = $days->flatMap(fn ($day) => $day['sessions']);

        return [
            'present' => $days->where('status', 'present')->count(),
            'late' => $days->where('is_late', true)->count(),
            'off_day' => $days->where('status', 'off_day')->count(),
            'leave' => $days->where('status', 'leave')->count(),
            'mc' => $days->where('status', 'mc')->count(),
            'absent' => $days->where('status', 'absent')->count(),
            'total_minutes' => $sessions->sum(fn ($session) => $session->durationInMinutes() ?? 0),
            'open_sessions' => $sessions->whereNull('clock_out_at')->count(),
        ];
    }

    private function statusFor(
        CarbonInterface $date,
        Collection $sessions,
        ?DayOff $dayOff,
        CarbonInterface $joinedDate,
        CarbonInterface $today,
    ): string {
        if ($sessions->isNotEmpty()) {
            return 'present';
        }

        if ($dayOff) {
            return $dayOff->type;
        }

        if ($date->greaterThan($today)) {
            return 'future';
        }

        if ($date->lessThan($joinedDate)) {
            return 'not_employed';
        }

        if ($date->isSameDay($today)) {
            return 'today';
        }

        return 'absent';
    }
}