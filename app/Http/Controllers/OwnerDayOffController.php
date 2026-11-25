<?php

namespace App\Http\Controllers;

use App\Models\DayOff;
use App\Models\User;
use App\Services\AttendanceCalendarService;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OwnerDayOffController extends Controller
{
    private const MAX_RANGE_DAYS = 62;

    public function __construct(
        private AttendanceCalendarService $calendar,
    ) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'staff_id' => ['nullable', 'integer', Rule::exists('users', 'id')->where('role', 'staff')],
            'month' => ['nullable', 'date_format:Y-m'],
        ]);

        $staffList = User::where('role', 'staff')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->get();

        $selectedStaff = isset($validated['staff_id'])
            ? $staffList->firstWhere('id', (int) $validated['staff_id'])
            : $staffList->first();

        $month = isset($validated['month'])
            ? Carbon::parse($validated['month'] . '-01')
            : now()->startOfMonth();

        $days = $selectedStaff ? $this->calendar->month($selectedStaff, $month) : [];

        return view('owner.day-offs.index', [
            'staffList' => $staffList,
            'selectedStaff' => $selectedStaff,
            'month' => $month,
            'days' => $days,
            'summary' => $this->calendar->summary($days),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'staff_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'staff')],
            'date_from' => ['required', 'date'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
            'type' => ['required', Rule::in(array_keys(DayOff::TYPES))],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'date_from.required' => 'Tarikh "Dari" wajib diisi.',
            'date_to.required' => 'Tarikh "Hingga" wajib diisi.',
            'date_to.after_or_equal' => 'Tarikh "Hingga" mesti sama atau selepas tarikh "Dari".',
            'type.required' => 'Sila pilih jenis.',
        ]);

        $staff = User::findOrFail($validated['staff_id']);
        $from = Carbon::parse($validated['date_from']);
        $to = Carbon::parse($validated['date_to']);

        if ($from->diffInDays($to) >= self::MAX_RANGE_DAYS) {
            throw ValidationException::withMessages([
                'date_to' => 'Julat maksimum ialah ' . self::MAX_RANGE_DAYS . ' hari.',
            ]);
        }

        $count = 0;

        foreach (CarbonPeriod::create($from, $to) as $date) {
            $staff->dayOffs()->updateOrCreate(
                ['date' => $date->toDateString()],
                ['type' => $validated['type'], 'note' => $validated['note'] ?? null],
            );
            $count++;
        }

        return redirect()
            ->route('owner.day-offs.index', ['staff_id' => $staff->id, 'month' => $from->format('Y-m')])
            ->with('success', "{$count} hari ditanda sebagai " . DayOff::TYPES[$validated['type']] . " untuk {$staff->name}.");
    }

    public function destroy(DayOff $dayOff): RedirectResponse
    {
        $staffId = $dayOff->user_id;
        $month = $dayOff->date->format('Y-m');
        $label = $dayOff->typeLabel() . ' pada ' . $dayOff->date->format('d/m/Y');

        $dayOff->delete();

        return redirect()
            ->route('owner.day-offs.index', ['staff_id' => $staffId, 'month' => $month])
            ->with('success', "Tanda {$label} telah dibuang.");
    }
}