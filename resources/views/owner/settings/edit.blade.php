<x-layout title="Tetapan">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <h1 class="h4 mb-1">Tetapan</h1>
            <p class="text-muted mb-4">Waktu kerja, peraturan lewat dan kadar gaji untuk semua staff.</p>

            <div class="card shadow-sm border-0 card-accent">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('owner.settings.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label for="shift_start" class="form-label">Mula Shift</label>
                                <input type="time" id="shift_start" name="shift_start"
                                    value="{{ old('shift_start', $shiftStart) }}"
                                    class="form-control @error('shift_start') is-invalid @enderror" required>
                                @error('shift_start')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-6">
                                <label for="shift_end" class="form-label">Tamat Shift</label>
                                <input type="time" id="shift_end" name="shift_end"
                                    value="{{ old('shift_end', $shiftEnd) }}"
                                    class="form-control @error('shift_end') is-invalid @enderror" required>
                                @error('shift_end')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="late_grace_minutes" class="form-label">Tempoh Ihsan (minit)</label>
                            <input type="number" id="late_grace_minutes" name="late_grace_minutes"
                                value="{{ old('late_grace_minutes', $graceMinutes) }}"
                                class="form-control @error('late_grace_minutes') is-invalid @enderror"
                                min="0" max="120" required>
                            <div class="form-text">
                                Contoh: shift mula 2:00 PM dengan ihsan 20 minit, maka Clock In pada
                                <strong>2:20 PM atau selepasnya</strong> dikira lewat.
                            </div>
                            @error('late_grace_minutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="hourly_rate" class="form-label">Kadar Gaji Sejam (RM)</label>
                            <div class="input-group">
                                <span class="input-group-text">RM</span>
                                <input type="number" id="hourly_rate" name="hourly_rate"
                                    value="{{ old('hourly_rate', $hourlyRate) }}"
                                    class="form-control @error('hourly_rate') is-invalid @enderror"
                                    min="0" max="1000" step="0.01" inputmode="decimal" required>
                                @error('hourly_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">
                                Gaji dikira ikut minit sebenar. Contoh: kerja 8 jam 53 minit
                                dengan kadar RM9 sejam = <strong>RM79.95</strong>.
                                Kadar ini digunakan untuk <strong>semua</strong> kiraan gaji, termasuk rekod lama.
                            </div>
                        </div>

                        <div class="alert alert-info small">
                            ℹ️ Perubahan waktu shift dan tempoh ihsan hanya berkuat kuasa untuk Clock In <strong>selepas</strong> ini.
                            Status lewat dalam rekod lama tidak akan berubah.
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Simpan Tetapan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-layout>