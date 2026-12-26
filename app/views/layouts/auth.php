<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle ?? 'ApartRent') ?></title>

    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=103">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/auth.css?v=106">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.css?v=15">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/mobile.css?v=2">
    <script>
        try {
            if (localStorage.getItem('apartrent-theme') === 'dark') {
                document.documentElement.dataset.theme = 'dark';
            }
        } catch (error) {}
    </script>
    <script src="<?= BASE_URL ?>/js/theme.js?v=3" defer></script>
</head>

<body>

    <button
        type="button"
        class="theme-toggle auth-theme-toggle"
        data-theme-toggle
        aria-label="Aktifkan mode malam"
        aria-pressed="false"
        title="Aktifkan mode malam"
    >
        <svg class="theme-icon-moon" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M20.2 15.2A8.5 8.5 0 0 1 8.8 3.8 8.5 8.5 0 1 0 20.2 15.2Z"/>
        </svg>
        <svg class="theme-icon-sun" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="12" r="4"/>
            <path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/>
        </svg>
    </button>

    <main>
        <?= $content ?? '' ?>
    </main>

<script>
// Ikon mata buatan sendiri agar muncul di semua browser
(function () {
    var mata = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
    document.querySelectorAll('.auth-card input[type="password"]').forEach(function (input) {
        var bungkus = document.createElement('div');
        var tombol = document.createElement('button');
        bungkus.className = 'password-wrap';
        tombol.type = 'button';
        tombol.className = 'password-eye';
        input.parentNode.insertBefore(bungkus, input);
        bungkus.append(input, tombol);

        function gambar() {
            var terlihat = input.type === 'text';
            tombol.innerHTML = mata + (terlihat ? '<path d="M4 4l16 16"/>' : '') + '</svg>';
            tombol.setAttribute('aria-label', terlihat ? 'Sembunyikan password' : 'Tampilkan password');
        }
        tombol.addEventListener('click', function () {
            input.type = input.type === 'password' ? 'text' : 'password';
            gambar();
        });
        gambar();
    });
})();
</script>
</body>
</html>