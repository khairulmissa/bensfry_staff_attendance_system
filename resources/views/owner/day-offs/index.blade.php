<x-layout title="Off Day / Cuti / MC">
    <h1 class="h4 mb-1">Off Day / Cuti / MC</h1>
    <p class="text-muted mb-4">Tanda hari Off Day, Cuti atau MC untuk setiap staff.</p>

    @if ($staffList->isEmpty())
        <div class="card shadow-sm border-0">
            <div class="card-body text-muted">Belum ada staff.</div>
        </div>
    @else
        {{-- Pilih staff dan bulan --}}
        <div class="card shadow-sm border-0 mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('owner.day-offs.index') }}" class="row g-2 align-items-end">
                    <div class="col-12 col-md-5">
                        <label for="staff_id" class="form-label small mb-1">Staff</label>
                        <select id="staff_id" name="staff_id" class="form-select" onchange="this.form.submit()">
                            @foreach ($staffList as $staff)
                                <option value="{{ $staff->id }}" @selected($selectedStaff?->id === $staff->id)>
                                    {{ $staff->staff_code ? $staff->staff_code . ' · ' : '' }}{{ $staff->name }}{{ $staff->is_active ? '' : ' (tidak aktif)' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="month" class="form-label small mb-1">Bulan</label>
                        <input type="month" id="month" name="month" value="{{ $month->format('Y-m') }}"
                            class="form-control" onchange="this.form.submit()">
                    </div>

                    <div class="col-12 col-md-3 d-flex gap-2">
                        <a href="{{ route('owner.day-offs.index', ['staff_id' => $selectedStaff?->id, 'month' => $month->copy()->subMonthNoOverflow()->format('Y-m')]) }}"
                            class="btn btn-outline-primary flex-fill">&larr;</a>
                        <a href="{{ route('owner.day-offs.index', ['staff_id' => $selectedStaff?->id]) }}"
                            class="btn btn-outline-primary flex-fill">Bulan Ini</a>
                        <a href="{{ route('owner.day-offs.index', ['staff_id' => $selectedStaff?->id, 'month' => $month->copy()->addMonthNoOverflow()->format('Y-m')]) }}"
                            class="btn btn-outline-primary flex-fill">&rarr;</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3">
            {{-- Kalendar --}}
            <div class="col-12 col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h2 class="h5 mb-3">{{ $selectedStaff->name }} · {{ $month->translatedFormat('F Y') }}</h2>

                        <x-attendance-calendar :days="$days" :month="$month" :editable="true" />
                    </div>
                </div>

                {{-- Ringkasan bulan --}}
                <div class="row g-2 mt-1">
                    @foreach ([
                        'present' => ['Hadir', 'text-success'],
                        'late' => ['Lewat', 'text-warning'],
                        'off_day' => ['Off Day', 'text-primary'],
                        'leave' => ['Cuti', 'text-primary'],
                        'mc' => ['MC', 'text-primary'],
                        'absent' => ['Tidak Hadir', 'text-danger'],
                    ] as $key => [$label, $color])
                        <div class="col-4 col-md-2">
                            <div class="card shadow-sm border-0 text-center py-2">
                                <div class="fs-4 fw-bold {{ $color }}">{{ $summary[$key] }}</div>
                                <div class="small text-muted">{{ $label }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Borang tanda hari --}}
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm border-0 card-accent">
                    <div class="card-body">
                        <h2 class="h5 mb-1">Tanda Hari</h2>
                        <p class="text-muted small mb-3">💡 Klik tarikh pada kalendar untuk isi tarikh secara automatik.</p>

                        <form method="POST" action="{{ route('owner.day-offs.store') }}" class="js-day-off-form">
                            @csrf
                            <input type="hidden" name="staff_id" value="{{ $selectedStaff->id }}">

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label for="date_from" class="form-label small mb-1">Dari</label>
                                    <input type="date" id="date_from" name="date_from" value="{{ old('date_from') }}"
                                        class="form-control @error('date_from') is-invalid @enderror" required>
                                </div>
                                <div class="col-6">
                                    <label for="date_to" class="form-label small mb-1">Hingga</label>
                                    <input type="date" id="date_to" name="date_to" value="{{ old('date_to') }}"
                                        class="form-control @error('date_to') is-invalid @enderror" required>
                                </div>
                                @error('date_from')
                                    <div class="col-12 text-danger small">{{ $message }}</div>
                                @enderror
                                @error('date_to')
                                    <div class="col-12 text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="type" class="form-label small mb-1">Jenis</label>
                                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="">-- Pilih --</option>
                                    @foreach (\App\Models\DayOff::TYPES as $value => $label)
                                        <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="note" class="form-label small mb-1">Catatan <span class="text-muted">(pilihan)</span></label>
                                <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="255"
                                    class="form-control" placeholder="Contoh: Balik kampung">
                            </div>

                            <button type="submit" class="btn btn-accent w-100">Simpan</button>
                        </form>

                        <p class="text-muted small mt-3 mb-0">
                            ℹ️ Kalau tarikh dah ditanda, jenisnya akan <strong>ditukar</strong>.
                            Untuk buang tanda, klik <strong>&times;</strong> pada tarikh tersebut.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-layout>