@extends('pages::auth.otp-layout')

@section('form')
    <div class="form-eyebrow">VERIFIKASI LOGIN</div>
    <h2>Masukkan Kode OTP</h2>
    <p class="subtitle">
        Kode 6 digit telah dikirim ke <strong>{{ $email }}</strong>.
        Masukkan kode tersebut untuk menyelesaikan proses login.
    </p>

    @if (session('status'))
        <div class="info">{{ session('status') }}</div>
    @endif

    @error('code')
        <div class="error" style="margin-bottom:16px;">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login.otp.verify') }}">
        @csrf

        <div class="field">
            <label for="code">Kode OTP (6 digit)</label>
            <input
                id="code"
                type="text"
                name="code"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                autocomplete="one-time-code"
                placeholder="000000"
                class="code-input"
                autofocus
            >
        </div>

        <button type="submit" class="submit">VERIFIKASI &amp; MASUK</button>
    </form>

    <form method="POST" action="{{ route('login.otp.resend') }}" style="margin-top:20px;" id="resend-form">
        @csrf
        <button
            type="submit"
            class="link-button"
            id="resend-button"
            data-cooldown="{{ $cooldownSeconds }}"
            data-elapsed="{{ max(0, (int) $challenge->sent_at->diffInSeconds(now())) }}"
        >
            Kirim ulang kode
            <span id="resend-countdown"></span>
        </button>
    </form>

    <p style="font-size:12px;color:#8793a5;line-height:1.6;margin-top:12px;">
        Kode berlaku {{ $expiresMinutes }} menit dan hanya dapat digunakan sekali.
        Meminta kode baru akan membuat kode lama tidak berlaku.
    </p>

    <form method="POST" action="{{ route('login.otp.cancel') }}" style="margin-top:12px;">
        @csrf
        <button type="submit" class="link-button" style="width:100%;">Batalkan verifikasi</button>
    </form>

    <script>
        (function () {
            const button = document.getElementById('resend-button');
            const label = document.getElementById('resend-countdown');

            if (!button || !label) {
                return;
            }

            const cooldown = Number(button.dataset.cooldown || 0);
            let remaining = Math.max(0, cooldown - Number(button.dataset.elapsed || 0));

            const render = () => {
                if (remaining > 0) {
                    button.disabled = true;
                    label.textContent = ' (' + remaining + ' detik)';
                } else {
                    button.disabled = false;
                    label.textContent = '';
                }
            };

            render();

            const timer = window.setInterval(() => {
                remaining -= 1;
                render();

                if (remaining <= 0) {
                    window.clearInterval(timer);
                }
            }, 1000);
        })();
    </script>

@endsection
