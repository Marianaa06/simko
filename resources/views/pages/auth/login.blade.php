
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

        .password-wrap { position: relative; }

        .password-wrap input { padding-right: 52px; }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 6px;
            transform: translateY(-50%);
            width: 42px;
            height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #7a879a;
            cursor: pointer;
            transition: .2s;
        }

        .toggle-password:hover {
            color: #2455a6;
            background: #eef4ff;
        }

        .toggle-password:focus-visible {
            outline: 2px solid #2455a6;
            outline-offset: 1px;
        }

        .toggle-password svg { width: 20px; height: 20px; }

        .toggle-password .icon-eye-off { display: none; }

        .toggle-password[aria-pressed="true"] .icon-eye { display: none; }

        .toggle-password[aria-pressed="true"] .icon-eye-off { display: block; }

        .error {
            font-size: 12px;
            color: #dc2626;
            margin-top: 6px;
        }

        .session-status {
            margin-bottom: 18px;
            padding: 12px 14px;
            border: 1px solid #b9ecc9;
            border-radius: 10px;
            background: #ecfdf3;
            color: #166534;
            font-size: 12.5px;
            line-height: 1.6;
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

        .legal-consent {
            margin: 16px 0 4px;
            padding: 12px 14px;
            border: 1px solid #dce2eb;
            border-radius: 10px;
            background: #fbfcfe;
            font-size: 12.5px;
            line-height: 1.6;
            color: #56657a;
        }

        .consent-row {
            display: flex;
            align-items: flex-start;
            gap: 9px;
        }

        .consent-row + .consent-row { margin-top: 8px; }

        .consent-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin: 3px 0 0;
            flex: 0 0 auto;
            accent-color: #173b82;
            cursor: pointer;
        }

        .consent-row label { cursor: pointer; }

        .legal-consent a {
            color: #2455a6;
            font-weight: 700;
            text-decoration: none;
        }

        .legal-links {
            margin-top: 18px;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 6px 12px;
            font-size: 11.5px;
            color: #a3adbb;
        }

        .legal-links a {
            color: #68768a;
            font-weight: 600;
            text-decoration: none;
        }

        .legal-links a:hover { color: #2455a6; }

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

            @if (session('status'))
                <div class="session-status" role="status">
                    {{ session('status') }}
                </div>
            @endif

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
                    <div class="password-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-password-toggle
                            aria-controls="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false"
                        >
                            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg class="icon-eye-off" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m3 3 18 18"/>
                                <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                                <path d="M9.9 4.2A10.4 10.4 0 0 1 12 4c6.5 0 10 8 10 8a17.6 17.6 0 0 1-3.2 4.1"/>
                                <path d="M6.6 6.6C3.6 8.4 2 12 2 12s3.5 8 10 8a9.7 9.7 0 0 0 5.4-1.6"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="info">
                    Super Admin dan Admin wajib menggunakan autentikasi dua faktor (authenticator).
                    Pengguna lain dapat mengaktifkannya di menu Keamanan Akun.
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

                <div class="legal-consent">
                    <div class="consent-row">
                        <input
                            id="accepted_tos"
                            type="checkbox"
                            name="accepted_tos"
                            value="1"
                            {{ old('accepted_tos') ? 'checked' : '' }}
                            required
                        >
                        <label for="accepted_tos">
                            Saya telah membaca dan menyetujui
                            <a href="{{ route('legal.terms-of-service') }}" target="_blank" rel="noopener">Syarat Layanan</a>.
                        </label>
                    </div>

                    <div class="consent-row">
                        <input
                            id="accepted_tc"
                            type="checkbox"
                            name="accepted_tc"
                            value="1"
                            {{ old('accepted_tc') ? 'checked' : '' }}
                            required
                        >
                        <label for="accepted_tc">
                            Saya telah membaca dan menyetujui
                            <a href="{{ route('legal.terms-and-conditions') }}" target="_blank" rel="noopener">Syarat &amp; Ketentuan</a>.
                        </label>
                    </div>

                    @error('accepted_tos')
                        <div class="error">{{ $message }}</div>
                    @enderror

                    @error('accepted_tc')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </form>

            <div class="register">
                Belum memiliki akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>

            <div class="legal-links">
                <a href="{{ route('legal.terms-of-service') }}">Syarat Layanan</a>
                <span>&middot;</span>
                <a href="{{ route('legal.terms-and-conditions') }}">Syarat &amp; Ketentuan</a>
                <span>&middot;</span>
                <a href="{{ route('legal.privacy-policy') }}">Kebijakan Privasi</a>
            </div>

            <a href="/" class="back">← Kembali ke halaman utama</a>
        </div>
    </main>

</div>

<script>
    document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('aria-controls'));

            if (! input) {
                return;
            }

            var show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
</script>
</body>
</html>
