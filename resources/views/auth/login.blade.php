<x-layout title="Log Masuk">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-6 col-lg-4">

            <div class="text-center my-4">
                <h1 class="brand-logo display-4 mb-2">
                    <span class="ben">BEN'S</span> <span class="fry">FRY</span>
                </h1>
                <p class="font-brand text-primary fs-5 mb-0">Good Food, Good Mood!</p>
                <p class="text-muted small">Sistem Kehadiran Staff</p>
            </div>

            <div class="card shadow-sm border-0 card-accent">
                <div class="card-body p-4">
                    <h2 class="h5 mb-4">Log Masuk</h2>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                class="form-control @error('username') is-invalid @enderror"
                                required autofocus autocomplete="username">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password"
                                class="form-control" required autocomplete="current-password">
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" id="remember" name="remember" class="form-check-input">
                            <label for="remember" class="form-check-label">Ingat saya</label>
                        </div>

                        <button type="submit" class="btn btn-accent btn-lg w-100">Log Masuk</button>
                    </form>
                </div>
            </div>

            <div class="checkered-strip rounded mt-4"></div>

        </div>
    </div>
</x-layout>