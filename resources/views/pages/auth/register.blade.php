
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register SIMKO</title>

    <style>
        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
            width: 100%;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: #fff;
            color: #172b4d;
        }

        .register-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        }

        /* PANEL KIRI */

        .register-visual {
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

        .register-visual:after {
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

        .brand {
            font-size: 29px;
            font-weight: 850;
            letter-spacing: 2px;
        }

        .brand span,
        .mobile-brand span {
            color: #f4bd55;
        }

        .brand-caption {
            font-size: 10px;
            letter-spacing: 2px;
            color: #c5d5ec;
            margin-top: 7px;
        }

        .visual-content {
            max-width: 520px;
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

        .visual-content h1 {
            font-size: clamp(36px, 4vw, 54px);
            line-height: 1.16;
            margin: 22px 0;
            color: white;
        }

        .visual-content h1 span {
            color: #f4bd55;
        }

        .visual-content p {
            color: #d4e0f1;
            line-height: 1.9;
            font-size: 15px;
        }

        .benefit-list {
            margin-top: 35px;
            display: grid;
            gap: 16px;
        }

        .benefit {
            display: flex;
            align-items: center;
            gap: 13px;
            color: #e2eafa;
            font-size: 13px;
        }

        .benefit-icon {
            width: 36px;
            height: 36px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: rgba(255,255,255,.12);
            font-size: 17px;
        }

        .visual-footer {
            position: relative;
            z-index: 1;
            font-size: 11px;
            color: #c5d5ec;
        }

        /* PANEL FORM */

        .register-form-side {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 45px clamp(25px, 7vw, 100px);
            background: #fff;
        }

        .register-card {
            width: 100%;
            max-width: 430px;
        }

        .mobile-brand {
            display: none;
        }

        .form-eyebrow {
            color: #b27b1e;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .register-card h2 {
            font-size: clamp(27px, 3vw, 35px);
            color: #172b4d;
            margin: 14px 0 10px;
            line-height: 1.2;
        }

        .subtitle {
            color: #8793a5;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 27px;
        }

        .field {
            margin-bottom: 17px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #34445f;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            height: 50px;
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

        .field input::placeholder {
            color: #aab4c3;
        }

        .password-wrap { position: relative; }

        .password-wrap input { padding-right: 52px; }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 6px;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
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

        .field-error {
            font-size: 12px;
            color: #dc2626;
            margin-top: 6px;
        }

        .register-button {
            width: 100%;
            height: 53px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(100deg, #173b82, #2859a3);
            color: white;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(23,59,130,.17);
            transition: .2s;
            margin-top: 8px;
        }

        .register-button:hover {
            transform: translateY(-2px);
        }

        .consent {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 20px 0 6px;
            padding: 13px 14px;
            border: 1px solid #dce2eb;
            border-radius: 10px;
            background: #fbfcfe;
        }

        .consent input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin: 2px 0 0;
            flex: 0 0 auto;
            accent-color: #173b82;
            cursor: pointer;
        }

        .consent label {
            font-size: 12.5px;
            line-height: 1.65;
            color: #56657a;
            cursor: pointer;
        }

        .consent a {
            color: #2455a6;
            font-weight: 700;
            text-decoration: none;
        }

        .consent-error {
            margin: 0 0 10px;
            font-size: 12px;
            color: #dc2626;
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #8793a5;
            font-size: 13px;
        }

        .login-link a {
            color: #2455a6;
            font-weight: 700;
            text-decoration: none;
        }

        .legal-links {
            margin-top: 16px;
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

        .back-home {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #8793a5;
            font-size: 12px;
            text-decoration: none;
        }

        @media(max-width: 850px) {
            .register-visual {
                padding: 35px 28px;
            }

            .register-form-side {
                padding: 35px 28px;
            }

            .visual-content h1 {
                font-size: 36px;
            }
        }

        @media(max-width: 650px) {
            .register-page {
                display: block;
            }

            .register-visual {
                min-height: auto;
                padding: 25px;
            }

            .visual-content {
                margin: 30px 0 5px;
            }

            .visual-content h1 {
                font-size: 32px;
                margin: 14px 0;
            }

            .visual-content p {
                font-size: 13px;
            }

            .benefit-list,
            .visual-footer {
                display: none;
            }

            .register-form-side {
                min-height: auto;
                padding: 38px 25px 50px;
            }

            .mobile-brand {
                display: block;
                color: #173b82;
                font-size: 24px;
                font-weight: 850;
                margin-bottom: 25px;
                letter-spacing: 2px;
            }

            .register-card h2 {
                font-size: 29px;
            }
        }
    </style>
</head>

<body>

<div class="register-page">

    <!-- PANEL KIRI -->
    <section class="register-visual">

        <div>
            <div class="brand">SIMKO<span>.</span></div>
            <div class="brand-caption">
                SISTEM INFORMASI MANAJEMEN KEUANGAN ORGANISASI
            </div>
        </div>

        <div class="visual-content">

            <div class="eyebrow">JOIN OUR PLATFORM</div>

            <h1>
                Mulai Kelola Keuangan.
                <span>Bangun Organisasi.</span>
            </h1>

            <p>
                Bergabunglah dengan SIMKO dan nikmati pengelolaan
                keuangan organisasi yang lebih transparan,
                terstruktur, dan mudah dipantau.
            </p>

            <div class="benefit-list">
                <div class="benefit">
                    <div class="benefit-icon">✓</div>
                    Pengelolaan anggaran lebih terstruktur
                </div>

                <div class="benefit">
                    <div class="benefit-icon">✓</div>
                    Proses pengajuan dan pencairan dana
                </div>

                <div class="benefit">
                    <div class="benefit-icon">✓</div>
                    Laporan keuangan yang transparan
                </div>

                <div class="benefit">
                    <div class="benefit-icon">✓</div>
                    Pengelolaan akses berdasarkan peran
                </div>
            </div>

        </div>

        <div class="visual-footer">
            © 2026 SIMKO — Sistem Keuangan Organisasi
        </div>

    </section>

    <!-- PANEL KANAN -->
    <main class="register-form-side">

        <div class="register-card">

            <div class="mobile-brand">SIMKO<span>.</span></div>

            <div class="form-eyebrow">CREATE ACCOUNT</div>

            <h2>Buat Akun Baru</h2>

            <p class="subtitle">
                Daftarkan akun Anda untuk mulai menggunakan
                sistem manajemen keuangan organisasi.
            </p>

            <form method="POST" action="{{ route('register.store') }}">
                @csrf

                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Masukkan nama lengkap"
                        required
                        autofocus
                        autocomplete="name"
                    >

                    @error('name')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="email">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autocomplete="email"
                    >

                    @error('email')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-wrap">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Buat password"
                            required
                            autocomplete="new-password"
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
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">
                        Konfirmasi Password
                    </label>
                    <div class="password-wrap">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            placeholder="Ulangi password"
                            required
                            autocomplete="new-password"
                        >
                        <button
                            type="button"
                            class="toggle-password"
                            data-password-toggle
                            aria-controls="password_confirmation"
                            aria-label="Tampilkan konfirmasi password"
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
                </div>

                <div class="consent">
                    <input
                        id="accepted_terms"
                        type="checkbox"
                        name="accepted_terms"
                        value="1"
                        {{ old('accepted_terms') ? 'checked' : '' }}
                        required
                    >
                    <label for="accepted_terms">
                        Saya telah membaca dan menyetujui
                        <a href="{{ route('legal.terms-of-service') }}" target="_blank" rel="noopener">Syarat Layanan</a>,
                        <a href="{{ route('legal.terms-and-conditions') }}" target="_blank" rel="noopener">Syarat &amp; Ketentuan</a>, dan
                        <a href="{{ route('legal.privacy-policy') }}" target="_blank" rel="noopener">Kebijakan Privasi</a>.
                    </label>
                </div>

                @error('accepted_terms')
                    <p class="consent-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="register-button">
                    BUAT AKUN SIMKO &nbsp; →
                </button>

            </form>

            <div class="login-link">
                Sudah memiliki akun?
                <a href="{{ route('login') }}">Login sekarang</a>
            </div>

            <div class="legal-links">
                <a href="{{ route('legal.terms-of-service') }}">Syarat Layanan</a>
                <span>&middot;</span>
                <a href="{{ route('legal.terms-and-conditions') }}">Syarat &amp; Ketentuan</a>
                <span>&middot;</span>
                <a href="{{ route('legal.privacy-policy') }}">Kebijakan Privasi</a>
            </div>

            <a href="/" class="back-home">
                ← Kembali ke halaman utama
            </a>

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
            button.setAttribute(
                'aria-label',
                show
                    ? (input.id === 'password_confirmation' ? 'Sembunyikan konfirmasi password' : 'Sembunyikan password')
                    : (input.id === 'password_confirmation' ? 'Tampilkan konfirmasi password' : 'Tampilkan password')
            );
        });
    });
</script>

</body>
</html>
