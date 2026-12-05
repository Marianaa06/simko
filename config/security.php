<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Idle Timeout
    |--------------------------------------------------------------------------
    |
    | Jumlah detik tanpa aktivitas sebelum sesi pengguna otomatis diakhiri.
    | Nilai 0 menonaktifkan idle timeout.
    |
    */

    'idle_timeout' => (int) env('SESSION_IDLE_TIMEOUT', 300),

    /*
    |--------------------------------------------------------------------------
    | Peringatan Idle Timeout
    |--------------------------------------------------------------------------
    |
    | Berapa detik sebelum sesi berakhir, modal peringatan ditampilkan dengan
    | hitungan mundur dan pilihan untuk tetap login atau logout sekarang.
    |
    */

    'idle_warning_seconds' => (int) env('SESSION_IDLE_WARNING', 30),

    /*
    |--------------------------------------------------------------------------
    | Brute Force Protection
    |--------------------------------------------------------------------------
    |
    | Pengguna dikunci sementara setelah sejumlah percobaan login gagal
    | dalam jendela waktu tertentu. Kunci berulang akan memblokir akun.
    |
    */

    'max_failed_attempts' => (int) env('LOGIN_MAX_FAILED_ATTEMPTS', 3),

    'attempt_window_minutes' => (int) env('LOGIN_ATTEMPT_WINDOW_MINUTES', 1),

    'lockout_minutes' => (int) env('LOGIN_LOCKOUT_MINUTES', 1),

    'block_after_lockouts' => (int) env('LOGIN_BLOCK_AFTER_LOCKOUTS', 2),

    /*
    |--------------------------------------------------------------------------
    | Verifikasi OTP Email
    |--------------------------------------------------------------------------
    |
    | Setelah password benar, pengguna wajib memasukkan kode OTP 6 digit yang
    | dikirim ke email. Kode berlaku singkat, sekali pakai, dan dibatasi jumlah
    | percobaan. Kode lama otomatis hangus saat kode baru diterbitkan.
    |
    */

    'otp_expires_minutes' => max(1, (int) env('LOGIN_OTP_EXPIRES_MINUTES', 5)),

    'otp_max_attempts' => max(1, (int) env('LOGIN_OTP_MAX_ATTEMPTS', 5)),

    'otp_resend_cooldown_seconds' => max(0, (int) env('LOGIN_OTP_RESEND_COOLDOWN_SECONDS', 60)),

    /*
    |--------------------------------------------------------------------------
    | Konfirmasi Login Sebelum OTP
    |--------------------------------------------------------------------------
    |
    | Setelah password benar, pemilik akun harus menyetujui percobaan login
    | dari email terlebih dahulu. OTP hanya dikirim setelah persetujuan.
    |
    */

    'login_approval_expires_minutes' => max(1, (int) env('LOGIN_APPROVAL_EXPIRES_MINUTES', 10)),

    /*
    |--------------------------------------------------------------------------
    | Notifikasi Login Sesi Lain
    |--------------------------------------------------------------------------
    |
    | Setiap Login sukses dicatat. Jika masih ada sesi aktif lain, pemilik akun
    | mendapat notifikasi di aplikasi (polling) dan email berisi dua tautan
    | bertanda tangan. Tautan email kedaluwarsa, tetapi notifikasi di aplikasi
    | tetap tersimpan sampai dijawab atau sesi penerima berakhir.
    |
    */

    'login_notification_poll_seconds' => max(2, (int) env('LOGIN_NOTIFICATION_POLL_SECONDS', 5)),

    'login_notification_url_expires_minutes' => max(1, (int) env('LOGIN_NOTIFICATION_URL_EXPIRES_MINUTES', 10)),

];
