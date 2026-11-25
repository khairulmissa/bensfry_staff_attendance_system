<x-layout title="Dashboard Owner">
    <h1 class="h4 mb-1">Dashboard Owner</h1>
    <p class="text-muted mb-4">Ringkasan kehadiran untuk {{ now()->format('d/m/Y') }}</p>

    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Staff Aktif</p>
                    <p class="display-6 fw-bold mb-0">{{ $activeStaffCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Hadir Hari Ini</p>
                    <p class="display-6 fw-bold text-success mb-0">{{ $presentTodayCount }}</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Sedang Bekerja</p>
                    <p class="display-6 fw-bold text-primary mb-0">{{ $workingNowCount }}</p>
                </div>
            </div>
        </div>
    </div>
</x-layout>