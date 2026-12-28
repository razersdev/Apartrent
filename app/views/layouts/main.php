<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script>
        try {
            if (localStorage.getItem('apartrent-theme') === 'dark') {
                document.documentElement.dataset.theme = 'dark';
            }
        } catch (error) {}
    </script>

    <title><?= htmlspecialchars($pageTitle ?? 'ApartRent') ?></title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=103">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/header.css?v=106">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/landing.css?v=109">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/unit.css?v=102">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/penyewaan.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/tagihan.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/tagihan-saya.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/pembayaran-saya.css?v=1">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/pengajuan-berhasil.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/mobile.css?v=2">
    <!-- FOOTER CSS: DIMUAT PALING AKHIR -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/footer.css?v=9">

    <!-- THEME CSS HARUS PALING AKHIR -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.css?v=14">
    
    <!-- GSAP + SCROLLTRIGGER -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" defer></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" defer></script>

    <!-- LENIS SMOOTH SCROLL -->
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.42/bundled/lenis.min.js" defer></script>

    <!-- JAVASCRIPT APARTRENT -->
    <script src="<?= BASE_URL ?>/js/app.js?v=4" defer></script>
    <script src="<?= BASE_URL ?>/js/theme.js?v=3" defer></script>
    <script src="<?= BASE_URL ?>/js/scroll-effects.js?v=1" defer></script>

</head>

<body>

    <?php require BASE_PATH . '/app/views/layouts/header.php'; ?>

    <main>
        <?= $content ?? '' ?>
    </main>

    <?php require BASE_PATH . '/app/views/layouts/footer.php'; ?>

    <?php
    $toastSuccess = Session::get('flash_success');
    $toastError = Session::get('flash_error');

    if ($toastSuccess || $toastError):
        Session::set('flash_success', null);
        Session::set('flash_error', null);
    ?>

        <div class="app-toast-container" aria-live="polite">

            <?php if ($toastSuccess): ?>
                <div class="app-toast app-toast-success" role="status">
                    <?= htmlspecialchars($toastSuccess, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <?php if ($toastError): ?>
                <div class="app-toast app-toast-error" role="alert">
                    <?= htmlspecialchars($toastError, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

        </div>

        <script>
            document.querySelectorAll('.app-toast').forEach(function (toast) {

                function hideToast() {
                    toast.classList.add('is-hiding');

                    setTimeout(function () {
                        toast.remove();
                    }, 320);
                }

                toast.addEventListener('click', hideToast);
                setTimeout(hideToast, 4000);

            });
        </script>

    <?php endif; ?>

</body>
</html>