@extends('legal.layout')

@section('title', 'Syarat Layanan')

@section('content')
    <div class="legal-callout">
        Dengan mengakses dan menggunakan SIMKO, Anda menyatakan telah membaca, memahami,
        dan menyetujui Syarat Layanan ini. Jika Anda tidak setuju, mohon untuk tidak
        menggunakan layanan.
    </div>

    <h2>1. Definisi dan Ruang Lingkup</h2>
    <p>
        SIMKO (Sistem Informasi Manajemen Keuangan Organisasi) adalah layanan perangkat lunak
        berbasis web yang digunakan untuk mengelola anggaran, pengajuan dana, realisasi,
        laporan keuangan, serta data anggota organisasi.
    </p>
    <p>
        Layanan ini disediakan untuk organisasi yang terdaftar dan pengguna yang memiliki
        akun sah. Setiap organisasi bertanggung jawab atas penggunaan layanan oleh
        anggotanya.
    </p>

    <h2>2. Akun Pengguna</h2>
    <ul>
        <li>Akun dibuat oleh administrator organisasi atau melalui pendaftaran yang disetujui.</li>
        <li>Pengguna wajib memberikan data yang benar, lengkap, dan mutakhir.</li>
        <li>Pengguna wajib menjaga kerahasiaan email, password, dan kode autentikasi dua faktor.</li>
        <li>Satu akun hanya diperuntukkan bagi satu orang. Berbagi akun dilarang.</li>
        <li>Pengguna bertanggung jawab atas seluruh aktivitas yang dilakukan melalui akunnya.</li>
    </ul>

    <h2>3. Penggunaan yang Diizinkan</h2>
    <p>Anda setuju untuk menggunakan SIMKO hanya untuk tujuan organisasi yang sah, antara lain:</p>
    <ul>
        <li>Mengelola anggaran, pengajuan dana, realisasi, dan laporan keuangan organisasi.</li>
        <li>Mengelola data anggota sesuai peran dan hak akses yang diberikan.</li>
        <li>Mematuhi seluruh peraturan organisasi dan peraturan perundang-undangan yang berlaku.</li>
    </ul>

    <h2>4. Keamanan Akun dan Autentikasi Dua Faktor</h2>
    <p>
        Super Admin dan Admin wajib menggunakan autentikasi dua faktor (2FA). Pengguna lain
        dianjurkan mengaktifkan 2FA melalui menu Keamanan Akun. Aktivitas login dan perubahan
        data penting dicatat untuk kepentingan keamanan dan audit.
    </p>
    <p>
        Akun dapat dikunci sementara setelah beberapa percobaan login gagal, dan diblokir
        apabila percobaan gagal berulang. Akun yang terblokir hanya dapat diaktifkan kembali
        oleh Admin atau Super Admin.
    </p>

    <h2>5. Konten dan Data Organisasi</h2>
    <p>
        Data keuangan, dokumen, dan data anggota yang dimasukkan ke SIMKO merupakan milik
        organisasi. Pengguna yang memasukkan data bertanggung jawab atas kebenaran dan
        kelengkapannya. SIMKO tidak menjadi pihak dalam sengketa internal organisasi.
    </p>

    <h2>6. Ketersediaan Layanan</h2>
    <p>
        Kami berupaya menjaga layanan tetap tersedia dan aman. Namun, kami tidak menjamin
        layanan bebas dari gangguan, kesalahan, atau pemeliharaan. Pemeliharaan dapat
        dilakukan dengan atau tanpa pemberitahuan terlebih dahulu.
    </p>

    <h2>7. Penangguhan dan Penghentian</h2>
    <p>
        Kami dapat menangguhkan atau menghentikan akses akun apabila terdapat indikasi
        penyalahgunaan, pelanggaran Syarat Layanan, atau tindakan yang membahayakan keamanan
        sistem dan data organisasi.
    </p>

    <h2>8. Batasan Tanggung Jawab</h2>
    <p>
        Sepanjang diizinkan oleh hukum, SIMKO tidak bertanggung jawab atas kerugian yang
        timbul akibat kelalaian pengguna, kehilangan kredensial, penyalahgunaan akun oleh
        pihak lain, atau keadaan di luar kendali kami (force majeure).
    </p>

    <h2>9. Perubahan Syarat Layanan</h2>
    <p>
        Kami dapat memperbarui Syarat Layanan ini dari waktu ke waktu. Versi terbaru akan
        ditampilkan pada halaman ini beserta tanggal berlakunya. Penggunaan layanan setelah
        pembaruan berarti Anda menyetujui versi yang berlaku.
    </p>

    <h2>10. Hukum yang Berlaku</h2>
    <p>
        Syarat Layanan ini diatur dan ditafsirkan berdasarkan hukum yang berlaku di
        Republik Indonesia.
    </p>

    <h2>11. Hubungi Kami</h2>
    <p>
        Pertanyaan mengenai Syarat Layanan dapat disampaikan kepada pengelola SIMKO melalui
        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
    </p>
@endsection
