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
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 18px;
            background:
                radial-gradient(circle at 12% 8%, rgba(255,255,255,.10), transparent 32%),
                radial-gradient(circle at 88% 92%, rgba(255,255,255,.08), transparent 30%),
                linear-gradient(145deg, #102b57, #1d4b8c);
            color: #172b4d;
        }

        a { color: #2455a6; }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: white;
            border-radius: 18px;
            padding: clamp(28px, 5vw, 44px);
            box-shadow: 0 28px 70px rgba(5, 20, 45, .35);
        }

        .brand {
            display: inline-block;
            font-size: 24px;
            font-weight: 900;
            letter-spacing: .5px;
            color: #102b57;
            text-decoration: none;
        }

        .brand span { color: #2f6fd0; }

        .eyebrow {
            margin: 22px 0 8px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 2.4px;
            text-transform: uppercase;
            color: #7d8ca3;
        }

        h1 {
            margin: 0 0 10px;
            font-size: 26px;
            line-height: 1.25;
            letter-spacing: -.4px;
            color: #102b57;
        }

        .subtitle {
            margin: 0 0 24px;
            font-size: 13.5px;
            line-height: 1.65;
            color: #68768a;
        }

        .status {
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #ecfdf3;
            border: 1px solid #b9ecc9;
            color: #166534;
            font-size: 13px;
            line-height: 1.55;
        }

        .field { margin-bottom: 17px; }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #34445f;
            margin-bottom: 8px;
        }

        .field input {
            width: 100%;
            height: 51px;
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
            box-shadow: 0 0 0 4px rgba(36, 85, 166, .08);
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

        .toggle-password:hover { color: #2455a6; background: #eef4ff; }

        .toggle-password:focus-visible {
            outline: 2px solid #2455a6;
            outline-offset: 1px;
        }

        .toggle-password svg { width: 20px; height: 20px; }

        .toggle-password .icon-eye-off { display: none; }

        .toggle-password[aria-pressed="true"] .icon-eye { display: none; }

        .toggle-password[aria-pressed="true"] .icon-eye-off { display: block; }

        .error {
            margin-top: 6px;
            font-size: 12px;
            color: #dc2626;
        }

        .btn {
            width: 100%;
            height: 53px;
            margin-top: 6px;
            border: 0;
            border-radius: 10px;
            background: linear-gradient(100deg, #173b82, #2859a3);
            color: white;
            font-size: 13.5px;
            font-weight: 800;
            letter-spacing: .5px;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(23, 59, 130, .17);
            transition: .2s;
        }

        .btn:hover { transform: translateY(-2px); }

        .info-box {
            margin-top: 20px;
            padding: 12px 14px;
            border-radius: 10px;
            background: #eef4ff;
            border: 1px solid #d4e2fb;
            color: #2455a6;
            font-size: 12px;
            line-height: 1.6;
        }

        .back {
            display: block;
            margin-top: 22px;
            text-align: center;
            color: #68768a;
            font-size: 12.5px;
            text-decoration: none;
        }

        .back:hover { color: #2455a6; }

        .legal-links {
            margin-top: 14px;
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
    </style>
</head>
<body>

<main class="auth-card">
    <a href="{{ route('home') }}" class="brand">SIMKO<span>.</span></a>

    <div class="eyebrow">Keamanan Akun</div>
    <h1>@yield('title')</h1>
    <p class="subtitle">@yield('subtitle')</p>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @yield('content')

    @hasSection('footer')
        @yield('footer')
    @endif
</main>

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
