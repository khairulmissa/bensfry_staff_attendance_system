@props([
    'days',
    'month',
    'editable' => false,
])

@php
    $labels = \App\Services\AttendanceCalendarService::STATUS_LABELS;
@endphp

<div class="calendar-grid mb-3">
    @foreach (['Isn', 'Sel', 'Rab', 'Kha', 'Jum', 'Sab', 'Ahd'] as $dayName)
        <div class="calendar-head">{{ $dayName }}</div>
    @endforeach

    {{-- Kotak kosong sebelum 1hb (minggu bermula hari Isnin) --}}
    @for ($i = 1; $i < $month->dayOfWeekIso; $i++)
        <div class="calendar-day calendar-empty"></div>
    @endfor

    @foreach ($days as $day)
        <div @class([
                'calendar-day',
                'js-calendar-day' => $editable,
                'status-' . $day['status'],
                'is-today' => $day['is_today'],
            ])
            data-date="{{ $day['date']->toDateString() }}"
            title="{{ $labels[$day['status']] }}{{ $day['day_off']?->note ? ' · ' . $day['day_off']->note : '' }}">

            <div class="d-flex justify-content-between align-items-start">
                <span class="day-number">{{ $day['date']->day }}</span>

                @if ($editable && $day['day_off'])
                    <form method="POST" action="{{ route('owner.day-offs.destroy', $day['day_off']) }}"
                        class="js-confirm-form"
                        data-confirm="Buang tanda {{ $day['day_off']->typeLabel() }} pada {{ $day['date']->format('d/m/Y') }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-day-off-remove" title="Buang tanda">&times;</button>
                    </form>
                @endif
            </div>

            <div>{{ $labels[$day['status']] }}</div>

            @if ($day['is_late'])
                <span class="badge bg-warning text-dark">Lewat</span>
            @endif

            @if ($day['status'] === 'present' && $day['day_off'])
                <span class="badge bg-info text-dark">Kerja {{ $day['day_off']->typeLabel() }}</span>
            @endif
        </div>
    @endforeach
</div>

{{-- Petunjuk warna --}}
<div class="d-flex flex-wrap gap-3 small text-muted">
    <span><span class="legend-swatch status-present"></span> Hadir</span>
    <span><span class="legend-swatch status-off_day"></span> Off Day</span>
    <span><span class="legend-swatch status-leave"></span> Cuti</span>
    <span><span class="legend-swatch status-mc"></span> MC</span>
    <span><span class="legend-swatch status-absent"></span> Tidak Hadir</span>
</div>