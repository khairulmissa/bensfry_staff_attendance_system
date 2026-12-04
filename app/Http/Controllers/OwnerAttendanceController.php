<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use App\Services\PayService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OwnerAttendanceController extends Controller
{
    public function __construct(
        private PayService $pay,
    ) {}

    public function index(Request $request): View
    {
        $filters = $this->validateFilters($request);

        $attendances = $this->filteredQuery($filters)
            ->orderByDesc('work_date')
            ->orderByDesc('clock_in_at')
            ->paginate(20)
            ->withQueryString();

        // Jumlah untuk SEMUA rekod ikut filter (bukan page ini sahaja)
        $totalMinutes = $this->filteredQuery($filters)
            ->whereNotNull('clock_out_at')
            ->get(['clock_in_at', 'clock_out_at'])
            ->sum(fn (Attendance $attendance) => $attendance->durationInMinutes());

        return view('owner.attendances.index', [
            'attendances' => $attendances,
            'pay' => $this->pay,
            'hourlyRate' => $this->pay->hourlyRate(),
            'totalMinutes' => $totalMinutes,
            'totalPay' => $this->pay->payForMinutes($totalMinutes),
            'staffList' => User::where('role', 'staff')->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->validateFilters($request);

        $query = $this->filteredQuery($filters)
            ->orderBy('work_date')
            ->orderBy('clock_in_at');

        $filename = 'kehadiran_bensfry_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');

            // BOM: supaya Excel baca huruf khas (UTF-8) dengan betul
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Tarikh',
                'Nama Staff',
                'Username',
                'Masuk',
                'Keluar',
                'Tempoh (minit)',
                'Gaji (RM)',
                'Latitud Masuk',
                'Longitud Masuk',
                'Latitud Keluar',
                'Longitud Keluar',
            ]);

            // Simpan jumlah minit setiap staff untuk ringkasan di bawah
            $totals = [];

            foreach ($query->lazy() as $attendance) {
                $minutes = $attendance->durationInMinutes();

                $totals[$attendance->user_id] ??= [
                    'name' => $attendance->user->name,
                    'username' => $attendance->user->username,
                    'minutes' => 0,
                ];
                $totals[$attendance->user_id]['minutes'] += $minutes ?? 0;

                fputcsv($handle, [
                    $attendance->work_date->format('d/m/Y'),
                    $this->safeCsvValue($attendance->user->name),
                    $this->safeCsvValue($attendance->user->username),
                    $attendance->clock_in_at->format('H:i'),
                    $attendance->clock_out_at?->format('H:i') ?? 'Belum Clock Out',
                    $minutes ?? '',
                    $this->csvMoney($this->pay->payForMinutes($minutes)),
                    $attendance->clock_in_latitude,
                    $attendance->clock_in_longitude,
                    $attendance->clock_out_latitude ?? '',
                    $attendance->clock_out_longitude ?? '',
                ]);
            }

            // Ringkasan: jumlah jam & gaji setiap staff (tempoh ikut filter)
            if ($totals !== []) {
                fputcsv($handle, []);
                fputcsv($handle, [
                    'RINGKASAN GAJI',
                    'Kadar sejam: RM' . number_format($this->pay->hourlyRate(), 2),
                ]);

                foreach ($totals as $total) {
                    fputcsv($handle, [
                        '',
                        $this->safeCsvValue($total['name']),
                        $this->safeCsvValue($total['username']),
                        '',
                        'JUMLAH',
                        $total['minutes'],
                        $this->csvMoney($this->pay->payForMinutes($total['minutes'])),
                    ]);
                }
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'staff_id' => ['nullable', 'integer', 'exists:users,id'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);
    }

    private function filteredQuery(array $filters): Builder
    {
        return Attendance::query()
            ->with('user')
            ->when($filters['staff_id'] ?? null, fn (Builder $query, $staffId) => $query->where('user_id', $staffId))
            ->when($filters['date_from'] ?? null, fn (Builder $query, $date) => $query->whereDate('work_date', '>=', $date))
            ->when($filters['date_to'] ?? null, fn (Builder $query, $date) => $query->whereDate('work_date', '<=', $date));
    }

    private function csvMoney(?float $amount): string
    {
        return $amount === null ? '' : number_format($amount, 2, '.', '');
    }

    /**
     * Halang "CSV injection": teks yang bermula dengan = + - @ boleh
     * dijalankan sebagai formula oleh Excel. Tambah ' di depan supaya
     * ia dibaca sebagai teks biasa.
     */
    private function safeCsvValue(string $value): string
    {
        return in_array(substr($value, 0, 1), ['=', '+', '-', '@'], true)
            ? "'" . $value
            : $value;
    }
}