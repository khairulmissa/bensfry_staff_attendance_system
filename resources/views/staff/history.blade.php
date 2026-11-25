@php
    $statusBadges = [
        'present' => ['Hadir', 'bg-success'],
        'off_day' => ['Off Day', 'bg-primary'],
        'leave' => ['Cuti', 'bg-warning text-dark'],
        'mc' => ['MC', 'bg-info text-dark'],
        'absent' => ['Tidak Hadir', 'bg-danger'],
    ];
    $expectedDays = $summary['present'] + $summary['absent'];
@endphp

<x-layout title="Sejarah">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <h1 class="h4 mb-3">Sejarah Kehadiran</h1>

            {{-- Navigasi bulan --}}
            <div class="d-flex justify-content-between align-items-center bg-white rounded-4 shadow-sm p-2 mb-3">
                <a href="{{ route('staff.history', ['month' => $month->copy()->subMonthNoOverflow()->format('Y-m')]) }}"
                    class="btn btn-outline-primary btn-sm" aria-label="Bulan lepas">
                    <i class="bi bi-chevron-left"></i>
                </a>

                <span class="font-brand fw-semibold">{{ $month->translatedFormat('F Y') }}</span>

                @if ($isCurrentMonth)
                    <span class="btn btn-outline-secondary btn-sm disabled" aria-hidden="true">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                @else
                    <a href="{{ route('staff.history', ['month' => $month->copy()->addMonthNoOverflow()->format('Y-m')]) }}"
                        class="btn btn-outline-primary btn-sm" aria-label="Bulan seterusnya">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @endif
            </div>

            {{-- Statistik bulan --}}
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="stat-tile stat-tile--highlight shadow-sm">
                        <div class="stat-label">Hari hadir</div>
                        <div class="stat-value fs-3">
                            {{ $summary['present'] }} <span class="fs-6 opacity-75">/ {{ $expectedDays }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-tile shadow-sm">
                        <div class="stat-label">Jumlah jam</div>
                        <div class="stat-value fs-3">
                            {{ intdiv($summary['total_minutes'], 60) }}j
                            <span class="fs-6">{{ $summary['total_minutes'] % 60 }}m</span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-tile shadow-sm">
                        <div class="stat-label">Lewat</div>
                        <div class="stat-value fs-3 {{ $summary['late'] > 0 ? 'text-warning' : '' }}">{{ $summary['late'] }}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-tile shadow-sm">
                        <div class="stat-label">Off Day / Cuti / MC</div>
                        <div class="stat-value fs-3">
                            {{ $summary['off_day'] + $summary['leave'] + $summary['mc'] }}
                            @if ($summary['absent'] > 0)
                                <span class="fs-6 text-danger">· {{ $summary['absent'] }} tidak hadir</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kalendar (lihat sahaja) --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <x-attendance-calendar :days="$days" :month="$month" />
                </div>
            </div>

            {{-- Senarai hari --}}
            <h2 class="h6 mb-2">Hari-hari bulan ini</h2>

            @forelse ($listedDays as $day)
                @php
                    $sessions = $day['sessions'];
                    $openSession = $sessions->whereNull('clock_out_at')->first();
                    $workedMinutes = $sessions->sum(fn ($session) => $session->durationInMinutes() ?? 0);
                @endphp

                <div class="day-card shadow-sm mb-2">
                    <div @class(['date-box', 'is-absent' => $day['status'] === 'absent'])>
                        <div class="dow">{{ $day['date']->translatedFormat('D') }}</div>
                        <div class="dom">{{ $day['date']->day }}</div>
                    </div>

                    <div class="flex-grow-1">
                        @if ($day['status'] === 'present')
                            <div class="fw-semibold">
                                {{ $sessions->first()->clock_in_at->format('g:i A') }}
                                &ndash;
                                {{ $openSession ? 'Sedang bekerja' : $sessions->last()->clock_out_at->format('g:i A') }}
                            </div>
                            <div class="small text-muted">
                                {{ $sessions->count() }} sesi
                                @if ($workedMinutes > 0)
                                    · {{ \App\Models\Attendance::formatMinutes($workedMinutes) }}
                                @endif
                            </div>
                        @elseif ($day['status'] === 'absent')
                            <div class="fw-semibold">Tiada rekod</div>
                            <div class="small text-muted">Tiada Clock In pada hari ini</div>
                        @else
                            <div class="fw-semibold">{{ $day['day_off']->typeLabel() }}</div>
                            <div class="small text-muted">{{ $day['day_off']->note ?? 'Ditanda oleh Owner' }}</div>
                        @endif
                    </div>

                    <div class="text-end d-flex flex-column gap-1 align-items-end">
                        @if ($openSession)
                            <span class="badge bg-success">Bekerja</span>
                        @else
                            <span class="badge {{ $statusBadges[$day['status']][1] }}">{{ $statusBadges[$day['status']][0] }}</span>
                        @endif

                        @if ($day['is_late'])
                            <span class="badge bg-warning text-dark">Lewat</span>
                        @endif

                        @if ($day['status'] === 'present' && $day['day_off'])
                            <span class="badge bg-info text-dark">Kerja {{ $day['day_off']->typeLabel() }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                    Tiada rekod untuk bulan ini.
                </div>
            @endforelse

        </div>
    </div>
</x-layout>