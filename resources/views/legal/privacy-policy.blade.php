@extends('legal.layout')

@section('title', 'Kebijakan Privasi')

@section('content')
    <div class="legal-callout">
        Kebijakan Privasi ini menjelaskan bagaimana SIMKO mengumpulkan, menggunakan, dan
        melindungi data pribadi pengguna. Kami berkomitmen menjaga kerahasiaan data Anda.
    </div>

    <h2>1. Data yang Kami Kumpulkan</h2>
    <ul>
        <li><strong>Data identitas:</strong> nama lengkap dan alamat email.</li>
        <li><strong>Data keanggotaan:</strong> organisasi, peran, divisi, dan status keanggotaan.</li>
        <li><strong>Data aktivitas:</strong> riwayat login, perubahan data, dan catatan audit.</li>
        <li><strong>Data teknis:</strong> alamat IP, jenis perangkat, dan informasi sesi.</li>
        <li><strong>Data keuangan organisasi:</strong> pengajuan dana, realisasi, dan bukti transaksi.</li>
    </ul>

    <h2>2. Dasar dan Tujuan Pemrosesan</h2>
    <p>Data diproses untuk:</p>
    <ul>
        <li>Menyediakan dan mengoperasikan layanan SIMKO.</li>
        <li>Memverifikasi identitas dan mengamankan akun pengguna.</li>
        <li>Mendukung pengelolaan keuangan dan pelaporan organisasi.</li>
        <li>Mencegah penyalahgunaan, penipuan, dan pelanggaran keamanan.</li>
        <li>Memenuhi kewajiban hukum dan audit internal.</li>
    </ul>

    <h2>3. Cookie dan Sesi</h2>
    <p>
        SIMKO menggunakan cookie sesi untuk menjaga status login dan keamanan formulir.
        Kami tidak menggunakan cookie untuk periklanan atau pelacakan pihak ketiga.
    </p>

    <h2>4. Penyimpanan dan Keamanan Data</h2>
    <ul>
        <li>Password disimpan dalam bentuk hash dan tidak dapat dibaca oleh pengelola.</li>
        <li>Autentikasi dua faktor tersedia untuk meningkatkan keamanan akun.</li>
        <li>Akses data dibatasi berdasarkan peran dan organisasi.</li>
        <li>Aktivitas penting dicatat dalam log audit.</li>
    </ul>

    <h2>5. Pembagian Data</h2>
    <p>
        Kami tidak menjual data pribadi pengguna. Data hanya dapat diakses oleh pengguna
        berwenang dalam organisasi, pengelola sistem, atau penyedia layanan teknis yang
        terikat kewajiban kerahasiaan.
    </p>

    <h2>6. Retensi Data</h2>
    <p>
        Data disimpan selama akun aktif dan selama diperlukan untuk keperluan operasional,
        audit, atau kewajiban hukum. Data yang tidak lagi diperlukan akan dihapus atau
        dianonimkan sesuai kebijakan organisasi.
    </p>

    <h2>7. Hak Pengguna</h2>
    <ul>
        <li>Meminta akses dan salinan data pribadi yang tersimpan.</li>
        <li>Meminta perbaikan data yang tidak akurat.</li>
        <li>Meminta penghapusan data sesuai kebijakan organisasi dan ketentuan hukum.</li>
        <li>Menanyakan cara pemrosesan dan perlindungan data.</li>
    </ul>

    <h2>8. Keamanan Akun</h2>
    <p>
        Pengguna wajib menjaga kerahasiaan password dan kode 2FA, serta segera melapor
        apabila mencurigai akses tidak sah. Selalu logout setelah menggunakan perangkat
        bersama.
    </p>

    <h2>9. Perubahan Kebijakan Privasi</h2>
    <p>
        Kebijakan ini dapat diperbarui dari waktu ke waktu. Versi terbaru akan ditampilkan
        pada halaman ini beserta tanggal berlakunya.
    </p>

    <h2>10. Hubungi Kami</h2>
    <p>
        Pertanyaan atau permintaan terkait data pribadi dapat disampaikan melalui
        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.
    </p>
@endsection
