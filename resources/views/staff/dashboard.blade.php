<x-layout title="Utama">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            {{-- Kad salam --}}
            <div class="staff-hero d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="small opacity-75">{{ $greeting }},</div>
                    <div class="h4 mb-1 text-white">{{ $user->name }}</div>
                    <div class="small opacity-75">
                        {{ now()->translatedFormat('l, j F Y') }}{{ $user->position ? ' · ' . $user->position : '' }}
                    </div>
                </div>
                <div class="avatar-initials">{{ $user->initials() }}</div>
            </div>

            {{-- Notis Off Day / Cuti / MC hari ini --}}
            @if ($todayDayOff)
                <div class="alert alert-info small">
                    <i class="bi bi-info-circle"></i>
                    Hari ini ditanda sebagai <strong>{{ $todayDayOff->typeLabel() }}</strong> oleh Owner.
                    Anda masih boleh Clock In jika diminta bekerja.
                </div>
            @endif

            {{-- Error lokasi daripada validation --}}
            @error('latitude')
                <x-alert type="danger">{{ $message }}</x-alert>
            @enderror

            {{-- Kad jam + butang Clock In / Out --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body text-center py-4">
                    <div class="text-muted small mb-1">Masa sekarang</div>
                    <div class="live-clock js-live-clock">{{ now()->format('g:i A') }}</div>
                    <div class="text-muted small mt-2">Shift: {{ $shiftLabel }}</div>

                    @if ($canClockOut)
                        <form method="POST" action="{{ route('staff.clock-out') }}" class="js-location-form"
                            data-confirm="Anda pasti mahu Clock Out sekarang?">
                            @csrf
                            <input type="hidden" name="latitude">
                            <input type="hidden" name="longitude">
                            <input type="hidden" name="accuracy">
                            <button type="submit" class="clock-button clock-button--out">
                                <i class="bi bi-box-arrow-right"></i><span>Clock Out</span>
                            </button>
                        </form>
                        <div class="text-muted small">
                            Clock In pada {{ $openSession->clock_in_at->format('g:i A') }} · Tekan untuk tamat sesi
                        </div>
                    @elseif ($canClockIn)
                        <form method="POST" action="{{ route('staff.clock-in') }}" class="js-location-form">
                            @csrf
                            <input type="hidden" name="latitude">
                            <input type="hidden" name="longitude">
                            <input type="hidden" name="accuracy">
                            <button type="submit" class="clock-button clock-button--in">
                                <i class="bi bi-box-arrow-in-right"></i><span>Clock In</span>
                            </button>
                        </form>
                        <div class="text-muted small">
                            Sesi {{ $sessions->count() + 1 }} / {{ \App\Models\Attendance::MAX_SESSIONS_PER_DAY }}
                        </div>
                    @else
                        <button type="button" class="clock-button" disabled>
                            <i class="bi bi-check2-circle"></i><span>Selesai</span>
                        </button>
                        <div class="text-muted small">Anda dah lengkapkan semua sesi hari ini. Jumpa esok! 👋</div>
                    @endif
                </div>
            </div>

            {{-- Ringkasan hari ini --}}
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="h6 mb-0">Kehadiran Hari Ini</h2>
                <span class="badge bg-{{ $status['color'] }}">{{ $status['label'] }}</span>
            </div>

            <div class="row g-2 mb-3">
                <div class="col-4">
                    <div class="stat-tile shadow-sm">
                        <div class="stat-label">Masuk</div>
                        <div class="stat-value">{{ $sessions->first()?->clock_in_at->format('g:i A') ?? '—' }}</div>
                        @if ($sessions->first()?->is_late)
                            <span class="badge bg-warning text-dark">Lewat {{ $sessions->first()->late_minutes }} min</span>
                        @endif
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-tile shadow-sm">
                        <div class="stat-label">Keluar</div>
                        <div class="stat-value">
                            {{ $openSession ? '—' : ($sessions->last()?->clock_out_at?->format('g:i A') ?? '—') }}
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="stat-tile shadow-sm">
                        <div class="stat-label">Jumlah</div>
                        <div class="stat-value text-primary">
                            {{ intdiv($workedMinutes, 60) }}j {{ $workedMinutes % 60 }}m
                        </div>
                    </div>
                </div>
            </div>

            {{-- Senarai sesi hari ini --}}
            @if ($sessions->isNotEmpty())
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h2 class="h6 mb-2">Sesi Hari Ini</h2>

                        @foreach ($sessions as $session)
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span class="fw-semibold">
                                    Sesi {{ $loop->iteration }}
                                    @if ($session->is_late)
                                        <span class="badge bg-warning text-dark">Lewat {{ $session->late_minutes }} min</span>
                                    @endif
                                </span>
                                <span class="small">
                                    {{ $session->clock_in_at->format('g:i A') }}
                                    &rarr;
                                    {{ $session->clock_out_at?->format('g:i A') ?? 'Sedang bekerja' }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-layout>