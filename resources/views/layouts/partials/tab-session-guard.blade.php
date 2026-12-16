<script>
(function () {
    const claimUrl = @json(route('tab-session.claim'));
    const statusUrl = @json(route('tab-session.status'));
    const expiredUrl = @json(route('tab-session.expired'));
    const csrf = @json(csrf_token());

    function getToken() {
        let token = sessionStorage.getItem('simko_active_tab');
        if (!token) {
            token = (window.crypto && crypto.randomUUID)
                ? crypto.randomUUID()
                : 'tab-' + Math.random().toString(36).slice(2) + Date.now().toString(36);
            sessionStorage.setItem('simko_active_tab', token);
        }
        return token;
    }

    const token = getToken();
    const currentPath = location.pathname + location.search;

    // XSRF-TOKEN cookie selalu merupakan token sesi yang paling baru. Pakai itu
    // bila tersedia; token yang tertanam di HTML bisa basi saat halaman disimpan
    // cache oleh browser/proxy hosting atau saat sesi di-regenerate setelah login.
    function decodeCookie(value) {
        try {
            return decodeURIComponent(value);
        } catch (e) {
            return value;
        }
    }

    function cookieToken() {
        const cookies = document.cookie ? document.cookie.split(';') : [];
        for (const cookie of cookies) {
            const item = cookie.trim();
            if (item.startsWith('XSRF-TOKEN=')) {
                return decodeCookie(item.slice('XSRF-TOKEN='.length));
            }
        }
        return null;
    }

    async function claim() {
        const headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };

        const xsrfToken = cookieToken();
        if (xsrfToken) {
            headers['X-XSRF-TOKEN'] = xsrfToken;
        } else {
            headers['X-CSRF-TOKEN'] = csrf;
        }

        try {
            const response = await fetch(claimUrl, {
                method: 'POST',
                headers,
                body: JSON.stringify({ tab_token: token, current_path: currentPath }),
                credentials: 'same-origin'
            });

            if (!response.ok) {
                // Fallback untuk hosting yang membuang/mengubah header CSRF
                // pada request pertama (WAF/proxy) atau token HTML yang basi.
                const retry = await fetch(claimUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ tab_token: token, current_path: currentPath }),
                    credentials: 'same-origin'
                });

                if (!retry.ok) {
                    console.warn('[simko] Klaim tab gagal:', response.status, retry.status);
                }
            }
        } catch (e) {
            console.warn('[simko] Klaim tab gagal:', e);
        }
    }

    async function check() {
        try {
            const params = new URLSearchParams({
                tab_token: token,
                current_path: currentPath
            });
            const res = await fetch(statusUrl + '?' + params.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.active === false) {
                forceExpired();
            }
        } catch (e) {}
    }

    let leaving = false;
    function forceExpired() {
        if (leaving) return;
        leaving = true;
        // GET: tidak logout/invalidate session, tab lain pada browser yang sama tetap aktif.
        window.location.assign(expiredUrl);
    }

    // Claim dulu sebelum polling status. Di hosting yang lambat, pemeriksaan
    // status yang berjalan sebelum claim selesai bisa mengira tab baru tidak
    // aktif dan mengirimnya ke halaman login.
    claim().then(check);
    setInterval(check, 3000);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) check();
    });
})();
</script>
