<script>
(function () {
    const claimUrl = @json(route('tab-session.claim'));
    const statusUrl = @json(route('tab-session.status'));
    const leaveUrl = @json(route('tab-session.leave'));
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
                body: JSON.stringify({ tab_token: token }),
                credentials: 'same-origin'
            });
        } catch (e) {}
    }

    async function check() {
        try {
            const res = await fetch(statusUrl + '?tab_token=' + encodeURIComponent(token), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            });
            if (!res.ok) return;
            const data = await res.json();
            if (data.active === false) {
                forceLeave();
            }
        } catch (e) {}
    }

    let leaving = false;
    function forceLeave() {
        if (leaving) return;
        leaving = true;
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = leaveUrl;
        form.style.display = 'none';
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = csrf;
        form.appendChild(csrfInput);
        document.body.appendChild(form);
        form.submit();
    }

    claim();
    setInterval(check, 3000);
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) check();
    });
})();
</script>
