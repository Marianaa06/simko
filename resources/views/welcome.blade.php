
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMKO | Manajemen Keuangan Organisasi</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f5f7fc;
            color: #172554;
        }

        a {
            text-decoration: none;
        }

        .navbar {
            width: 100%;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            color: #173b82;
            letter-spacing: 1px;
        }

        .logo span {
            color: #f3a712;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .btn {
            display: inline-block;
            padding: 12px 23px;
            border-radius: 9px;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-login {
            color: #173b82;
            border: 1px solid #173b82;
        }

        .btn-login:hover {
            background: #eef3ff;
        }

        .btn-register, .btn-primary {
            background: #173b82;
            color: white;
        }

        .btn-register:hover, .btn-primary:hover {
            background: #102c63;
            transform: translateY(-2px);
        }

        .hero {
            max-width: 1200px;
            margin: auto;
            padding: 90px 30px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 65px;
        }

        .tagline {
            display: inline-block;
            background: #e6edff;
            color: #173b82;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
        }

        h1 {
            margin-top: 25px;
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.15;
            color: #172554;
        }

        h1 span {
            color: #2455a6;
        }

        .description {
            margin-top: 22px;
            max-width: 520px;
            color: #64748b;
            font-size: 17px;
            line-height: 1.8;
        }

        .hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 32px;
        }

        .illustration {
            background: linear-gradient(145deg, #173b82, #2861b5);
            color: white;
            border-radius: 25px;
            padding: 42px;
            box-shadow: 0 20px 45px rgba(23, 59, 130, 0.2);
        }

        .illustration-icon {
            font-size: 55px;
        }

        .illustration h2 {
            font-size: 29px;
            margin-top: 20px;
        }

        .illustration p {
            color: #dbeafe;
            line-height: 1.7;
            margin-top: 12px;
        }

        .features {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 13px;
            margin-top: 28px;
        }

        .feature {
            padding: 17px;
            border: 1px solid rgba(255,255,255,0.17);
            background: rgba(255,255,255,0.1);
            border-radius: 13px;
            font-weight: 600;
        }

        .feature span {
            display: block;
            font-size: 25px;
            margin-bottom: 8px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px 18px;
            margin-top: 10px;
        }

        .footer-links a {
            color: #64748b;
            font-weight: 600;
            text-decoration: none;
        }

        .footer-links a:hover { color: #2455a6; }

        @media (max-width: 800px) {
            .hero {
                grid-template-columns: 1fr;
                padding-top: 55px;
                gap: 40px;
            }

            .navbar {
                padding: 18px 5%;
            }

            .illustration {
                padding: 30px;
            }
        }

        @media (max-width: 450px) {
            .logo {
                font-size: 22px;
            }

            .nav-buttons {
                gap: 7px;
            }

            .btn {
                padding: 10px 13px;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
    <header class="navbar">
        <a href="/" class="logo">SIMKO<span>.</span></a>

        <nav class="nav-buttons">
            <a href="{{ route('login') }}" class="btn btn-login">Login</a>
            <a href="{{ route('register') }}" class="btn btn-register">Register</a>
        </nav>
    </header>

    <main class="hero">
        <section>
            <span class="tagline">SISTEM KEUANGAN ORGANISASI</span>

            <h1>
                Selamat Datang di
                <span>SIMKO</span>
            </h1>

            <p class="description">
                Platform pengelolaan keuangan organisasi mahasiswa
                yang membantu menciptakan pengelolaan anggaran
                lebih mudah, transparan, terstruktur, dan akuntabel.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn btn-primary">
                    Masuk ke SIMKO <i class="fas fa-arrow-right"></i>
                </a>

                <a href="{{ route('register') }}" class="btn btn-login">
                    Buat Akun
                </a>
            </div>
        </section>

        <section class="illustration">
            <div class="illustration-icon"><i class="fas fa-chart-pie"></i></div>
            <h2>Keuangan Lebih Terorganisir</h2>

            <p>
                Kelola anggaran, pengajuan dana, pencairan,
                realisasi kegiatan, dan laporan keuangan
                organisasi dalam satu platform.
            </p>

            <div class="features">
                <div class="feature"><span><i class="fas fa-money-bill-wave"></i></span>Anggaran</div>
                <div class="feature"><span><i class="fas fa-pen-to-square"></i></span>Pengajuan Dana</div>
                <div class="feature"><span><i class="fas fa-chart-line"></i></span>Laporan</div>
                <div class="feature"><span><i class="fas fa-lock"></i></span>Keamanan</div>
            </div>
        </section>
    </main>

    <footer>
        © 2026 SIMKO — Sistem Informasi Manajemen Keuangan Organisasi
        <div class="footer-links">
            <a href="{{ route('legal.terms-of-service') }}">Syarat Layanan</a>
            <a href="{{ route('legal.terms-and-conditions') }}">Syarat &amp; Ketentuan</a>
            <a href="{{ route('legal.privacy-policy') }}">Kebijakan Privasi</a>
        </div>
    </footer>
</body>
</html>
