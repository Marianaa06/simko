@extends($layout)

@section('title', 'Keamanan Akun')
@section('header', 'Keamanan Akun')
@section('subtitle', 'Kelola autentikasi dua faktor dan kode pemulihan akun Anda')
@section('page-title', 'Keamanan Akun')
@section('page-description', 'Kelola autentikasi dua faktor dan kode pemulihan akun Anda.')

@section('content')

<style>
    .security-wrapper {
        display: flex;
        flex-direction: column;
        gap: 20px;
        max-width: 880px;
    }

    .security-alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 18px;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.5;
    }

    .security-alert i {
        font-size: 16px;
        margin-top: 2px;
    }

    .security-alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
    }

    .security-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
    }

    .security-card {
        background: #fff;
        border: 1px solid #e9e4f3;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 30px rgba(48, 38, 74, .04);
    }

    .security-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 8px;
    }

    .security-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 17px;
        font-weight: 700;
        color: #30264a;
    }

    .security-card-title i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
        border-radius: 11px;
        background: #f1ecfb;
        color: #7653c7;
        font-size: 16px;
    }

    .security-card-description {
        color: #888398;
        font-size: 13px;
        line-height: 1.6;
        margin: 0 0 20px;
    }

    .security-badge {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 13px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .security-badge-on {
        background: #ecfdf5;
        color: #047857;
    }

    .security-badge-off {
        background: #fef2f2;
        color: #b91c1c;
    }

    .security-badge-pending {
        background: #fffbeb;
        color: #b45309;
    }

    .security-notice {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        background: #f5f3ff;
        border: 1px solid #ddd6fe;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 13px;
        color: #4c1d95;
        line-height: 1.55;
        margin-bottom: 20px;
    }

    .security-notice i {
        margin-top: 2px;
    }

    .security-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
    }

    .security-button {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: none;
        border-radius: 10px;
        padding: 11px 18px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s ease, transform .15s ease;
    }

    .security-button:hover {
        transform: translateY(-1px);
    }

    .security-button-primary {
        background: #7653c7;
        color: #fff;
    }

    .security-button-primary:hover {
        background: #6542b5;
    }

    .security-button-danger {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .security-button-danger:hover {
        background: #fee2e2;
    }

    .security-setup {
        display: grid;
        grid-template-columns: minmax(180px, 220px) 1fr;
        gap: 26px;
        align-items: start;
        margin-top: 4px;
    }

    .security-qr {
        background: #fff;
        border: 1px solid #eeeaf5;
        border-radius: 14px;
        padding: 14px;
        text-align: center;
    }

    .security-qr svg {
        width: 100%;
        height: auto;
        display: block;
    }

    .security-secret {
        display: block;
        margin-top: 12px;
        padding: 9px 10px;
        border-radius: 8px;
        background: #f7f5fc;
        color: #514966;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 12px;
        word-break: break-all;
    }

    .security-step {
        display: flex;
        gap: 12px;
        margin-bottom: 14px;
        font-size: 13px;
        color: #514966;
        line-height: 1.55;
    }

    .security-step-number {
        flex: 0 0 24px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #7653c7;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .security-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #514966;
        margin-bottom: 8px;
    }

    .security-input {
        width: 100%;
        max-width: 260px;
        border: 1px solid #e5e0ed;
        border-radius: 10px;
        padding: 11px 13px;
        font-size: 15px;
        letter-spacing: .2em;
        text-align: center;
        outline: none;
    }

    .security-input:focus {
        border-color: #7653c7;
        box-shadow: 0 0 0 3px rgba(118, 83, 199, .12);
    }

    .security-error {
        color: #dc2626;
        font-size: 12px;
        margin: 8px 0 0;
    }

    .security-recovery {
        margin-top: 18px;
        background: #fbfaff;
        border: 1px dashed #d8d0ea;
        border-radius: 12px;
        padding: 18px;
    }

    .security-recovery-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: #4b3f66;
        margin-bottom: 6px;
    }

    .security-recovery p {
        font-size: 12px;
        color: #888398;
        margin: 0 0 13px;
    }

    .security-recovery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 8px;
    }

    .security-recovery-code {
        padding: 8px 10px;
        border-radius: 8px;
        background: #fff;
        border: 1px solid #eeeaf5;
        font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
        font-size: 12px;
        color: #30264a;
        text-align: center;
        letter-spacing: .04em;
    }

    @media (max-width: 700px) {
        .security-setup {
            grid-template-columns: 1fr;
        }

        .security-card {
            padding: 18px;
        }
    }
</style>

