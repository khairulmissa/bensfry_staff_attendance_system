<?php

namespace App\Http\Controllers;

use App\Services\ShiftService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffDashboardController extends Controller
{
    public function __construct(
        private ShiftService $shift,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();
        $now = now();

        $sessions = $user->todayAttendances()->orderBy('clock_in_at')->get();
        $openSession = $sessions->whereNull('clock_out_at')->first();

        $canClockIn = $user->canClockIn();
        $canClockOut = $openSession !== null;

        if ($openSession) {
            $status = ['label' => 'Sedang Bekerja', 'color' => 'success'];
        } elseif ($sessions->isEmpty()) {
            $status = ['label' => 'Belum Clock In', 'color' => 'secondary'];
        } elseif ($canClockIn) {
            $status = ['label' => 'Rehat', 'color' => 'warning'];
        } else {
            $status = ['label' => 'Selesai Hari Ini', 'color' => 'primary'];
        }

        // Jumlah minit bekerja hari ini (sesi terbuka dikira sehingga sekarang)
        $workedMinutes = $sessions->sum(
            fn ($session) => $session->durationInMinutes() ?? (int) $session->clock_in_at->diffInMinutes($now)
        );

        $greeting = match (true) {
            $now->hour < 12 => 'Selamat pagi',
            $now->hour < 14 => 'Selamat tengah hari',
            $now->hour < 19 => 'Selamat petang',
            default => 'Selamat malam',
        };

        return view('staff.dashboard', [
            'user' => $user,
            'sessions' => $sessions,
            'openSession' => $openSession,
            'status' => $status,
            'canClockIn' => $canClockIn,
            'canClockOut' => $canClockOut,
            'workedMinutes' => $workedMinutes,
            'greeting' => $greeting,
            'shiftLabel' => $this->shift->shiftLabel(),
            'todayDayOff' => $user->dayOffs()->whereDate('date', today())->first(),
        ]);
    }
}