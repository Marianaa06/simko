@component('mail::message')
# Konfirmasi percobaan login {{ config('app.name') }}

Halo {{ $user->name }},

Kami menerima percobaan login ke akun {{ config('app.name') }} Anda. Sebelum kode OTP dikirim, kami perlu memastikan bahwa ini benar-benar Anda.

**Detail percobaan login:**

- Waktu: {{ $challenge->created_at?->format('d M Y, H:i') }} WITA
- Alamat IP: {{ (string) $challenge->ip_address }}
- Perangkat/browser: {{ (string) $challenge->user_agent }}

Jika ini Anda, klik tombol di bawah untuk menyetujui. Setelah itu kode OTP akan dikirim ke proses login Anda.

@component('mail::button', ['url' => $urls['approve'], 'color' => 'success'])
Ya, ini saya
@endcomponent

Setelah Anda menyetujui, kode OTP langsung dikirim. Jika email ini terbuka di tab baru, tab tersebut akan mencoba menutup diri; lanjutkan proses login pada tab SIMKO yang tadi Anda buka.

Jika ini bukan Anda, klik tombol di bawah. Akun akan dikunci demi keamanan dan hanya Super Admin yang dapat membuka kuncinya.

@component('mail::button', ['url' => $urls['deny'], 'color' => 'error'])
Bukan saya
@endcomponent

Tautan ini hanya dapat digunakan sekali dan kedaluwarsa dalam {{ $expiresMinutes }} menit.

Jika Anda tidak merasa mencoba login, jangan bagikan tautan ini kepada siapa pun.

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
