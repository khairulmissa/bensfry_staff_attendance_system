<x-layout title="Edit Staff">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            <a href="{{ route('owner.staff.index') }}" class="text-decoration-none small">&larr; Kembali ke senarai staff</a>
            <h1 class="h4 mt-2 mb-4">Edit Staff: {{ $staff->name }}</h1>

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('owner.staff.update', $staff) }}">
                        @csrf
                        @method('PUT')

                        <h2 class="h6 mb-3">Maklumat Staff</h2>

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Penuh</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $staff->name) }}"
                                class="form-control @error('name') is-invalid @enderror" required maxlength="100">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-12 col-sm-6">
                                <label for="staff_code" class="form-label">Staff ID</label>
                                <input type="text" id="staff_code" name="staff_code" value="{{ old('staff_code', $staff->staff_code) }}"
                                    class="form-control @error('staff_code') is-invalid @enderror" required maxlength="20"
                                    placeholder="BF-014">
                                @error('staff_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="position" class="form-label">Jawatan <span class="text-muted small">(pilihan)</span></label>
                                <input type="text" id="position" name="position" value="{{ old('position', $staff->position) }}"
                                    class="form-control @error('position') is-invalid @enderror" maxlength="50"
                                    placeholder="Kitchen Crew">
                                @error('position')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="phone" class="form-label">No. Telefon <span class="text-muted small">(pilihan)</span></label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone', $staff->phone) }}"
                                class="form-control @error('phone') is-invalid @enderror" maxlength="20"
                                placeholder="012-345 6789">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>

                        <h2 class="h6 mt-4 mb-3">Akaun Log Masuk</h2>

                        <div class="mb-4">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username', $staff->username) }}"
                                class="form-control @error('username') is-invalid @enderror" required autocomplete="off">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <h3 class="h6 mb-1">Reset Password</h3>
                        <p class="text-muted small mb-3">Biarkan kosong jika tidak mahu tukar password.</p>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Sahkan Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" autocomplete="new-password">
                        </div>

                        <hr>

                        <div class="form-check form-switch mt-4 mb-4">
                            <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" role="switch"
                                @checked(old('is_active', $staff->is_active))>
                            <label for="is_active" class="form-check-label">
                                <strong>Akaun aktif</strong>
                                <span class="d-block text-muted small">Staff yang tidak aktif tidak boleh log masuk. Rekod kehadiran mereka tetap disimpan.</span>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">Simpan Perubahan</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-layout>