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
    | Brute Force Protection
    |--------------------------------------------------------------------------
    |
    | Pengguna dikunci sementara setelah sejumlah percobaan login gagal
    | dalam jendela waktu tertentu. Kunci berulang akan memblokir akun.
    |
    */

    'max_failed_attempts' => (int) env('LOGIN_MAX_FAILED_ATTEMPTS', 5),

    'attempt_window_minutes' => (int) env('LOGIN_ATTEMPT_WINDOW_MINUTES', 5),

    'lockout_minutes' => (int) env('LOGIN_LOCKOUT_MINUTES', 5),

    'block_after_lockouts' => (int) env('LOGIN_BLOCK_AFTER_LOCKOUTS', 2),

    /*
    |--------------------------------------------------------------------------
    | Mandatory TOTP Challenge
    |--------------------------------------------------------------------------
    |
    | Pengguna wajib menyelesaikan verifikasi TOTP setelah password benar.
    | Tantangan memiliki masa berlaku dan batas percobaan.
    |
    */

    'totp_max_attempts' => (int) env('LOGIN_TOTP_MAX_ATTEMPTS', 5),

    'totp_expires_minutes' => (int) env('LOGIN_TOTP_EXPIRES_MINUTES', 10),

];
