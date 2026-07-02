<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pengaduan Masyarakat')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --pm-hijau: #1a6b3a;
            --pm-hijau-muda: #28a45a;
            --pm-bg: #f0f4f1;
        }
        body { background-color: var(--pm-bg); font-family: 'Segoe UI', sans-serif; background-image: url('{{ asset('storage/img/sawah2.jpg') }}'); background-size: cover; background-position: center; background-attachment: fixed; }
        .navbar-pm { background-color: var(--pm-hijau); }
        .navbar-pm .navbar-brand, .navbar-pm .nav-link { color: #fff !important; }
        .navbar-pm .nav-link:hover { color: #c8f0d8 !important; }
        .btn-pm { background-color: var(--pm-hijau); color: #fff; border: none; }
        .btn-pm:hover { background-color: var(--pm-hijau-muda); color: #fff; }
        .badge-menunggu { background-color: #dc3545; }
        .badge-proses   { background-color: #fd7e14; }
        .badge-selesai  { background-color: #198754; }
        footer { background-color: var(--pm-hijau); color: #fff; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,.08); border-radius: 12px; }
        .table th { background-color: var(--pm-hijau); color: #fff; }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-pm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <i class="bi bi-megaphone-fill me-2"></i>Pengaduan Masyarakat
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navMenu">
            <ul class="navbar-nav align-items-center gap-2">
                @auth
                    {{-- Link dashboard sesuai role --}}
                    @if(auth()->user()->role === 'petugas')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('petugas.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('petugas.masyarakat') }}">
                                <i class="bi bi-people"></i> Akun Masyarakat
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('masyarakat.dashboard') }}">
                                <i class="bi bi-house"></i> Dashboard
                            </a>
                        </li>
                    @endif

                    {{-- Dropdown user --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->nama }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <span class="dropdown-item-text text-muted small">
                                    Role: {{ ucfirst(auth()->user()->role) }}
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Daftar</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

{{-- FLASH MESSAGES --}}
@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif
@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
@endif

{{-- KONTEN UTAMA --}}
<main class="flex-grow-1 py-4">
    <div class="container">
        @yield('content')
    </div>
</main>

{{-- FOOTER --}}
<footer class="py-3 mt-auto text-center small">
    &copy; {{ date('Y') }} Pengaduan Masyarakat
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
