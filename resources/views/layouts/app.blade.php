<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Pasien - Konsultasi Kebidanan Online')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap & Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #fff5f7;
            font-family: 'Poppins', sans-serif;
        }

        /* === NAVBAR === */
        .navbar {
            background: linear-gradient(135deg, #e83e8c, #ad1457);
            box-shadow: 0 4px 10px rgba(173, 20, 87, 0.3);
            position: relative;
            z-index: 10;
        }

        .navbar-brand {
            font-weight: 700;
            display: flex;
            align-items: center;
            font-size: 1.3rem;
        }

        .navbar-brand i {
            font-size: 1.6rem;
            margin-right: 10px;
            color: #fff;
        }

        .navbar-nav .nav-link {
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
            transform: translateY(-1px);
        }

        /* Wave bawah navbar */
        .navbar-wave {
            position: relative;
            width: 100%;
            height: 60px;
            margin-top: -10px;
            background: url('https://svgshare.com/i/14mP.svg') no-repeat center bottom;
            background-size: cover;
        }

        /* === SIDEBAR === */
        .sidebar {
            background: white;
            border-right: 1px solid #eee;
            min-height: 100vh;
            padding-top: 30px;
        }

        .sidebar a {
            display: block;
            color: #ad1457;
            font-weight: 500;
            text-decoration: none;
            padding: 12px 25px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #ffe4ef;
            border-left: 4px solid #e83e8c;
            color: #e83e8c;
        }

        /* === DASHBOARD === */
        .dashboard-content {
            padding: 30px;
            background: #fff5f7;
        }

        .dashboard-content h2 {
            font-weight: 600;
            color: #ad1457;
            margin-bottom: 25px;
        }

        /* === HERO SECTION === */
        .hero-section {
            background: linear-gradient(to right, #e83e8c, #ad1457);
            color: white;
            padding: 100px 0 120px 0;
            text-align: center;
            position: relative;
        }

        .hero-section::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background: url('https://svgshare.com/i/14n3.svg') no-repeat center bottom;
            background-size: cover;
        }

        footer {
            background: #ad1457;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: auto;
        }

        @media (max-width: 992px) {
            .sidebar {
                min-height: auto;
                border-right: none;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/dashboard') }}">
            <i class="bi bi-heart-pulse-fill"></i> Konsultasi Bidan
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link text-white" href="{{ url('/dashboard') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Layanan</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Artikel</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Tentang Kami</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="#">Hubungi</a></li>
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item">
                        <span class="nav-link text-white">{{ Auth::user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-light ms-2">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<div class="navbar-wave"></div>

{{-- === Jika User Login === --}}
@auth
<div class="container-fluid">
    <div class="row">
        {{-- Sidebar --}}
        <div class="col-lg-3 col-md-4 sidebar">
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door me-2"></i> Beranda
            </a>
            <a href="{{ route('konsultasi.index') }}" class="{{ request()->is('konsultasi*') ? 'active' : '' }}">
                <i class="bi bi-chat-dots me-2"></i> Konsultasi
            </a>
            <a href="{{ url('/reservasi') }}" class="{{ request()->is('reservasi*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check me-2"></i> Jadwal & Reservasi
            </a>
            <a href="{{ route('edukasi.index') }}" class="{{ request()->is('edukasi*') ? 'active' : '' }}">
                <i class="bi bi-book me-2"></i> Edukasi Ibu & Anak
            </a>
            <a href="{{ route('profil.index') }}" class="{{ request()->is('profil*') ? 'active' : '' }}">
                <i class="bi bi-person-circle me-2"></i> Profil Saya
            </a>
            <a href="{{ url('/riwayat') }}" class="{{ request()->is('riwayat*') ? 'active' : '' }}">
                <i class="bi bi-clipboard2-heart me-2"></i> Riwayat Pemeriksaan
            </a>
            <a href="{{ route('pembayaran.index') }}" class="{{ request()->is('pembayaran') ? 'active' : '' }}">
                <i class="bi bi-wallet2 me-2"></i> Pembayaran & Paket
            </a>
            <a href="{{ route('bantuan.index') }}" class="{{ request()->is('bantuan') ? 'active' : '' }}">
                <i class="bi bi-question-circle me-2"></i> Bantuan
            </a>
        </div>

        {{-- Konten Utama --}}
        <div class="col-lg-9 col-md-8 dashboard-content">
            @yield('content')
        </div>
    </div>
</div>

{{-- === Jika Belum Login === --}}
@else
<section class="hero-section">
    <div class="container">
        <h1 class="animate__animated animate__fadeInDown">Konsultasi Kebidanan Online</h1>
        <p class="lead animate__animated animate__fadeInUp">
            Konsultasikan kesehatan ibu dan buah hati Anda bersama bidan profesional, kapan saja dan di mana saja.
        </p>
        <div class="mt-4">
            <a href="{{ route('login') }}" class="btn btn-light me-2">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-light">
                <i class="bi bi-person-plus me-2"></i> Daftar Sekarang
            </a>
        </div>
    </div>
</section>
@endauth

<footer>
    <p>&copy; {{ date('Y') }} Konsultasi Kebidanan Online. Semua Hak Dilindungi.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
