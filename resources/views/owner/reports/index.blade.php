<x-layout title="Laporan Bulanan">
    <h1 class="h4 mb-1">Laporan Bulanan</h1>
    <p class="text-muted mb-4">Ringkasan kehadiran semua staff untuk {{ $month->translatedFormat('F Y') }}.</p>

    {{-- Pilih bulan --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('owner.reports.index') }}" class="row g-2 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="month" class="form-label small mb-1">Bulan</label>
                    <input type="month" id="month" name="month" value="{{ $month->format('Y-m') }}"
                        class="form-control" onchange="this.form.submit()">
                </div>

                <div class="col-12 col-md-4 d-flex gap-2">
                    <a href="{{ route('owner.reports.index', ['month' => $month->copy()->subMonthNoOverflow()->format('Y-m')]) }}"
                        class="btn btn-outline-primary flex-fill">&larr; Bulan Lepas</a>
                    <a href="{{ route('owner.reports.index') }}" class="btn btn-outline-primary flex-fill">Bulan Ini</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Jadual laporan --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            @if ($rows->isEmpty())
                <p class="text-muted mb-0">Tiada staff untuk dipaparkan.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Staff</th>
                                <th class="text-center">Hadir</th>
                                <th class="text-center">Lewat</th>
                                <th class="text-center">Off Day</th>
                                <th class="text-center">Cuti</th>
                                <th class="text-center">MC</th>
                                <th class="text-center">Tidak Hadir</th>
                                <th>Jumlah Jam</th>
                                <th>Jumlah Gaji</th>
                                <th class="text-center">Belum Clock Out</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $row)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $row['staff']->name }}</div>
                                        <div class="small text-muted">
                                            {{ $row['staff']->staff_code ?? '-' }}
                                            @unless ($row['staff']->is_active)
                                                <span class="badge bg-secondary">Tidak aktif</span>
                                            @endunless
                                        </div>
                                    </td>
                                    <td class="text-center fw-bold text-success">{{ $row['present'] }}</td>
                                    <td class="text-center">
                                        @if ($row['late'] > 0)
                                            <span class="badge bg-warning text-dark">{{ $row['late'] }}</span>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $row['off_day'] }}</td>
                                    <td class="text-center">{{ $row['leave'] }}</td>
                                    <td class="text-center">{{ $row['mc'] }}</td>
                                    <td class="text-center">
                                        @if ($row['absent'] > 0)
                                            <span class="badge bg-danger">{{ $row['absent'] }}</span>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td class="text-nowrap">{{ \App\Models\Attendance::formatMinutes($row['total_minutes']) }}</td>
                                    <td class="text-nowrap fw-semibold text-success">{{ \App\Services\PayService::formatRm($pay->payForMinutes($row['total_minutes'])) }}</td>
                                    <td class="text-center">
                                        @if ($row['open_sessions'] > 0)
                                            <span class="badge bg-warning text-dark">{{ $row['open_sessions'] }}</span>
                                        @else
                                            0
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('owner.day-offs.index', ['staff_id' => $row['staff']->id, 'month' => $month->format('Y-m')]) }}"
                                            class="btn btn-sm btn-outline-primary">Kalendar</a>
                                        <a href="{{ route('owner.attendances.index', [
                                            'staff_id' => $row['staff']->id,
                                            'date_from' => $month->copy()->startOfMonth()->toDateString(),
                                            'date_to' => $month->copy()->endOfMonth()->toDateString(),
                                        ]) }}" class="btn btn-sm btn-outline-secondary">Rekod</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td>Jumlah</td>
                                <td class="text-center">{{ $totals['present'] }}</td>
                                <td class="text-center">{{ $totals['late'] }}</td>
                                <td class="text-center">{{ $totals['off_day'] }}</td>
                                <td class="text-center">{{ $totals['leave'] }}</td>
                                <td class="text-center">{{ $totals['mc'] }}</td>
                                <td class="text-center">{{ $totals['absent'] }}</td>
                                <td class="text-nowrap">{{ \App\Models\Attendance::formatMinutes($totals['total_minutes']) }}</td>
                                <td class="text-nowrap">{{ \App\Services\PayService::formatRm($pay->payForMinutes($totals['total_minutes'])) }}</td>
                                <td class="text-center">{{ $totals['open_sessions'] }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="text-muted small mt-3">
                    <p class="mb-1">ℹ️ <strong>Tidak Hadir</strong> = hari yang sudah lepas, tiada Clock In, dan tiada tanda Off Day / Cuti / MC.</p>
                    <p class="mb-1">ℹ️ Sesi yang <strong>belum Clock Out</strong> tidak dikira dalam jumlah jam dan gaji.</p>
                    <p class="mb-0">ℹ️ <strong>Jumlah Gaji</strong> = jumlah jam &times; RM{{ number_format($hourlyRate, 2) }} sejam (tukar kadar di page Tetapan).</p>
                </div>
            @endif
        </div>
    </div>
</x-layout>