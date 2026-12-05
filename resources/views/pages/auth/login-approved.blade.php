@extends('pages::auth.otp-layout')

@section('form')
    <div class="form-eyebrow">LOGIN DISETUJUI</div>
    <h2>Konfirmasi Berhasil</h2>
    <p class="subtitle">
        Jika Anda baru saja menekan tombol <strong>Ya, ini saya</strong>, percobaan
        login telah disetujui. Kode OTP sudah dikirim ke email Anda, dan tab login
        asal akan otomatis berpindah ke halaman verifikasi kode.
    </p>

    <div class="info" id="approved-info" style="margin-bottom:16px;">
        Tab ini akan ditutup otomatis. Jika tidak tertutup, tutup tab ini secara
        manual lalu lanjutkan pada tab login yang sudah Anda buka.
    </div>

    <div style="display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border:1px solid #dbe7d8;border-radius:12px;background:#f3fbf1;margin-bottom:16px;">
        <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:999px;background:#2f855a;color:#fff;font-weight:700;">✓</span>
        <div style="font-size:13px;line-height:1.6;color:#2d3748;">
            <strong>Jangan tutup tab login asal.</strong> Tab tersebut sedang menunggu
            konfirmasi ini dan akan menampilkan kolom kode OTP secara otomatis.
        </div>
    </div>

    <p style="font-size:12px;color:#8793a5;line-height:1.6;margin-top:0;">
        Demi keamanan, jangan bagikan kode OTP kepada siapa pun, termasuk pihak
        yang mengaku sebagai administrator SIMKO.
    </p>

    <script>
        (function () {
            // Beri sinyal ke tab login asal pada browser yang sama agar langsung
            // melakukan polling, tanpa menunggu interval berikutnya.
            try {
                const channel = new BroadcastChannel('simko-login-approval');
                channel.postMessage({ type: 'approved' });
                channel.close();
            } catch (e) {
                // BroadcastChannel tidak didukung; tab login tetap memakai polling.
            }

            // Gmail biasanya membuka tautan email di tab baru. Tab ini hanya
            // halaman perantara: coba tutup diri setelah sinyal terkirim.
            // Browser dapat memblokir penutupan tab yang tidak dibuka lewat
            // script, sehingga instruksi manual tetap ditampilkan.
            window.setTimeout(function () {
                window.close();
            }, 700);
        })();
    </script>
@endsection
