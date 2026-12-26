<script>
    (function () {
        var root = document.documentElement;
        var meta = document.querySelector('meta[name="theme-color"]');
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = prefersDark ? 'dark' : 'light';

        try {
            var stored = window.localStorage.getItem('siwida-theme');

            if (stored === 'dark' || stored === 'light') {
                theme = stored;
            }
        } catch (error) {
            // localStorage may be unavailable (private mode / blocked cookies).
        }

        root.classList.toggle('dark', theme === 'dark');
        root.dataset.theme = theme;
        root.classList.add('js');

        if (meta) {
            meta.setAttribute('content', theme === 'dark' ? '#07140f' : '#0b2f24');
        }
    })();
</script>
