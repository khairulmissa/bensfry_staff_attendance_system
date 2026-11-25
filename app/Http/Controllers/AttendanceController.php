<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use App\Services\GeofenceService;
use App\Services\ShiftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceController extends Controller
{
    public function __construct(
        private GeofenceService $geofence,
        private ShiftService $shift,
    ) {}

    public function clockIn(Request $request): RedirectResponse
    {
        $location = $this->validateLocation($request);
        $user = $request->user();

        return DB::transaction(function () use ($user, $location) {
            // 🔒 Kunci rekod user ni sehingga transaction tamat (halang duplicate submission)
            $this->lockUser($user);

            if ($user->openAttendanceToday()) {
                return back()->with('error', 'Anda masih dalam sesi kerja. Sila Clock Out dahulu.');
            }

            $sessionsToday = $user->todayAttendances()->count();

            if ($sessionsToday >= Attendance::MAX_SESSIONS_PER_DAY) {
                return back()->with('error', 'Anda sudah mencapai had ' . Attendance::MAX_SESSIONS_PER_DAY . ' sesi hari ini.');
            }

            $now = now();

            // Lewat hanya dikira untuk sesi PERTAMA hari ini (masuk kerja, bukan selepas rehat)
            $isFirstSession = $sessionsToday === 0;
            $minutesAfterStart = $isFirstSession ? $this->shift->minutesAfterShiftStart($now) : 0;
            $isLate = $isFirstSession && $this->shift->isLate($minutesAfterStart);

            $user->attendances()->create([
                'work_date' => $now->toDateString(),
                'clock_in_at' => $now,
                'is_late' => $isLate,
                'late_minutes' => $isLate ? $minutesAfterStart : null,
                'clock_in_latitude' => $location['latitude'],
                'clock_in_longitude' => $location['longitude'],
            ]);

            $message = 'Clock In berjaya pada ' . $now->format('h:i A') . '.';

            if ($isLate) {
                return redirect()->route('staff.dashboard')
                    ->with('error', $message . ' Anda lewat ' . $minutesAfterStart . ' minit.');
            }

            return redirect()->route('staff.dashboard')->with('success', $message);
        });
    }

    public function clockOut(Request $request): RedirectResponse
    {
        $location = $this->validateLocation($request);
        $user = $request->user();

        return DB::transaction(function () use ($user, $location) {
            // 🔒 Kunci rekod user ni sehingga transaction tamat
            $this->lockUser($user);

            $attendance = $user->openAttendanceToday();

            if (! $attendance) {
                return back()->with('error', 'Tiada sesi kerja yang aktif untuk Clock Out.');
            }

            $now = now();

            $attendance->update([
                'clock_out_at' => $now,
                'clock_out_latitude' => $location['latitude'],
                'clock_out_longitude' => $location['longitude'],
            ]);

            return redirect()->route('staff.dashboard')
                ->with('success', 'Clock Out berjaya pada ' . $now->format('h:i A') . '. Tempoh sesi: ' . $attendance->durationLabel() . '.');
        });
    }

    /**
     * Kunci baris user dalam database. Permintaan Clock In/Out lain untuk user yang
     * SAMA akan menunggu sehingga transaction ini selesai.
     */
    private function lockUser(User $user): void
    {
        User::whereKey($user->id)->lockForUpdate()->first();
    }

    private function validateLocation(Request $request): array
    {
        $location = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['required', 'numeric', 'min:0'],
        ], [
            'latitude.required' => 'Lokasi GPS diperlukan. Sila benarkan akses lokasi.',
            'longitude.required' => 'Lokasi GPS diperlukan. Sila benarkan akses lokasi.',
            'accuracy.required' => 'Lokasi GPS diperlukan. Sila benarkan akses lokasi.',
        ]);

        if (! $this->geofence->isRestaurantConfigured()) {
            throw ValidationException::withMessages([
                'latitude' => 'Lokasi restoran belum ditetapkan. Sila hubungi Owner.',
            ]);
        }

        if ($location['accuracy'] > $this->geofence->maxAccuracy()) {
            throw ValidationException::withMessages([
                'latitude' => 'Isyarat GPS terlalu lemah (ketepatan ' . round($location['accuracy']) . ' meter). '
                    . 'Sila hidupkan GPS, pergi ke kawasan lebih terbuka, dan cuba lagi.',
            ]);
        }

        $distance = $this->geofence->distanceFromRestaurant($location['latitude'], $location['longitude']);
        $radius = $this->geofence->allowedRadius();

        if ($distance > $radius) {
            throw ValidationException::withMessages([
                'latitude' => 'Anda berada kira-kira ' . round($distance) . ' meter dari BEN\'S FRY. '
                    . 'Clock In / Clock Out hanya dibenarkan dalam lingkungan ' . $radius . ' meter.',
            ]);
        }

        return $location;
    }
}