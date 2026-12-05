@extends('pages.auth.simple-layout')

@section('title', 'Lupa Password')

@section('subtitle', 'Masukkan alamat email akun SIMKO Anda. Kami akan mengirim tautan untuk mengatur ulang password.')

@section('content')
    <form method="POST" action="{{ route('password.email') }}">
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
                autocomplete="email"
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn" data-test="email-password-reset-link-button">
            KIRIM TAUTAN RESET
        </button>
    </form>

    <div class="info-box">
        Demi keamanan, kami tidak memberi tahu apakah suatu email terdaftar atau tidak.
        Jika email terdaftar, tautan pengaturan ulang password akan dikirim.
    </div>
@endsection

@section('footer')
    <a href="{{ route('login') }}" class="back">← Kembali ke halaman login</a>

    <div class="legal-links">
        <a href="{{ route('legal.terms-of-service') }}">Syarat Layanan</a>
        <span>&middot;</span>
        <a href="{{ route('legal.terms-and-conditions') }}">Syarat &amp; Ketentuan</a>
        <span>&middot;</span>
        <a href="{{ route('legal.privacy-policy') }}">Kebijakan Privasi</a>
    </div>
@endsection