<div class="security-wrapper">

    @if(session('status'))
    <div class="security-alert security-alert-success">
        <i class="fas fa-circle-check"></i>
        <span>{{ session('status') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div class="security-alert security-alert-error">
        <i class="fas fa-circle-exclamation"></i>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <div class="security-card">
        <div class="security-card-header">
            <div class="security-card-title">
                <i class="fas fa-shield-halved"></i>
                Autentikasi Dua Faktor (2FA)
            </div>

            @if($twoFactorEnabled)
            <span class="security-badge security-badge-on">
                <i class="fas fa-lock"></i> Aktif
            </span>
            @elseif($twoFactorPending)
            <span class="security-badge security-badge-pending">
                <i class="fas fa-hourglass-half"></i> Menunggu Konfirmasi
            </span>
            @else
            <span class="security-badge security-badge-off">
                <i class="fas fa-lock-open"></i> Nonaktif
            </span>
            @endif
        </div>

        <p class="security-card-description">
            Autentikasi dua faktor menambahkan lapisan keamanan ekstra. Saat login,
            Anda diminta memasukkan kode 6 digit dari aplikasi authenticator.
        </p>

        @if($twoFactorRequired)
        <div class="security-notice">
            <i class="fas fa-circle-info"></i>
            <span>
                Akun <strong>Super Admin</strong> dan <strong>Admin Sistem</strong> wajib
                menggunakan 2FA. Fitur ini tidak dapat dinonaktifkan dari halaman ini.
            </span>
        </div>
        @endif

        @if($twoFactorEnabled)
            <p class="security-card-description" style="margin-bottom:0;">
                Akun Anda sudah terlindungi dengan autentikasi dua faktor.
            </p>

            @if(count($recoveryCodes) > 0)
            <div class="security-recovery">
                <div class="security-recovery-title">
                    <i class="fas fa-key"></i> Kode Pemulihan
                </div>
                <p>
                    Simpan kode ini di tempat aman. Setiap kode hanya dapat digunakan sekali
                    jika Anda kehilangan akses ke aplikasi authenticator.
                </p>
                <div class="security-recovery-grid">
                    @foreach($recoveryCodes as $recoveryCode)
                    <span class="security-recovery-code">{{ $recoveryCode }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            @if($canDisableTwoFactor)
            <div class="security-actions">
                <form method="POST" action="{{ route('security.two-factor.disable') }}"
                    onsubmit="return confirm('Nonaktifkan autentikasi dua faktor? Akun Anda akan kurang aman.')">
                    @csrf
                    <button type="submit" class="security-button security-button-danger">
                        <i class="fas fa-toggle-off"></i> Nonaktifkan 2FA
                    </button>
                </form>
            </div>
            @endif

        @elseif($twoFactorPending)
            <div class="security-setup">
                <div class="security-qr">
                    {!! $qrCodeSvg !!}
                    @if($secret)
                    <code class="security-secret">{{ $secret }}</code>
                    @endif
                </div>

                <div>
                    <div class="security-step">
                        <span class="security-step-number">1</span>
                        <span>Buka aplikasi authenticator (Google Authenticator, Microsoft Authenticator, atau Authy).</span>
                    </div>
                    <div class="security-step">
                        <span class="security-step-number">2</span>
                        <span>Pindai QR code di samping, atau masukkan kode manual bila tidak dapat memindai.</span>
                    </div>
                    <div class="security-step">
                        <span class="security-step-number">3</span>
                        <span>Masukkan kode 6 digit yang muncul untuk menyelesaikan aktivasi.</span>
                    </div>

                    <form method="POST" action="{{ route('security.two-factor.confirm') }}">
                        @csrf

                        <label class="security-label" for="code">Kode 6 Digit</label>
                        <input
                            type="text"
                            id="code"
                            name="code"
                            class="security-input"
                            inputmode="numeric"
                            autocomplete="one-time-code"
                            maxlength="6"
                            placeholder="000000"
                            required
                            autofocus>

                        @error('code')
                        <p class="security-error">{{ $message }}</p>
                        @enderror

                        <div class="security-actions">
                            <button type="submit" class="security-button security-button-primary">
                                <i class="fas fa-circle-check"></i> Aktifkan 2FA
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        @else
            <div class="security-notice">
                <i class="fas fa-circle-info"></i>
                <span>
                    Autentikasi dua faktor belum aktif. Kami sangat menyarankan Anda
                    mengaktifkannya untuk melindungi akun dari akses tidak sah.
                </span>
            </div>

            <div class="security-actions">
                <form method="POST" action="{{ route('security.two-factor.enable') }}">
                    @csrf
                    <button type="submit" class="security-button security-button-primary">
                        <i class="fas fa-shield-halved"></i> Aktifkan 2FA
                    </button>
                </form>
            </div>
        @endif
    </div>

</div>

@endsection
