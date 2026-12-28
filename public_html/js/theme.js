(function () {
    const storageKey = 'apartrent-theme';
    const root = document.documentElement;

    function readTheme() {
        try {
            return localStorage.getItem(storageKey) === 'dark' ? 'dark' : 'light';
        } catch (error) {
            return 'light';
        }
    }

    function applyTheme(theme) {
        root.dataset.theme = theme;

        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            const isDark = theme === 'dark';
            button.setAttribute('aria-pressed', String(isDark));
            button.setAttribute(
                'aria-label',
                isDark ? 'Aktifkan mode terang' : 'Aktifkan mode malam'
            );
            button.setAttribute(
                'title',
                isDark ? 'Aktifkan mode terang' : 'Aktifkan mode malam'
            );
        });
    }

    applyTheme(readTheme());

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(readTheme());

        document.querySelectorAll('[data-theme-toggle]').forEach(function (button) {
            button.addEventListener('click', function () {
                const nextTheme =
                    root.dataset.theme === 'dark' ? 'light' : 'dark';

                try {
                    localStorage.setItem(storageKey, nextTheme);
                } catch (error) {
                    // Theme remains active for the current page if storage is blocked.
                }

                applyTheme(nextTheme);
            });
        });
    });
})();
