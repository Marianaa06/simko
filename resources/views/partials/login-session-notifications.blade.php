<div id="login-session-notification-root" class="login-notification-root" aria-live="polite"></div>

<style>
    .login-notification-root {
        position: fixed;
        top: 18px;
        right: 18px;
        z-index: 9999;
        width: min(380px, calc(100vw - 32px));
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .login-notification-card {
        background: #fff;
        border: 1px solid #fcd34d;
        border-left: 5px solid #f59e0b;
        border-radius: 12px;
        padding: 14px 16px;
        box-shadow: 0 14px 36px rgba(15, 23, 42, .16);
        font-size: 13px;
        color: #1e293b;
    }

    .login-notification-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 700;
        color: #92400e;
        margin-bottom: 8px;
    }

    .login-notification-title i { color: #f59e0b; }

    .login-notification-meta {
        line-height: 1.65;
        color: #475569;
    }

    .login-notification-meta strong { color: #0f172a; }

    .login-notification-actions {
        display: flex;
        gap: 8px;
        margin-top: 12px;
    }

    .login-notification-button {
        flex: 1;
        border: 0;
        border-radius: 8px;
        padding: 8px 10px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .login-notification-approve {
        background: #dcfce7;
        color: #166534;
    }

    .login-notification-deny {
        background: #fee2e2;
        color: #991b1b;
    }

    .login-notification-button:disabled { opacity: .6; cursor: wait; }

    .login-notification-note {
        margin: 8px 0 0;
        font-size: 11px;
        color: #64748b;
    }

    .login-notification-error {
        margin-top: 8px;
        font-size: 11px;
        color: #b91c1c;
    }

    @media (max-width: 640px) {
        .login-notification-root { top: 10px; right: 10px; }
    }
</style>

<script>
    (function () {
        const root = document.getElementById('login-session-notification-root');

        if (!root) {
            return;
        }

        const endpoint = @json(route('login-session.poll'));
        const csrfToken = @json(csrf_token());
        const interval = Math.max(2, Number(@json(config('security.login_notification_poll_seconds', 5)))) * 1000;

        let lastSnapshot = '';

        const element = (tag, className, text) => {
            const node = document.createElement(tag);

            if (className) {
                node.className = className;
            }

            if (text !== undefined) {
                node.textContent = String(text);
            }

            return node;
        };

        const render = (items) => {
            const snapshot = JSON.stringify(items);

            if (snapshot === lastSnapshot) {
                return;
            }

            lastSnapshot = snapshot;
            root.replaceChildren();

            items.forEach((item) => {
                const card = element('div', 'login-notification-card');

                const title = element('div', 'login-notification-title');
                title.append(element('i', 'fas fa-shield-exclamation'));
                title.append(element('span', '', 'Login baru terdeteksi'));
                card.append(title);

                const meta = element('div', 'login-notification-meta');
                meta.append(element('div', '', 'Waktu: ' + item.time));
                meta.append(element('div', '', 'Perangkat: ' + item.device + ' · ' + item.browser));
                meta.append(element('div', '', 'Sistem: ' + item.os));
                meta.append(element('div', '', 'IP: ' + item.ip));
                card.append(meta);

                const actions = element('div', 'login-notification-actions');

                const approve = element('button', 'login-notification-button login-notification-approve', 'Ya, ini saya');
                approve.type = 'button';

                const deny = element('button', 'login-notification-button login-notification-deny', 'Bukan saya');
                deny.type = 'button';

                const errorBox = element('div', 'login-notification-error');
                errorBox.hidden = true;

                const respond = async (decision, button) => {
                    approve.disabled = true;
                    deny.disabled = true;
                    errorBox.hidden = true;

                    try {
                        const response = await fetch(item.respond_url, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ decision: decision }),
                        });

                        if (!response.ok) {
                            const payload = await response.json().catch(() => ({}));
                            errorBox.textContent = payload.message || 'Gagal mengirim respons. Coba lagi.';
                            errorBox.hidden = false;
                            approve.disabled = false;
                            deny.disabled = false;

                            return;
                        }

                        card.remove();
                        lastSnapshot = '';
                        await poll();
                    } catch (exception) {
                        errorBox.textContent = 'Koneksi terputus. Notifikasi tetap tersimpan dan akan muncul lagi.';
                        errorBox.hidden = false;
                        approve.disabled = false;
                        deny.disabled = false;
                    }
                };

                approve.addEventListener('click', () => respond('approve', approve));
                deny.addEventListener('click', () => respond('deny', deny));

                actions.append(approve, deny);
                card.append(actions);
                card.append(errorBox);
                card.append(element(
                    'p',
                    'login-notification-note',
                    item.email_expired
                        ? 'Tautan email sudah kedaluwarsa, tetapi notifikasi ini tetap dapat dijawab di sini.'
                        : 'Tautan email berlaku 10 menit. Notifikasi ini tetap tersimpan sampai dijawab.',
                ));

                root.append(card);
            });
        };

        const poll = async () => {
            try {
                const response = await fetch(endpoint, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });

                if (!response.ok) {
                    return;
                }

                const payload = await response.json();
                render(Array.isArray(payload.notifications) ? payload.notifications : []);
            } catch (exception) {
                // Polling berikutnya tetap mencoba; notifikasi tidak dihapus.
            }
        };

        render([]);
        poll();
        window.setInterval(poll, interval);
    })();
</script>
