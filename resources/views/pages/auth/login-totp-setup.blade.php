@extends('pages::auth.totp-layout')

@section('form')
    <div class="form-eyebrow">AKTIVASI WAJIB</div>
    <h2>Aktifkan Authenticator</h2>
    <p class="subtitle">
        Demi keamanan akun, Anda wajib mengaktifkan autentikasi dua faktor.
        Pindai QR code berikut menggunakan aplikasi authenticator
        (Google Authenticator, Microsoft Authenticator, Authy, atau sejenisnya).
    </p>

    @error('code')
        <div class="error" style="margin-bottom:16px;">{{ $message }}</div>
    @enderror

    <div class="qr">
        {!! $qrCodeSvg !!}
    </div>

    <p style="font-size:12px; color:#8793a5; text-align:center; margin:0;">
        Tidak dapat memindai? Masukkan kode berikut secara manual:
    </p>
    <div class="secret">{{ $secret }}</div>

    <form method="POST" action="{{ route('login.totp.setup.confirm') }}">
        @csrf

        <div class="field">
            <label for="code">Kode 6 Digit dari Authenticator</label>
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

        <button type="submit" class="submit">AKTIFKAN &amp; LANJUTKAN</button>
    </form>

    <form method="POST" action="{{ route('login.totp.cancel') }}" style="margin-top:20px;">
        @csrf
        <button type="submit" class="link-button" style="width:100%;">Batalkan aktivasi</button>
    </form>
@endsection
