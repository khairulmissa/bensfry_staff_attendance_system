<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\PayService;
use App\Services\ShiftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OwnerSettingController extends Controller
{
    public function edit(ShiftService $shift, PayService $pay): View
    {
        return view('owner.settings.edit', [
            'shiftStart' => $shift->shiftStart(),
            'shiftEnd' => $shift->shiftEnd(),
            'graceMinutes' => $shift->graceMinutes(),
            'hourlyRate' => number_format($pay->hourlyRate(), 2, '.', ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'shift_start' => ['required', 'date_format:H:i'],
            'shift_end' => ['required', 'date_format:H:i', 'after:shift_start'],
            'late_grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
            'hourly_rate' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:1000'],
        ], [
            'shift_start.required' => 'Masa mula shift wajib diisi.',
            'shift_end.required' => 'Masa tamat shift wajib diisi.',
            'shift_end.after' => 'Masa tamat shift mesti selepas masa mula shift.',
            'late_grace_minutes.required' => 'Tempoh ihsan wajib diisi.',
            'late_grace_minutes.max' => 'Tempoh ihsan maksimum 120 minit.',
            'hourly_rate.required' => 'Kadar gaji sejam wajib diisi.',
            'hourly_rate.numeric' => 'Kadar gaji sejam mesti nombor, contohnya 9 atau 9.50.',
            'hourly_rate.decimal' => 'Kadar gaji sejam maksimum 2 titik perpuluhan (sen).',
            'hourly_rate.min' => 'Kadar gaji sejam tidak boleh negatif.',
            'hourly_rate.max' => 'Kadar gaji sejam maksimum RM1000.',
        ]);

        Setting::setValue('shift_start', $validated['shift_start']);
        Setting::setValue('shift_end', $validated['shift_end']);
        Setting::setValue('late_grace_minutes', (string) $validated['late_grace_minutes']);
        Setting::setValue('hourly_rate', number_format((float) $validated['hourly_rate'], 2, '.', ''));

        return redirect()->route('owner.settings.edit')
            ->with('success', 'Tetapan berjaya dikemas kini.');
    }
}