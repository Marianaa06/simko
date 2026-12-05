@extends('pages.auth.simple-layout')

@section('title', 'Atur Ulang Password')

@section('subtitle', 'Buat password baru yang kuat. Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol.')

@section('content')
    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="field">
            <label for="email">Alamat Email</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', request('email')) }}"
                placeholder="nama@email.com"
                required
                autocomplete="email"
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password Baru</label>
            <div class="password-wrap">
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Masukkan password baru"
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
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <div class="password-wrap">
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password baru"
                    required
                    autocomplete="new-password"
                >
                <button
                    type="button"
                    class="toggle-password"
                    data-password-toggle
                    aria-controls="password_confirmation"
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
        </div>

        <button type="submit" class="btn" data-test="reset-password-button">
            SIMPAN PASSWORD BARU
        </button>
    </form>

    <div class="info-box">
        Setelah password berhasil diubah, seluruh sesi lain milik akun Anda akan diakhiri
        demi keamanan.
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
