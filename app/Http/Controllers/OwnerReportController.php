<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AttendanceCalendarService;
use App\Services\PayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerReportController extends Controller
{
    private const SUMMARY_KEYS = [
        'present', 'late', 'off_day', 'leave', 'mc', 'absent', 'total_minutes', 'open_sessions',
    ];

    public function __construct(
        private AttendanceCalendarService $calendar,
        private PayService $pay,
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $month = isset($validated['month'])
            ? Carbon::parse($validated['month'] . '-01')
            : now()->startOfMonth();

        $rows = User::where('role', 'staff')
            ->orderBy('staff_code')
            ->orderBy('name')
            ->get()
            ->map(fn (User $staff) => [
                'staff' => $staff,
                ...$this->calendar->summary($this->calendar->month($staff, $month)),
            ])
            // Sembunyikan staff tidak aktif yang tiada kehadiran bulan ini
            ->filter(fn ($row) => $row['staff']->is_active || $row['present'] > 0)
            ->values();

        $totals = collect(self::SUMMARY_KEYS)
            ->mapWithKeys(fn ($key) => [$key => $rows->sum($key)]);

        return view('owner.reports.index', [
            'month' => $month,
            'rows' => $rows,
            'totals' => $totals,
            'pay' => $this->pay,
            'hourlyRate' => $this->pay->hourlyRate(),
        ]);
    }
}