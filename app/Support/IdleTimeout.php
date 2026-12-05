<?php

namespace App\Support;

class IdleTimeout
{
    /**
     * Pesan yang ditampilkan di halaman login setelah sesi berakhir
     * karena tidak ada aktivitas.
     */
    public static function message(int $seconds): string
    {
        return 'Anda otomatis logout karena tidak ada aktivitas selama '
            .self::humanize($seconds)
            .'. Silakan login kembali.';
    }

    /**
     * Ubah durasi detik menjadi teks yang mudah dibaca.
     */
    public static function humanize(int $seconds): string
    {
        if ($seconds >= 120 && $seconds % 60 === 0) {
            $minutes = intdiv($seconds, 60);

            return $minutes.' menit';
        }

        return $seconds.' detik';
    }
}
