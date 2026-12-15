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

    async function claim() {
        try {
            await fetch(claimUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ tab_token: token, current_path: currentPath }),
                credentials: 'same-origin'
            });
        } catch (e) {}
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

    claim();
    setInterval(check, 3000);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) check();
    });
})();
</script>
