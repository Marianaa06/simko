
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login SIMKO</title>

    <style>
        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
            width: 100%;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body { background: #fff; color: #172b4d; }

        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        }

        .visual {
            background:
                radial-gradient(circle at 85% 15%, rgba(255,255,255,.12), transparent 30%),
                linear-gradient(145deg, #102b57, #1d4b8c);
            color: white;
            padding: 48px clamp(30px, 6vw, 90px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            min-height: 100vh;
        }

        .visual:after {
            content: "";
            position: absolute;
            width: 430px;
            height: 430px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -210px;
            bottom: -160px;
            pointer-events: none;
        }

        .logo {
            font-size: 29px;
            font-weight: 850;
            letter-spacing: 2px;
        }

        .logo span { color: #f4bd55; }

        .logo-caption {
            font-size: 10px;
            letter-spacing: 2px;
            color: #c5d5ec;
            margin-top: 7px;
        }

        .visual-content {
            max-width: 560px;
            position: relative;
            z-index: 1;
            margin: 45px 0;
        }

        .eyebrow {
            color: #f4ca79;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .visual h1 {
            font-size: clamp(36px, 4vw, 56px);
            line-height: 1.15;
            margin: 22px 0;
            color: #fff;
        }

        .visual h1 span { color: #f4bd55; }

        .visual-description {
            color: #d4e0f1;
            line-height: 1.9;
            font-size: 15px;
            max-width: 480px;
        }

        .illustration {
            margin-top: 36px;
            max-width: 480px;
            width: 100%;
            background: rgba(255,255,255,.09);
            border: 1px solid rgba(255,255,255,.15);
            border-radius: 18px;
            padding: 22px;
        }

        .illustration-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #dce8f7;
            margin-bottom: 22px;
        }

        .illustration-top strong {
            color: #f4ca79;
            letter-spacing: 1px;
        }

        .chart {
            height: 115px;
            display: flex;
            align-items: end;
            gap: 13px;
            border-bottom: 1px solid rgba(255,255,255,.25);
            padding: 0 8px;
        }

        .bar {
            flex: 1;
            min-width: 0;
            background: linear-gradient(to top, #e9ad48, #ffda91);
            border-radius: 6px 6px 0 0;
        }

        .bar:nth-child(1) { height: 38%; }
        .bar:nth-child(2) { height: 62%; }
        .bar:nth-child(3) { height: 48%; }
        .bar:nth-child(4) { height: 83%; }
        .bar:nth-child(5) { height: 67%; }
        .bar:nth-child(6) { height: 100%; }

        .chart-label {
            display: flex;
            justify-content: space-between;
            color: #c5d5ec;
            font-size: 10px;
            margin-top: 12px;
        }

        .visual-footer {
            font-size: 11px;
            color: #c5d5ec;
            position: relative;
            z-index: 1;
        }

        .form-side {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 55px clamp(25px, 7vw, 100px);
            background: #fff;
        }

        .form-card {
            width: 100%;
            max-width: 430px;
        }

        .mobile-logo { display: none; }

        .form-eyebrow {
            color: #b27b1e;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .form-card h2 {
            font-size: clamp(27px, 3vw, 36px);
            color: #172b4d;
            margin: 15px 0 10px;
            line-height: 1.2;
        }

        .subtitle {
            font-size: 14px;
            color: #8793a5;
            line-height: 1.7;
            margin-bottom: 35px;
        }

        .field { margin-bottom: 22px; }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #34445f;
            margin-bottom: 9px;
        }

        .field input {
            width: 100%;
            height: 53px;
            padding: 0 15px;
            border: 1px solid #dce2eb;
            border-radius: 10px;
            background: #fbfcfe;
            outline: none;
            font-size: 14px;
            color: #172b4d;
            transition: .2s;
        }

        .field input:focus {
            border-color: #2455a6;
            background: white;
            box-shadow: 0 0 0 4px rgba(36,85,166,.08);
        }

        .field input::placeholder { color: #aab4c3; }

        .error {
            font-size: 12px;
            color: #dc2626;
            margin-top: 6px;
        }

        .info {
            background: #eef4ff;
            border: 1px solid #d4e2fb;
            color: #2455a6;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 12px;
            line-height: 1.6;
            margin-bottom: 18px;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 4px 0 27px;
            font-size: 12px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #68768a;
        }

        .remember input { accent-color: #173b82; }

        .options a, .register a {
            color: #2455a6;
            font-weight: 700;
            text-decoration: none;
        }

        .submit {
            width: 100%;
            height: 54px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(100deg, #173b82, #2859a3);
            color: white;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(23,59,130,.17);
            transition: .2s;
        }

        .submit:hover { transform: translateY(-2px); }

        .register {
            margin-top: 27px;
            text-align: center;
            color: #8793a5;
            font-size: 13px;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 28px;
            color: #8793a5;
            font-size: 12px;
            text-decoration: none;
        }

        @media(max-width: 850px) {
            .page { grid-template-columns: 44% 56%; }
            .visual { padding: 35px 28px; }
            .form-side { padding: 35px 28px; }
            .visual h1 { font-size: 36px; }
        }

        @media(max-width: 650px) {
            .page { display: block; }

            .visual {
                display: block;
                min-height: auto;
                padding: 25px 25px 30px;
            }

            .visual-content { margin: 32px 0 0; }
            .visual h1 { font-size: 33px; }
            .visual-description { font-size: 13px; }
            .illustration { display: none; }
            .visual-footer { display: none; }

            .form-side {
                min-height: auto;
                padding: 40px 25px 55px;
            }

            .mobile-logo {
                display: block;
                color: #173b82;
                font-size: 24px;
                font-weight: 850;
                margin-bottom: 30px;
            }

            .mobile-logo span { color: #f4bd55; }
        }
    </style>
</head>

<body>
<div class="page">

    <section class="visual">
        <div>
            <div class="logo">SIMKO<span>.</span></div>
            <div class="logo-caption">SISTEM INFORMASI MANAJEMEN KEUANGAN ORGANISASI</div>
        </div>

        <div class="visual-content">
            <div class="eyebrow">WELCOME TO SIMKO</div>

            <h1>
                Kelola Keuangan.<br>
                <span>Bangun Transparansi.</span>
            </h1>

            <p class="visual-description">
                Platform pengelolaan keuangan organisasi mahasiswa
                yang membantu menciptakan pengelolaan anggaran
                lebih mudah, terstruktur, aman, dan akuntabel.
            </p>

            <div class="illustration">
                <div class="illustration-top">
                    <strong>SIMKO FINANCE</strong>
                    <span>OVERVIEW</span>
                </div>

                <div class="chart">
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                    <div class="bar"></div>
                </div>

                <div class="chart-label">
                    <span>Anggaran</span>
                    <span>Realisasi</span>
                    <span>Laporan</span>
                </div>
            </div>
        </div>

        <div class="visual-footer">
            © 2026 SIMKO — Sistem Keuangan Organisasi
        </div>
    </section>

    <main class="form-side">
        <div class="form-card">

            <div class="mobile-logo">SIMKO<span>.</span></div>

            <div class="form-eyebrow">ACCOUNT LOGIN</div>
            <h2>Selamat Datang Kembali!</h2>
            <p class="subtitle">
                Silakan masuk menggunakan akun Anda untuk melanjutkan
                ke sistem manajemen keuangan organisasi.
            </p>

            <x-auth-session-status
                class="text-center"
                :status="session('status')"
            />

            <x-passkey-verify />

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="field">
                    <label for="email">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autofocus
                        autocomplete="username"
                    >
                    @error('email')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="info">
                    Semua akun wajib menggunakan autentikasi dua faktor (authenticator).
                </div>

                <div class="options">
                    <span class="remember">Sesi berakhir otomatis setelah tidak aktif</span>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Lupa password?</a>
                    @endif
                </div>

                <button type="submit" class="submit">
                    MASUK KE SIMKO &nbsp; →
                </button>
            </form>

            <div class="register">
                Belum memiliki akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

            <a href="/" class="back">← Kembali ke halaman utama</a>
        </div>
    </main>

</div>
</body>
</html>
