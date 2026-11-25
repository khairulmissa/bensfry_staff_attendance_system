@props(['title' => null])

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>{{ $title ? $title . ' - ' : '' }}{{ config('app.name') }}</title>

    {{-- PWA: manifest, ikon dan warna tema --}}
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#1e4fa8">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="BEN'S FRY">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body @class(['has-bottom-nav' => auth()->check() && ! auth()->user()->isOwner()])>

    @auth
        @if (auth()->user()->isOwner())
            {{-- ===== Navbar OWNER (penuh) ===== --}}
            <nav class="navbar navbar-expand-lg navbar-dark navbar-bensfry">
                <div class="container">
                    <a class="navbar-brand brand-logo fs-3" href="{{ route('dashboard') }}">
                        <span class="ben">BEN'S</span> <span class="fry">FRY</span>
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                        aria-controls="mainNavbar" aria-expanded="false" aria-label="Buka menu">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="mainNavbar">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('owner.dashboard')) active @endif"
                                    href="{{ route('owner.dashboard') }}">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('owner.attendances.*')) active @endif"
                                    href="{{ route('owner.attendances.index') }}">Rekod Kehadiran</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('owner.day-offs.*')) active @endif"
                                    href="{{ route('owner.day-offs.index') }}">Off Day</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('owner.reports.*')) active @endif"
                                    href="{{ route('owner.reports.index') }}">Laporan</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('owner.staff.*')) active @endif"
                                    href="{{ route('owner.staff.index') }}">Staff</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link @if (request()->routeIs('owner.settings.*')) active @endif"
                                    href="{{ route('owner.settings.edit') }}">Tetapan</a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center gap-3">
                            <a href="{{ route('profile.show') }}"
                                class="navbar-text text-white text-decoration-none @if (request()->routeIs('profile.*')) fw-bold @endif"
                                title="Profil saya">
                                <i class="bi bi-person-circle"></i>
                                {{ auth()->user()->name }}
                                <span class="badge bg-light text-primary text-uppercase">{{ auth()->user()->role }}</span>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Log Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        @else
            {{-- ===== Navbar STAFF (ringkas) ===== --}}
            <nav class="navbar navbar-dark navbar-bensfry">
                <div class="container">
                    <a class="navbar-brand brand-logo fs-3" href="{{ route('staff.dashboard') }}">
                        <span class="ben">BEN'S</span> <span class="fry">FRY</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm" title="Log Keluar">
                            <i class="bi bi-box-arrow-right"></i> Log Keluar
                        </button>
                    </form>
                </div>
            </nav>
        @endif

        <div class="checkered-strip"></div>
    @endauth

    <main class="container py-4">
        @if (session('success'))
            <x-alert type="success">{{ session('success') }}</x-alert>
        @endif

        @if (session('error'))
            <x-alert type="danger">{{ session('error') }}</x-alert>
        @endif

        {{ $slot }}
    </main>

    @auth
        @unless (auth()->user()->isOwner())
            {{-- ===== Bottom navigation STAFF ===== --}}
            <nav class="bottom-nav" aria-label="Navigasi utama">
                <a href="{{ route('staff.dashboard') }}" @class(['active' => request()->routeIs('staff.dashboard')])>
                    <i class="bi bi-house-door{{ request()->routeIs('staff.dashboard') ? '-fill' : '' }}"></i>
                    Utama
                </a>
                <a href="{{ route('staff.history') }}" @class(['active' => request()->routeIs('staff.history')])>
                    <i class="bi bi-calendar3"></i>
                    Sejarah
                </a>
                <a href="{{ route('profile.show') }}" @class(['active' => request()->routeIs('profile.*')])>
                    <i class="bi bi-person{{ request()->routeIs('profile.*') ? '-fill' : '' }}"></i>
                    Profil
                </a>
            </nav>
        @endunless
    @endauth

</body>
</html>