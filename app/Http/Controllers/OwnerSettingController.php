<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ShiftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerSettingController extends Controller
{
    public function edit(ShiftService $shift): View
    {
        return view('owner.settings.edit', [
            'shiftStart' => $shift->shiftStart(),
            'shiftEnd' => $shift->shiftEnd(),
            'graceMinutes' => $shift->graceMinutes(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shift_start' => ['required', 'date_format:H:i'],
            'shift_end' => ['required', 'date_format:H:i', 'after:shift_start'],
            'late_grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
        ], [
            'shift_start.required' => 'Masa mula shift wajib diisi.',
            'shift_end.required' => 'Masa tamat shift wajib diisi.',
            'shift_end.after' => 'Masa tamat shift mesti selepas masa mula shift.',
            'late_grace_minutes.required' => 'Tempoh ihsan wajib diisi.',
            'late_grace_minutes.max' => 'Tempoh ihsan maksimum 120 minit.',
        ]);

        Setting::setValue('shift_start', $validated['shift_start']);
        Setting::setValue('shift_end', $validated['shift_end']);
        Setting::setValue('late_grace_minutes', (string) $validated['late_grace_minutes']);

        return redirect()->route('owner.settings.edit')
            ->with('success', 'Tetapan shift berjaya dikemas kini.');
    }
}