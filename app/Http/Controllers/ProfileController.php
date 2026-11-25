<?php

namespace App\Http\Controllers;

use App\Services\AttendanceCalendarService;
use App\Services\ShiftService;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request, AttendanceCalendarService $calendar, ShiftService $shift): View
    {
        $user = $request->user();

        // Statistik bulan ini untuk STAFF sahaja
        $summary = $user->isOwner()
            ? null
            : $calendar->summary($calendar->month($user, now()));

        $expectedDays = $summary ? $summary['present'] + $summary['absent'] : 0;

        return view('profile.show', [
            'user' => $user,
            'summary' => $summary,
            'attendanceRate' => $expectedDays > 0 ? (int) round($summary['present'] / $expectedDays * 100) : null,
            'tenure' => $user->created_at->diffForHumans([
                'syntax' => CarbonInterface::DIFF_ABSOLUTE,
                'parts' => 2,
            ]),
            'shiftLabel' => $shift->shiftLabel(),
        ]);
    }

        public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::min(8), 'different:current_password'],
        ], [
            'current_password.required' => 'Sila masukkan password semasa.',
            'current_password.current_password' => 'Password semasa tidak betul.',
            'password.required' => 'Sila masukkan password baru.',
            'password.confirmed' => 'Pengesahan password baru tidak sepadan.',
            'password.min' => 'Password baru mesti sekurang-kurangnya :min aksara.',
            'password.different' => 'Password baru mesti berbeza daripada password semasa.',
        ]);

        $user = $request->user();
        $user->update(['password' => $validated['password']]);

        // Log keluar semua peranti LAIN (kekalkan peranti semasa)
        $user->logoutFromAllDevices(exceptSessionId: $request->session()->getId());

        return redirect()->route('profile.show')
            ->with('success', 'Password berjaya ditukar. Semua peranti lain telah dilog keluar.');
    }
}