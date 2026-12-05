@auth
@php
    $idleTimeout = (int) config('security.idle_timeout', 300);
    $idleWarning = $idleTimeout > 0
        ? min((int) config('security.idle_warning_seconds', 30), $idleTimeout)
        : 0;
@endphp

@if ($idleTimeout > 0)
<form id="idle-logout-form" method="POST" action="{{ route('logout.idle') }}" hidden>
    @csrf
</form>

<div
    id="idle-warning"
    class="idle-warning"
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="idle-warning-title"
    aria-describedby="idle-warning-desc"
    hidden
>
    <div class="idle-warning__card">
        <div class="idle-warning__icon" aria-hidden="true">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 7v5l3 2"/>
            </svg>
        </div>

        <h2 id="idle-warning-title">Sesi Anda akan berakhir</h2>
        <p id="idle-warning-desc" class="idle-warning__text">
            Tidak ada aktivitas terdeteksi. Anda akan otomatis logout dalam
            <strong id="idle-countdown">{{ $idleWarning }}</strong> detik.
        </p>

        <div class="idle-warning__actions">
            <button type="button" id="idle-stay" class="idle-warning__btn idle-warning__btn--primary">
                Lanjut
            </button>
            <button type="button" id="idle-logout-now" class="idle-warning__btn idle-warning__btn--ghost">
                Logout sekarang
            </button>
        </div>
    </div>
</div>

<style>
    .idle-warning[hidden] { display: none !important; }

    .idle-warning {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(8, 22, 45, .62);
        backdrop-filter: blur(3px);
    }

    .idle-warning__card {
        width: 100%;
        max-width: 430px;
        padding: 30px 28px 26px;
        border-radius: 18px;
        background: #fff;
        text-align: center;
        box-shadow: 0 30px 80px rgba(3, 15, 35, .4);
        animation: idle-warning-in .18s ease-out;
    }

    @keyframes idle-warning-in {
        from { opacity: 0; transform: translateY(10px) scale(.98); }
        to { opacity: 1; transform: translateY(0) scale(1); }
    }

    .idle-warning__icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #fff7e6;
        color: #b45309;
    }

    .idle-warning__icon svg { width: 30px; height: 30px; }

    .idle-warning__card h2 {
        margin: 0 0 10px;
        font-size: 20px;
        line-height: 1.3;
        color: #102b57;
    }

    .idle-warning__text {
        margin: 0 0 22px;
        font-size: 14px;
        line-height: 1.65;
        color: #56657a;
    }

    .idle-warning__text strong {
        color: #b45309;
        font-size: 17px;
    }

    .idle-warning__actions {
        display: flex;
        gap: 10px;
    }

    .idle-warning__btn {
        flex: 1 1 0;
        height: 46px;
        border: 0;
        border-radius: 10px;
        font-size: 13.5px;
        font-weight: 800;
        letter-spacing: .2px;
        cursor: pointer;
        transition: .2s;
    }

    .idle-warning__btn:disabled {
        opacity: .6;
        cursor: wait;
    }

    .idle-warning__btn--primary {
        background: linear-gradient(100deg, #173b82, #2859a3);
        color: #fff;
        box-shadow: 0 8px 20px rgba(23, 59, 130, .2);
    }

    .idle-warning__btn--primary:hover { transform: translateY(-1px); }

    .idle-warning__btn--ghost {
        background: #eef2f8;
        color: #34445f;
    }

    .idle-warning__btn--ghost:hover { background: #e2e8f2; }

    .idle-warning__btn:focus-visible {
        outline: 2px solid #2455a6;
        outline-offset: 2px;
    }

    @media (max-width: 480px) {
        .idle-warning__card { padding: 26px 20px 22px; }
        .idle-warning__actions { flex-direction: column-reverse; }
    }
</style>

<script>
    (function () {
        'use strict';

        // Jika halaman dipulihkan dari bfcache (mis. tombol Back browser),
        // paksa muat ulang agar server memeriksa ulang status login.
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });

        var timeoutSeconds = {{ $idleTimeout }};

        if (! timeoutSeconds) {
            return;
        }

        var warningSeconds = {{ $idleWarning }};
        var warningDelay = Math.max(0, (timeoutSeconds - warningSeconds) * 1000);

        var form = document.getElementById('idle-logout-form');
        var modal = document.getElementById('idle-warning');
        var countdownEl = document.getElementById('idle-countdown');
        var stayBtn = document.getElementById('idle-stay');
        var logoutBtn = document.getElementById('idle-logout-now');
        var keepAliveUrl = @json(route('session.keep-alive'));

        var showTimer = null;
        var countdownTimer = null;
        var remaining = warningSeconds;
        var warningVisible = false;
        var lastReset = 0;

        var logout = function () {
            if (form) {
                form.submit();
            }
        };

        var stopCountdown = function () {
            if (countdownTimer !== null) {
                window.clearInterval(countdownTimer);
                countdownTimer = null;
            }
        };

        var hideWarning = function () {
            warningVisible = false;
            stopCountdown();

            if (modal) {
                modal.hidden = true;
            }
        };

        var startCountdown = function () {
            remaining = warningSeconds;

            if (countdownEl) {
                countdownEl.textContent = String(remaining);
            }

            stopCountdown();

            countdownTimer = window.setInterval(function () {
                remaining -= 1;

                if (countdownEl) {
                    countdownEl.textContent = String(Math.max(remaining, 0));
                }

                if (remaining <= 0) {
                    stopCountdown();
                    logout();
                }
            }, 1000);
        };

        var showWarning = function () {
            if (warningVisible) {
                return;
            }

            warningVisible = true;

            if (modal) {
                modal.hidden = false;
            }

            startCountdown();

            if (stayBtn) {
                stayBtn.focus();
            }
        };

        var scheduleWarning = function () {
            if (warningVisible) {
                return;
            }

            window.clearTimeout(showTimer);
            showTimer = window.setTimeout(showWarning, warningDelay);
        };

        var reset = function (force) {
            // Saat modal tampil, aktivitas biasa tidak menutup modal.
            // Pengguna harus memilih "Lanjut" atau "Logout sekarang".
            if (warningVisible && ! force) {
                return;
            }

            var now = Date.now();

            if (! force && now - lastReset < 1000) {
                return;
            }

            lastReset = now;
            hideWarning();
            scheduleWarning();
        };

        var keepAlive = function () {
            var tokenInput = form ? form.querySelector('input[name="_token"]') : null;
            var token = tokenInput ? tokenInput.value : '';

            // Hentikan hitungan mundur agar tidak logout saat permintaan berjalan.
            stopCountdown();

            if (stayBtn) {
                stayBtn.disabled = true;
            }

            window.fetch(keepAliveUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }).then(function (response) {
                if (! response.ok || response.redirected) {
                    throw new Error('keep-alive-failed');
                }

                reset(true);
            }).catch(function () {
                logout();
            }).finally(function () {
                if (stayBtn) {
                    stayBtn.disabled = false;
                }
            });
        };

        if (stayBtn) {
            stayBtn.addEventListener('click', keepAlive);
        }

        if (logoutBtn) {
            logoutBtn.addEventListener('click', logout);
        }

        ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach(function (event) {
            document.addEventListener(event, function () {
                reset(false);
            }, { passive: true });
        });

        scheduleWarning();
    })();
</script>
@endif
@endauth
