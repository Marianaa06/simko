<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — SIMKO</title>

    <style>
        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
            width: 100%;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body {
            background: #f4f7fb;
            color: #172b4d;
            line-height: 1.75;
        }

        a { color: #2455a6; }

        .legal-header {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 18px clamp(20px, 5vw, 64px);
            background: rgba(255, 255, 255, .94);
            border-bottom: 1px solid #e2e8f0;
            backdrop-filter: blur(8px);
        }

        .brand {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: .5px;
            color: #102b57;
            text-decoration: none;
        }

        .brand span { color: #2f6fd0; }

        .legal-nav {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }

        .legal-nav a {
            font-size: 13px;
            font-weight: 600;
            color: #56657a;
            text-decoration: none;
            transition: .2s;
        }

        .legal-nav a:hover,
        .legal-nav a.active { color: #2455a6; }

        .legal-nav .nav-login {
            padding: 9px 18px;
            border-radius: 9px;
            background: linear-gradient(100deg, #173b82, #2859a3);
            color: white;
            box-shadow: 0 6px 16px rgba(23, 59, 130, .18);
        }

        .legal-main {
            max-width: 920px;
            margin: 0 auto;
            padding: 48px 22px 70px;
        }

        .legal-hero {
            padding: 38px clamp(24px, 5vw, 46px);
            border-radius: 18px 18px 0 0;
            background:
                radial-gradient(circle at 88% 12%, rgba(255,255,255,.14), transparent 34%),
                linear-gradient(145deg, #102b57, #1d4b8c);
            color: white;
        }

        .eyebrow {
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2.4px;
            text-transform: uppercase;
            color: #a9c7f5;
            margin-bottom: 12px;
        }

        .legal-hero h1 {
            margin: 0 0 12px;
            font-size: clamp(28px, 4vw, 40px);
            line-height: 1.2;
            letter-spacing: -.5px;
        }

        .meta {
            margin: 0;
            font-size: 13px;
            color: #c7d8f3;
        }

        .legal-card {
            background: white;
            padding: clamp(26px, 5vw, 48px);
            border: 1px solid #e2e8f0;
            border-top: 0;
            border-radius: 0 0 18px 18px;
            box-shadow: 0 22px 50px rgba(16, 43, 87, .08);
        }

        .legal-card h2 {
            margin: 34px 0 12px;
            font-size: 19px;
            color: #102b57;
            letter-spacing: -.2px;
        }

        .legal-card h2:first-child { margin-top: 0; }

        .legal-card p {
            margin: 0 0 14px;
            font-size: 14.5px;
            color: #3d4c63;
        }

        .legal-card ul {
            margin: 0 0 18px;
            padding-left: 22px;
        }

        .legal-card li {
            margin-bottom: 8px;
            font-size: 14.5px;
            color: #3d4c63;
        }

        .legal-card strong { color: #1d3557; }

        .legal-callout {
            margin: 22px 0;
            padding: 16px 18px;
            border-left: 4px solid #2455a6;
            border-radius: 8px;
            background: #eef4ff;
            color: #24466f;
            font-size: 14px;
        }

        .legal-note {
            margin-top: 22px;
            padding: 16px 18px;
            border: 1px dashed #c9d6ea;
            border-radius: 12px;
            background: #f8fbff;
            font-size: 13px;
            color: #56657a;
        }

        .legal-footer {
            border-top: 1px solid #e2e8f0;
            background: white;
            padding: 26px clamp(20px, 5vw, 64px);
            text-align: center;
            font-size: 13px;
            color: #8793a5;
        }

        .legal-footer p { margin: 0 0 10px; }

        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px 18px;
        }

        .footer-links a {
            color: #56657a;
            font-weight: 600;
            text-decoration: none;
        }

        .footer-links a:hover { color: #2455a6; }

        @media (max-width: 720px) {
            .legal-header { flex-direction: column; align-items: flex-start; }
            .legal-nav { gap: 14px; }
            .legal-main { padding-top: 26px; }
        }

        @media print {
            .legal-header, .legal-footer, .legal-note { display: none; }
            body { background: white; }
            .legal-hero { border-radius: 0; }
            .legal-card { border: 0; box-shadow: none; }
        }
    </style>
</head>
<body>

<header class="legal-header">
    <a href="{{ route('home') }}" class="brand">SIMKO<span>.</span></a>

    <nav class="legal-nav">
        <a href="{{ route('legal.terms-of-service') }}"
           class="{{ request()->routeIs('legal.terms-of-service') ? 'active' : '' }}">
            Syarat Layanan
        </a>
        <a href="{{ route('legal.terms-and-conditions') }}"
           class="{{ request()->routeIs('legal.terms-and-conditions') ? 'active' : '' }}">
            Syarat &amp; Ketentuan
        </a>
        <a href="{{ route('legal.privacy-policy') }}"
           class="{{ request()->routeIs('legal.privacy-policy') ? 'active' : '' }}">
            Kebijakan Privasi
        </a>
        <a href="{{ route('login') }}" class="nav-login">Masuk</a>
    </nav>
</header>

<main class="legal-main">
    <section class="legal-hero">
        <div class="eyebrow">Dokumen Legal SIMKO</div>
        <h1>@yield('title')</h1>
        <p class="meta">Versi {{ $version }} &middot; Berlaku {{ $effectiveDateLabel }}</p>
    </section>

    <article class="legal-card">
        @yield('content')
    </article>

    <div class="legal-note">
        Dokumen ini berlaku untuk seluruh pengguna SIMKO. Jika Anda memiliki pertanyaan,
        hubungi pengelola sistem melalui <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
    </div>
</main>

<footer class="legal-footer">
    <p>&copy; 2026 SIMKO — Sistem Informasi Manajemen Keuangan Organisasi</p>
    <div class="footer-links">
        <a href="{{ route('legal.terms-of-service') }}">Syarat Layanan</a>
        <a href="{{ route('legal.terms-and-conditions') }}">Syarat &amp; Ketentuan</a>
        <a href="{{ route('legal.privacy-policy') }}">Kebijakan Privasi</a>
        <a href="{{ route('login') }}">Masuk</a>
    </div>
</footer>

</body>
</html>
