<?php

namespace App\Http\Controllers;

use App\Services\AttendanceCalendarService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffHistoryController extends Controller
{
    public function __construct(
        private AttendanceCalendarService $calendar,
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $currentMonth = now()->startOfMonth();

        $month = isset($validated['month'])
            ? Carbon::parse($validated['month'] . '-01')
            : $currentMonth->copy();

        // Staff tak perlu lihat bulan akan datang
        if ($month->greaterThan($currentMonth)) {
            $month = $currentMonth->copy();
        }

        $days = $this->calendar->month($request->user(), $month);

        // Senarai hari yang ada "cerita" (hadir / off day / cuti / mc / tidak hadir), terbaru dahulu
        $listedDays = collect($days)
            ->whereIn('status', ['present', 'off_day', 'leave', 'mc', 'absent'])
            ->reverse()
            ->values();

        return view('staff.history', [
            'month' => $month,
            'isCurrentMonth' => $month->equalTo($currentMonth),
            'days' => $days,
            'summary' => $this->calendar->summary($days),
            'listedDays' => $listedDays,
        ]);
    }
}