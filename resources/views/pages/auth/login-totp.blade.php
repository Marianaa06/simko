@extends('pages::auth.totp-layout')

@section('form')
    <div class="form-eyebrow">VERIFIKASI DUA FAKTOR</div>
    <h2>Masukkan Kode Authenticator</h2>
    <p class="subtitle">
        Buka aplikasi authenticator Anda, lalu masukkan 6 digit kode
        untuk menyelesaikan proses login.
    </p>

    @if (session('status'))
        <div class="info">{{ session('status') }}</div>
    @endif

    @error('code')
        <div class="error" style="margin-bottom:16px;">{{ $message }}</div>
    @enderror

    @error('recovery_code')
        <div class="error" style="margin-bottom:16px;">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login.totp.verify') }}">
        @csrf

        <div class="field">
            <label for="code">Kode 6 Digit</label>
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

    <details class="recovery">
        <summary>Gunakan kode pemulihan</summary>

        <form method="POST" action="{{ route('login.totp.verify') }}" style="margin-top:16px;">
            @csrf

            <div class="field">
                <label for="recovery_code">Kode Pemulihan</label>
                <input
                    id="recovery_code"
                    type="text"
                    name="recovery_code"
                    autocomplete="one-time-code"
                    placeholder="contoh: abcde-12345"
                >
            </div>

            <button type="submit" class="submit">GUNAKAN KODE PEMULIHAN</button>
        </form>
    </details>

    <form method="POST" action="{{ route('login.totp.cancel') }}" style="margin-top:20px;">
        @csrf
        <button type="submit" class="link-button" style="width:100%;">Batalkan verifikasi</button>
    </form>
@endsection
