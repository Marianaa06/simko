<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Versi Dokumen Legal
    |--------------------------------------------------------------------------
    |
    | Ubah versi dan tanggal berlaku setiap kali isi dokumen diperbarui.
    | Versi ini juga dicatat pada persetujuan pengguna di tabel
    | user_agreements.
    |
    */

    'version' => '1.0',

    'effective_date' => '2026-11-19',

    'contact_email' => env('LEGAL_CONTACT_EMAIL', env('MAIL_FROM_ADDRESS', 'hello@example.com')),

];
