<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Kebidanan - Samara Midwife Center</title>

    <!-- Google Font & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #e91e63;
            --accent-color: #f06292;
            --light-bg: #fff6fa;
            --card-bg: #ffffff;
            --dark-text: #3a3a3a;
            --muted: #757575;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-text);
            line-height: 1.6;
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* Navbar */
        header {
            background: #fff;
            position: sticky;
            top: 0;
            z-index: 50;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .navbar {
            display:flex;
            align-items:center;
            justify-content:space-between;
            padding:14px 0;
        }
        .brand { display:flex; align-items:center; gap:12px; }
        .logo {
            width:44px; height:44px;
            border-radius:8px;
            background:linear-gradient(135deg,var(--primary-color),var(--accent-color));
            display:flex; align-items:center; justify-content:center;
            color:#fff; font-weight:700; font-size:20px;
        }
        .brand h1 { font-size:18px; color:var(--primary-color); font-weight:700; }

        .nav-links { list-style:none; display:flex; gap:18px; align-items:center; }
        .nav-links a { color:var(--dark-text); font-weight:500; text-decoration:none; transition:0.3s; }
        .nav-links a:hover { color:var(--primary-color); }

        .btn {
            padding:10px 18px; border-radius:8px; font-weight:600;
            border:none; cursor:pointer; text-decoration:none;
            display:inline-block; transition: all 0.3s ease;
        }
        .btn-primary { background:var(--primary-color); color:#fff; }
        .btn-outline { background:transparent; border:1.5px solid var(--primary-color); color:var(--primary-color); }
        .btn-primary:hover { background:var(--accent-color); }
        .btn-outline:hover { background:var(--primary-color); color:#fff; }

        /* Hero */
        .hero {
            background: linear-gradient(to right, rgba(233,30,99,0.05), rgba(240,98,146,0.1));
            padding: 80px 0;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 420px;
            gap: 40px;
            align-items: center;
        }

        .hero h2 { font-size: 36px; margin-bottom: 12px; color: var(--primary-color); font-weight: 700; }
        .hero p { margin-bottom: 22px; color: var(--muted); }
        .hero .actions { display: flex; gap: 12px; margin-bottom: 25px; }

        .hero-card {
            background: var(--card-bg);
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.06);
        }

        .hero-info-grid {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .doctor-preview { display: flex; gap: 12px; align-items: center; }
        .avatar {
            width: 64px; height: 64px;
            border-radius: 50%;
            background: #ffe6f0;
            display: flex; align-items:center; justify-content:center;
            font-weight: 700; color: var(--primary-color);
        }

        /* Photo */
        .photo-section { display: flex; justify-content:center; }
        .photo-wrapper {
            width: 380px; height: 380px;
            border-radius: 50%;
            overflow: hidden;
            border: 6px solid var(--primary-color);
            box-shadow: 0 8px 30px rgba(233, 30, 99, 0.4);
            transition: .5s ease;
        }
        .photo-wrapper:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 40px rgba(240, 98, 146, 0.6);
        }
        .photo-wrapper img { width:100%; height:100%; object-fit:cover; }

        /* Footer */
        footer {
            background: #880e4f;
            color: #ffdce5;
            padding: 30px 20px;
            margin-top: 60px;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            align-items: center;
        }
        .social a { color: #ffdce5; margin-right: 10px; text-decoration: none; }

        /* Responsive */
        @media (max-width: 900px) {
            .hero-grid { grid-template-columns: 1fr; text-align:center; }
            .photo-wrapper { width: 280px; height: 280px; margin:20px auto 0; }
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <header>
        <nav class="navbar container">
            <div class="brand">
                <div class="logo">SM</div>
                <h1>Samara Midwife Center</h1>
            </div>

            <ul class="nav-links">
                <li><a href="{{ url('/') }}">Beranda</a></li>
                <li><a href="{{ url('/layanan') }}">Layanan</a></li>
                <li><a href="{{ url('/bidan') }}">Bidan</a></li>
                <li><a href="{{ url('/artikel') }}">Artikel</a></li>
                <li><a href="{{ url('/kontak') }}">Kontak</a></li>
            </ul>

            <div class="actions">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    @endif
                @else
                    <a href="{{ url('/dashboard') }}" class="btn btn-outline">
                        <i class="fas fa-user"></i> {{ Auth::user()->name }}
                    </a>
                @endguest
            </div>
        </nav>
    </header>

    <!-- Hero -->
    <section class="hero">
        <div class="container">
            <div class="hero-grid">
                <div>
                    <h2>Konsultasi Kebidanan Online & Offline — Aman dan Profesional</h2>
                    <p>Temukan bidan terpercaya untuk mendampingi kesehatan ibu hamil, bayi, dan keluarga Anda dengan penuh kasih dan keahlian.</p>

                    <div class="actions">
                        <a href="{{ url('/konsultasi') }}" class="btn btn-primary">Mulai Konsultasi</a>
                    </div>

                    <div class="hero-info-grid">
                        <div class="hero-card">
                            <div style="font-size:13px; color:var(--muted); margin-bottom:8px;">Bidan Online Sekarang</div>
                            <div class="doctor-preview">
                                <div class="avatar">SR</div>
                                <div>
                                    <div style="font-weight:700;">Bidan Samara, Amd.Keb</div>
                                    <div style="font-size:13px; color:var(--muted);">Tersedia 09:00 - 16:00</div>
                                </div>
                            </div>
                        </div>

                        <div class="hero-card">
                            <div style="font-size:13px; color:var(--muted); margin-bottom:8px;">Layanan Cepat</div>
                            <div style="font-weight:700;">Konsultasi • Pemeriksaan • Edukasi Ibu & Anak</div>
                        </div>
                    </div>
                </div>

                <!-- Foto -->
                <div class="photo-section">
                    <div class="photo-wrapper">
                        <img src="{{ asset('images/ara.jpg') }}" alt="Foto Bidan Samara">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container footer-grid">
            <div>
                <h3 style="margin:0 0 8px; color:#fff;">Samara Midwife Center</h3>
                <p style="margin:0; color:#ffdce5;">Platform konsultasi kebidanan yang mendukung kesehatan ibu, bayi, dan keluarga Anda.</p>
            </div>
            <div style="text-align:right;">
                <div class="social">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>

                <iframe
                src="https://maps.google.com/maps?q=jalan%20mustafa%20sari%20pekanbaru&t=&z=15&ie=UTF8&iwloc=&output=embed"
                width="100%" height="180" style="border-radius:12px; margin-top:10px;">
            </iframe>
     
                <div style="margin-top:10px; font-size:13px; color:#ffbcd0;">&copy; {{ date('Y') }} Samara Midwife Center • Semua hak dilindungi</div>
            </div>
        </div>
    </footer>
</body>
</html>
