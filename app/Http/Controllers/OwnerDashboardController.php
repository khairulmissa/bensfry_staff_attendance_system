<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\View\View;

class OwnerDashboardController extends Controller
{
    public function index(): View
    {
        $today = today();

        return view('owner.dashboard', [
            'activeStaffCount' => User::where('role', 'staff')->where('is_active', true)->count(),
            'presentTodayCount' => Attendance::whereDate('work_date', $today)->distinct()->count('user_id'),
            'workingNowCount' => Attendance::whereDate('work_date', $today)->whereNull('clock_out_at')->count(),
        ]);
    }
}