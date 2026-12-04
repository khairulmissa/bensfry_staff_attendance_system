<x-layout title="Rekod Kehadiran">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">Rekod Kehadiran</h1>
            <p class="text-muted mb-0">Semua rekod Clock In dan Clock Out staff.</p>
        </div>
        <a href="{{ route('owner.attendances.export', request()->query()) }}" class="btn btn-success">
            Export CSV
        </a>
    </div>

    {{-- Borang filter --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('owner.attendances.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="staff_id" class="form-label small mb-1">Staff</label>
                    <select id="staff_id" name="staff_id" class="form-select">
                        <option value="">Semua staff</option>
                        @foreach ($staffList as $staff)
                            <option value="{{ $staff->id }}" @selected(($filters['staff_id'] ?? null) == $staff->id)>
                                {{ $staff->name }}{{ $staff->is_active ? '' : ' (tidak aktif)' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-md-3">
                    <label for="date_from" class="form-label small mb-1">Dari</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}"
                        class="form-control @error('date_from') is-invalid @enderror">
                </div>

                <div class="col-6 col-md-3">
                    <label for="date_to" class="form-label small mb-1">Hingga</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}"
                        class="form-control @error('date_to') is-invalid @enderror">
                </div>

                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-danger flex-fill">Tapis</button>
                    <a href="{{ route('owner.attendances.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>

                @if ($errors->any())
                    <div class="col-12">
                        <div class="text-danger small">{{ $errors->first() }}</div>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Jadual rekod --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if ($attendances->isEmpty())
                <p class="text-muted mb-0">Tiada rekod untuk filter ini.</p>
            @else
                <div class="d-flex flex-wrap gap-3 mb-3">
                    <div class="border rounded px-3 py-2">
                        <div class="small text-muted">Jumlah Rekod</div>
                        <div class="fw-bold">{{ $attendances->total() }}</div>
                    </div>
                    <div class="border rounded px-3 py-2">
                        <div class="small text-muted">Jumlah Jam</div>
                        <div class="fw-bold">{{ \App\Models\Attendance::formatMinutes($totalMinutes) }}</div>
                    </div>
                    <div class="border rounded px-3 py-2">
                        <div class="small text-muted">Jumlah Gaji</div>
                        <div class="fw-bold text-success">{{ \App\Services\PayService::formatRm($totalPay) }}</div>
                    </div>
                </div>
                <p class="text-muted small mb-2">
                    Kadar: RM{{ number_format($hourlyRate, 2) }} sejam.
                    Jumlah di atas ikut filter yang dipilih (semua page). Sesi yang belum Clock Out tidak dikira.
                </p>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Tarikh</th>
                                <th>Staff</th>
                                <th>Masuk</th>
                                <th>Keluar</th>
                                <th>Tempoh</th>
                                <th>Gaji</th>
                                <th>Lokasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attendances as $attendance)
                                <tr>
                                    <td class="text-nowrap">{{ $attendance->work_date->format('d/m/Y') }}</td>
                                    <td>{{ $attendance->user->name }}</td>
                                                                        <td class="text-nowrap">
                                        {{ $attendance->clock_in_at->format('h:i A') }}
                                        @if ($attendance->is_late)
                                            <span class="badge bg-warning text-dark">Lewat {{ $attendance->late_minutes }} min</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if ($attendance->clock_out_at)
                                            {{ $attendance->clock_out_at->format('h:i A') }}
                                        @else
                                            <span class="badge bg-success">Sedang bekerja</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">{{ $attendance->durationLabel() }}</td>
                                    <td class="text-nowrap fw-semibold">
                                        {{ \App\Services\PayService::formatRm($pay->payForMinutes($attendance->durationInMinutes())) }}
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="https://www.google.com/maps?q={{ $attendance->clock_in_latitude }},{{ $attendance->clock_in_longitude }}"
                                            target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">Masuk</a>
                                        @if ($attendance->clock_out_latitude)
                                            <a href="https://www.google.com/maps?q={{ $attendance->clock_out_latitude }},{{ $attendance->clock_out_longitude }}"
                                                target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">Keluar</a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-3">
        {{ $attendances->links() }}
    </div>
</x-layout>