<x-layout title="Profil">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

            {{-- Kad profil --}}
            <div class="profile-hero mb-3">
                <div class="avatar-initials avatar-initials--lg">{{ $user->initials() }}</div>
                <h1 class="h4 text-white mb-1">{{ $user->name }}</h1>
                <div class="small opacity-75">
                    @if ($user->isOwner())
                        Owner · BEN'S FRY
                    @else
                        {{ $user->position ?? 'Staff' }}{{ $user->staff_code ? ' · Staff ID ' . $user->staff_code : '' }}
                    @endif
                </div>
            </div>

            {{-- Statistik (staff sahaja) --}}
            @if ($summary)
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <div class="row text-center g-0">
                            <div class="col-4 border-end">
                                <div class="stat-value fs-4 text-primary">
                                    {{ $attendanceRate !== null ? $attendanceRate . '%' : '—' }}
                                </div>
                                <div class="small text-muted">Kehadiran bulan ini</div>
                            </div>
                            <div class="col-4 border-end">
                                <div class="stat-value fs-4 {{ $summary['late'] > 0 ? 'text-warning' : '' }}">{{ $summary['late'] }}</div>
                                <div class="small text-muted">Lewat bulan ini</div>
                            </div>
                            <div class="col-4">
                                <div class="stat-value fs-6 pt-1">{{ $tenure }}</div>
                                <div class="small text-muted">Bersama kami</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Maklumat peribadi --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h2 class="h6 mb-2">Maklumat Peribadi</h2>

                    <div class="detail-list">
                        @unless ($user->isOwner())
                            <div class="detail-row">
                                <span class="detail-label">Staff ID</span>
                                <span class="detail-value">{{ $user->staff_code ?? '—' }}</span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Jawatan</span>
                                <span class="detail-value">{{ $user->position ?? '—' }}</span>
                            </div>
                        @endunless
                        <div class="detail-row">
                            <span class="detail-label">No. Telefon</span>
                            <span class="detail-value">{{ $user->phone ?? '—' }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Username</span>
                            <span class="detail-value"><code>{{ $user->username }}</code></span>
                        </div>
                        @unless ($user->isOwner())
                            <div class="detail-row">
                                <span class="detail-label">Shift</span>
                                <span class="detail-value">{{ $shiftLabel }}</span>
                            </div>
                        @endunless
                        <div class="detail-row">
                            <span class="detail-label">Tarikh daftar</span>
                            <span class="detail-value">{{ $user->created_at->translatedFormat('j F Y') }}</span>
                        </div>
                    </div>

                    @unless ($user->isOwner())
                        <p class="small text-muted mt-2 mb-0">
                            <i class="bi bi-info-circle"></i> Untuk tukar maklumat ini, sila hubungi Owner.
                        </p>
                    @endunless
                </div>
            </div>

            {{-- Tukar password --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body">
                    <h2 class="h6 mb-3"><i class="bi bi-lock"></i> Tukar Password</h2>

                    <form method="POST" action="{{ route('profile.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Semasa</label>
                            <input type="password" id="current_password" name="current_password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                required autocomplete="current-password">
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                required autocomplete="new-password">
                            <div class="form-text">Sekurang-kurangnya 8 aksara.</div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Sahkan Password Baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" required autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Tukar Password</button>
                    </form>
                </div>
            </div>

            {{-- Log keluar --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100">
                    <i class="bi bi-box-arrow-right"></i> Log Keluar
                </button>
            </form>

        </div>
    </div>
</x-layout>