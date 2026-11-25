<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\OwnerAttendanceController;
use App\Http\Controllers\OwnerDashboardController;
use App\Http\Controllers\OwnerDayOffController;
use App\Http\Controllers\OwnerReportController;
use App\Http\Controllers\OwnerSettingController;
use App\Http\Controllers\OwnerStaffController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\StaffHistoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Page utama: terus ke dashboard (atau ke login kalau belum login)
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Hanya untuk pengguna yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
});

// Hanya untuk pengguna yang SUDAH login DAN akaun masih AKTIF
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // "Penunjuk arah": hantar user ke dashboard ikut role
    Route::get('/dashboard', function (Request $request) {
        return $request->user()->isOwner()
            ? redirect()->route('owner.dashboard')
            : redirect()->route('staff.dashboard');
    })->name('dashboard');

    // Profile: untuk SEMUA user yang login (Owner dan Staff)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->middleware('throttle:5,1')
        ->name('profile.password');

    // Page STAFF sahaja
    Route::middleware('role:staff')->prefix('staff')->name('staff.')->group(function () {
        Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');
        Route::get('/history', [StaffHistoryController::class, 'index'])->name('history');
        Route::post('/clock-in', [AttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [AttendanceController::class, 'clockOut'])->name('clock-out');
    });

    // Page OWNER sahaja
    Route::middleware('role:owner')->prefix('owner')->name('owner.')->group(function () {
        Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/attendances', [OwnerAttendanceController::class, 'index'])->name('attendances.index');
        Route::get('/attendances/export', [OwnerAttendanceController::class, 'export'])->name('attendances.export');
        Route::get('/reports', [OwnerReportController::class, 'index'])->name('reports.index');
        Route::resource('staff', OwnerStaffController::class)->only(['index', 'create', 'store', 'edit', 'update']);
        Route::get('/day-offs', [OwnerDayOffController::class, 'index'])->name('day-offs.index');
        Route::post('/day-offs', [OwnerDayOffController::class, 'store'])->name('day-offs.store');
        Route::delete('/day-offs/{dayOff}', [OwnerDayOffController::class, 'destroy'])->name('day-offs.destroy');
        Route::get('/settings', [OwnerSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [OwnerSettingController::class, 'update'])->name('settings.update');
    });
});