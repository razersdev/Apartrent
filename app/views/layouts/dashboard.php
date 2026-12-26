<?php

require_once BASE_PATH . '/app/Core/Auth.php';
require_once BASE_PATH . '/app/views/partials/app-icon.php';

$user = Auth::user();
$role = $user['peran'] ?? 'Penyewa';

$dashboardUrl = match ($role) {
    'Administrator' => BASE_URL . '/dashboard/admin',
    'Pengelola'     => BASE_URL . '/dashboard/pengelola',
    default         => BASE_URL . '/dashboard/penyewa',
};

$menus = match ($role) {

    // ======================================
    // ADMINISTRATOR
    // ======================================

    'Administrator' => [
        ['label' => 'Dashboard', 'icon' => 'home', 'url' => $dashboardUrl],
        ['label' => 'Pengguna', 'icon' => 'users', 'url' => BASE_URL . '/pengguna'],
        ['label' => 'Apartemen', 'icon' => 'building', 'url' => BASE_URL . '/admin/apartemen'],
        ['label' => 'Unit', 'icon' => 'grid', 'url' => BASE_URL . '/admin/unit'],
        ['label' => 'Laporan', 'icon' => 'chart', 'url' => BASE_URL . '/admin/laporan'],
    ],

    // ======================================
    // PENGELOLA
    // ======================================

    'Pengelola' => [
        ['label' => 'Dashboard', 'icon' => 'home', 'url' => $dashboardUrl],
        ['label' => 'Unit', 'icon' => 'grid', 'url' => BASE_URL . '/pengelola/unit'],
        ['label' => 'Penyewa', 'icon' => 'users', 'url' => BASE_URL . '/pengelola/penyewa'],
        ['label' => 'Kontrak', 'icon' => 'file', 'url' => BASE_URL . '/pengelola/kontrak'],
        ['label' => 'Tagihan', 'icon' => 'receipt', 'url' => BASE_URL . '/pengelola/tagihan'],
        ['label' => 'Pembayaran', 'icon' => 'wallet', 'url' => BASE_URL . '/pengelola/pembayaran'],
        ['label' => 'Perawatan', 'icon' => 'wrench', 'url' => BASE_URL . '/pengelola/perawatan'],
        ['label' => 'Laporan', 'icon' => 'chart', 'url' => BASE_URL . '/pengelola/laporan'],
    ],

    // ======================================
    // PENYEWA
    // ======================================

    default => [
        ['label' => 'Dashboard', 'icon' => 'home', 'url' => $dashboardUrl],
        ['label' => 'Jelajahi Unit', 'icon' => 'building', 'url' => BASE_URL . '/penyewa/unit'],
        ['label' => 'Kontrak Saya', 'icon' => 'file', 'url' => BASE_URL . '/penyewa/kontrak'],
        ['label' => 'Tagihan Saya', 'icon' => 'receipt', 'url' => BASE_URL . '/tagihan-saya'],
        ['label' => 'Profil', 'icon' => 'user', 'url' => BASE_URL . '/penyewa/profil'],
    ],
};

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle ?? 'ApartRent Dashboard') ?>
    </title>

    <!-- CSS UTAMA -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css?v=103">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/dashboard.css?v=108">
    <script>
        try {
            if (localStorage.getItem('apartrent-theme') === 'dark') {
                document.documentElement.dataset.theme = 'dark';
            }
        } catch (error) {}
    </script>
    <script src="<?= BASE_URL ?>/js/theme.js?v=3" defer></script>
    <?php if (!empty($loadUnitCss)): ?>
        <script src="<?= BASE_URL ?>/js/app.js?v=4" defer></script>
    <?php endif; ?>

    <!-- CSS TAGIHAN SAYA PENYEWA -->
    <?php if (($pageTitle ?? '') === 'Tagihan Saya'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/tagihan-saya.css?v=3">
    <?php endif; ?>

    <?php if (($pageTitle ?? '') === 'Pembayaran Tagihan'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/pembayaran-saya.css?v=3">
    <?php endif; ?>

    <?php if (($pageTitle ?? '') === 'Invoice Tagihan'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/invoice-saya.css?v=1">
    <?php endif; ?>

    <!-- CSS KONTRAK SAYA PENYEWA -->
    <?php if (($pageTitle ?? '') === 'Kontrak Saya'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/kontrak-saya.css?v=1">
    <?php endif; ?>

    <!-- CSS DETAIL UNIT -->
    <?php if (!empty($loadUnitCss)): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/unit.css?v=102">
    <?php endif; ?>

    <!-- CSS ADMIN MANAJEMEN UNIT DAN PENYEWA -->
    <?php if (
        in_array($pageTitle ?? '', [
            'Manajemen Unit',
            'Manajemen Penyewa'
        ], true)
    ): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/unit-admin.css?v=1">
    <?php endif; ?>

    <?php if (($pageTitle ?? '') === 'Profil Apartemen'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/profil-apartemen.css?v=1">
    <?php endif; ?>

    <!-- CSS LANDING PAGE PENYEWA -->
    <?php if (!empty($loadLandingCss)): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/landing.css?v=110">
    <?php endif; ?>

    <!-- CSS FORM PENYEWAAN -->
    <?php if (!empty($loadRentalCss)): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/penyewaan.css?v=1">
    <?php endif; ?>

    <!-- CSS PENGAJUAN BERHASIL -->
    <?php if (!empty($loadSubmissionCss)): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/pengajuan-berhasil.css?v=99">
    <?php endif; ?>

    <!-- CSS MANAJEMEN KONTRAK -->
    <?php if (($pageTitle ?? '') === 'Manajemen Kontrak'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/contract.css?v=1">
    <?php endif; ?>

    <!-- CSS MANAJEMEN PENGGUNA -->
    <?php if (($pageTitle ?? '') === 'Manajemen Pengguna'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/pengguna.css?v=1">
    <?php endif; ?>

    <!-- CSS MANAJEMEN TAGIHAN DAN FORM PEMBAYARAN -->
    <?php if (
        in_array($pageTitle ?? '', [
            'Manajemen Tagihan',
            'Catat Pembayaran'
        ], true)
    ): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/tagihan.css?v=2">
    <?php endif; ?>

    <!-- CSS RIWAYAT PEMBAYARAN -->
    <?php if (($pageTitle ?? '') === 'Riwayat Pembayaran'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/pembayaran.css?v=1">
    <?php endif; ?>

    <?php if (($pageTitle ?? '') === 'Profil Saya'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/profil-saya.css?v=1">
    <?php endif; ?>

    <!-- CSS MANAJEMEN PERAWATAN -->
    <?php if (($pageTitle ?? '') === 'Manajemen Perawatan'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/perawatan.css?v=1">
    <?php endif; ?>

    <!-- CSS LAPORAN ADMINISTRATOR -->
    <?php if (($pageTitle ?? '') === 'Laporan Administrator'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/laporan.css?v=1">
    <?php endif; ?>

    <!-- CSS LAPORAN PENGELOLA -->
    <?php if (($pageTitle ?? '') === 'Laporan Pengelola'): ?>
        <link rel="stylesheet" href="<?= BASE_URL ?>/css/laporan-pengelola.css?v=2">
    <?php endif; ?>

    <!-- Tema harus dimuat terakhir agar override halaman spesifik -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/theme.css?v=15">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/dashboard-hidup.css?v=4">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/mobile.css?v=2">

</head>

<body class="dashboard-body <?= $role === 'Administrator' ? 'dashboard-admin' : '' ?>">

    <div class="dashboard-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">

            <div class="sidebar-brand">

                <div class="brand-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v17"/><path d="M14 10h4a1 1 0 0 1 1 1v10"/><path d="M3 21h18"/><path d="M7.5 7.5h2M10.5 7.5h2M7.5 11h2M10.5 11h2M7.5 14.5h2M15.5 14h2"/><path d="M9.5 21v-3h2v3"/></svg></div>

                <div class="brand-text">
                    <h2>ApartRent</h2>
                    <span>Apartment Management</span>
                </div>

            </div>

            <!-- PROFILE -->
            <div class="sidebar-profile">

                <div class="profile-avatar">
                    <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                </div>

                <div class="profile-info">

                    <strong>
                        <?= htmlspecialchars($user['nama'] ?? 'Pengguna') ?>
                    </strong>

                    <span>
                        <?= htmlspecialchars($role) ?>
                    </span>

                </div>

            </div>

            <!-- NAVIGATION -->
            <nav class="sidebar-navigation">

                <span class="menu-heading">MENU UTAMA</span>

                <?php foreach ($menus as $menu): ?>

                    <?php

                    $currentPath = parse_url(
                        $_SERVER['REQUEST_URI'] ?? '',
                        PHP_URL_PATH
                    );

                    $menuPath = parse_url(
                        $menu['url'],
                        PHP_URL_PATH
                    );

                    $isActive = (
                        $menuPath === $currentPath
                        || (
                            $menu['label'] === 'Kontrak'
                            && str_contains($currentPath, '/pengelola/kontrak')
                        )
                        || (
                            $menu['label'] === 'Tagihan Saya'
                            && str_contains($currentPath, '/pembayaran-saya')
                        )
                    );

                    ?>

                    <a
                        href="<?= htmlspecialchars($menu['url']) ?>"
                        class="sidebar-link <?= $isActive ? 'active' : '' ?>"
                        title="<?= htmlspecialchars($menu['label']) ?>"
                    >

                        <span class="menu-icon">
                            <?= appIcon($menu['icon']) ?>
                        </span>

                        <span>
                            <?= htmlspecialchars($menu['label']) ?>
                        </span>

                    </a>

                <?php endforeach; ?>

            </nav>

            <!-- LOGOUT -->
            <div class="sidebar-bottom">

                <a
                    href="<?= BASE_URL ?>/logout"
                    class="sidebar-link logout-link"
                    title="Logout"
                >

                    <span class="menu-icon"><?= appIcon('logout') ?></span>
                    <span>Logout</span>

                </a>

            </div>

        </aside>

        <!-- MAIN CONTENT -->
        <div class="dashboard-main">

            <!-- TOPBAR -->
            <header class="dashboard-topbar">

                <div class="topbar-heading">

                    <h1>
                        <?= htmlspecialchars($pageTitle ?? 'Dashboard') ?>
                    </h1>

                    <p>
                        <?php
                        $jam = (int) date('G');
                        $sapaan = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 19 ? 'Selamat sore' : 'Selamat malam'));
                        $namaDepan = strtok($user['nama'] ?? 'Pengguna', ' ') ?: 'Pengguna';
                        echo htmlspecialchars($sapaan . ', ' . $namaDepan, ENT_QUOTES, 'UTF-8');
                        ?>
                    </p>

                </div>

                <div class="topbar-user">

                    <button
                        type="button"
                        class="theme-toggle"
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

                    <span>
                        <?= htmlspecialchars($role) ?>
                    </span>

                    <strong>
                        <?= htmlspecialchars($user['nama'] ?? 'Pengguna') ?>
                    </strong>

                </div>

            </header>

            <!-- PAGE CONTENT -->
            <main class="dashboard-content">

                <?= $content ?? '' ?>

            </main>

            <!-- FOOTER -->
            <footer class="dashboard-footer">

                &copy; <?= date('Y') ?> ApartRent. All rights reserved.

            </footer>

        </div>

    </div>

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
                    setTimeout(function () { toast.remove(); }, 320);
                }
                toast.addEventListener('click', hideToast);
                setTimeout(hideToast, 4000);
            });
        </script>

    <?php endif; ?>

</body>
</html>