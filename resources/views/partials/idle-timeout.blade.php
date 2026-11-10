@auth
<form id="idle-logout-form" method="POST" action="{{ route('logout.idle') }}" style="display: none;">
    @csrf
</form>

<script>
    (function () {
        const timeout = {{ (int) config('security.idle_timeout', 300) }} * 1000;

        if (! timeout) {
            return;
        }

        let timer;
        let lastReset = 0;

        const reset = () => {
            const now = Date.now();

            if (now - lastReset < 1000) {
                return;
            }

            lastReset = now;
            clearTimeout(timer);

            timer = setTimeout(() => {
                document.getElementById('idle-logout-form')?.submit();
            }, timeout);
        };

        ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click'].forEach((event) => {
            document.addEventListener(event, reset, { passive: true });
        });

        reset();
    })();
</script>
@endauth
