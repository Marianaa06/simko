@extends('pages::auth.otp-layout')

@section('form')
    <div class="form-eyebrow">KONFIRMASI LOGIN</div>
    <h2>Konfirmasi Email Anda</h2>
    <p class="subtitle">
        Kami mengirim permintaan konfirmasi ke <strong>{{ $email }}</strong>.
        Buka email tersebut lalu pilih <strong>Ya, ini saya</strong> untuk menerima kode OTP.
        Jika bukan Anda, pilih <strong>Bukan saya</strong>.
    </p>

    <div class="info" id="approval-info" style="margin-bottom:16px;">
        Menunggu konfirmasi dari email Anda...
    </div>

    <div class="field" style="margin-bottom:16px;">
        <div style="display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border:1px solid #dbe7d8;border-radius:12px;background:#f3fbf1;margin-bottom:10px;">
            <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:999px;background:#2f855a;color:#fff;font-weight:700;">✓</span>
            <div style="font-size:13px;line-height:1.6;color:#2d3748;"><strong>Ya, ini saya</strong> — kode OTP akan dikirim dan Anda dapat melanjutkan login.</div>
        </div>
        <div style="display:flex;gap:10px;align-items:flex-start;padding:12px 14px;border:1px solid #f0cccc;border-radius:12px;background:#fff5f5;">
            <span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:999px;background:#c53030;color:#fff;font-weight:700;">✕</span>
            <div style="font-size:13px;line-height:1.6;color:#2d3748;"><strong>Bukan saya</strong> — akun akan dikunci demi keamanan. Hanya Super Admin yang dapat membuka kunci.</div>
        </div>
    </div>

    <p style="font-size:12px;color:#8793a5;line-height:1.6;margin-top:0;">
        Tautan konfirmasi berlaku {{ $expiresMinutes }} menit. Halaman ini akan otomatis
        berpindah ke halaman kode OTP setelah Anda menekan <strong>Ya, ini saya</strong> pada email.
    </p>

    <form method="POST" action="{{ route('login.approval.cancel') }}" style="margin-top:20px;">
        @csrf
        <button type="submit" class="link-button" style="width:100%;">Batalkan login</button>
    </form>

    <script>
        (function () {
            const info = document.getElementById('approval-info');
            const statusUrl = @json(route('login.approval.status'));
            const pollSeconds = {{ (int) $pollSeconds }};

            const setInfo = (message, isError) => {
                if (!info) return;
                info.textContent = message;
                info.style.background = isError ? '#fff5f5' : '#eef6ff';
                info.style.color = isError ? '#c53030' : '#2b6cb0';
                info.style.borderColor = isError ? '#f0cccc' : '#cfe0f5';
            };

            let inFlight = false;
            let stopped = false;
            let signalPending = false;

            const poll = async () => {
                if (inFlight || stopped) {
                    return;
                }

                inFlight = true;

                try {
                    const response = await fetch(statusUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        credentials: 'same-origin',
                    });

                    const data = await response.json().catch(() => ({}));

                    if (data.status === 'otp_sent') {
                        stopped = true;
                        setInfo('Konfirmasi diterima. Mengalihkan ke halaman kode OTP...', false);
                        window.location.href = data.redirect || @json(route('login.otp.challenge'));
                        return;
                    }

                    if (data.status === 'denied' || data.status === 'expired' || data.status === 'error') {
                        stopped = true;
                        setInfo(data.message || 'Sesi konfirmasi berakhir.', true);
                        window.setTimeout(() => {
                            window.location.href = data.redirect || @json(route('login'));
                        }, 1200);
                        return;
                    }
                } catch (e) {
                    // Abaikan kesalahan jaringan sementara; polling berikutnya akan mencoba lagi.
                } finally {
                    inFlight = false;
                }

                if (!stopped) {
                    // Jika sinyal datang saat polling masih berjalan, jangan
                    // menunggu interval penuh; cek lagi sesaat setelah selesai.
                    const delay = signalPending ? 50 : Math.max(1, pollSeconds) * 1000;
                    signalPending = false;
                    window.setTimeout(poll, delay);
                }
            };

            // Tab email yang menyetujui login mengirim sinyal agar tab login ini
            // langsung memeriksa status tanpa menunggu interval polling.
            try {
                const channel = new BroadcastChannel('simko-login-approval');
                channel.onmessage = () => {
                    signalPending = true;
                    poll();
                };
            } catch (e) {
                // BroadcastChannel tidak didukung; polling tetap berjalan.
            }

            // Cek segera saat halaman dibuka, lalu lanjut polling berkala.
            window.setTimeout(poll, 200);
        })();
    </script>
@endsection
