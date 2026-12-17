{{-- Logout otomatis bila halaman dibiarkan tanpa aktivitas --}}
<script>
(function () {
    var limitMs = {{ (int) config('security.idle_timeout_minutes', 5) * 60 * 1000 }};
    var csrf = document.querySelector('meta[name="csrf-token"]').content;
    var idleTimer = null;
    var lastPing = Date.now();
    var isLocked = false;

    function goTimeout() {
        if (isLocked) return;

        window.location.href = @json(route('session.timeout'));
    }

    function ping() {
        if (isLocked) return;

        fetch(@json(route('keepalive')), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            credentials: 'same-origin'
        }).then(function (r) {
            if (isLocked) return;

            if (r.status === 401 || r.status === 419) {
                window.location.href = @json(route('login'));
            }

            if (r.status === 409) {
                isLocked = true;
                clearTimeout(idleTimer);
            }
        }).catch(function () {});
    }

    function activity() {
        if (isLocked) return;

        clearTimeout(idleTimer);

        idleTimer = setTimeout(goTimeout, limitMs);

        if (Date.now() - lastPing > 30000) {
            lastPing = Date.now();
            ping();
        }
    }

    // Ketika tab digantikan oleh tab baru,
    // hentikan seluruh mekanisme timeout di tab lama.
    window.addEventListener('fashion-store-tab-locked', function () {
        isLocked = true;
        clearTimeout(idleTimer);
    });

    ['mousemove', 'mousedown', 'keydown', 'scroll', 'touchstart', 'click']
        .forEach(function (ev) {
            window.addEventListener(ev, activity, { passive: true });
        });

    idleTimer = setTimeout(goTimeout, limitMs);
})();
</script>
