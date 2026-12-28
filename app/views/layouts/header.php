
<?php
require_once BASE_PATH . '/app/Core/Auth.php';

$baseUrl = BASE_URL;
$isLoggedIn = Auth::check();
$user = $isLoggedIn ? Auth::user() : null;
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$currentPath = rtrim($currentPath, '/') ?: '/';
?>

<header class="main-header">
    <div class="container header-container">

        <!-- Logo -->
        <a href="<?= $baseUrl ?>/" class="logo">
            <span class="logo-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v17"/><path d="M14 10h4a1 1 0 0 1 1 1v10"/><path d="M3 21h18"/><path d="M7.5 7.5h2M10.5 7.5h2M7.5 11h2M10.5 11h2M7.5 14.5h2M15.5 14h2"/><path d="M9.5 21v-3h2v3"/></svg></span>
            <span class="logo-text">ApartRent</span>
        </a>

        <button
            type="button"
            class="menu-toggle"
            aria-label="Buka menu navigasi"
            aria-expanded="false"
            aria-controls="mobile-navigation"
        >
            <span></span><span></span><span></span>
        </button>

        <div class="mobile-navigation" id="mobile-navigation">
        <!-- Navigasi Publik -->
        <nav class="navbar">
            <a href="<?= $baseUrl ?>/" class="nav-link <?= $currentPath === rtrim($baseUrl, '/') . '/' || $currentPath === '/' ? 'active' : '' ?>">
                Beranda
            </a>

            <a href="<?= $baseUrl ?>/apartemen" class="nav-link <?= in_array($currentPath, [rtrim($baseUrl, '/') . '/apartemen', rtrim($baseUrl, '/') . '/unit'], true) ? 'active' : '' ?>">
                Apartemen
            </a>

            <a href="<?= $baseUrl ?>/tentang" class="nav-link <?= $currentPath === rtrim($baseUrl, '/') . '/tentang' ? 'active' : '' ?>">
                Tentang Kami
            </a>

            <a href="<?= $baseUrl ?>/#kontak" class="nav-link">
                Kontak
            </a>
        </nav>

        <!-- Navigasi Auth -->
        <div class="header-actions">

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

            <?php if (!$isLoggedIn): ?>

                <a href="<?= $baseUrl ?>/masuk" class="btn-login">
                    Masuk
                </a>

                <a href="<?= $baseUrl ?>/daftar" class="btn-register">
                    Daftar
                </a>

            <?php else: ?>

                <?php
                $role = $user['peran'] ?? '';
                ?>

                <?php if ($role === 'Penyewa'): ?>

                    <a href="<?= $baseUrl ?>/dashboard/penyewa"
                       class="btn-login">
                        Dashboard
                    </a>

                <?php elseif ($role === 'Pengelola'): ?>

                    <a href="<?= $baseUrl ?>/dashboard/pengelola"
                       class="btn-login">
                        Dashboard
                    </a>

                <?php endif; ?>

                <a href="<?= $baseUrl ?>/keluar"
                   class="btn-register">
                    Keluar
                </a>

            <?php endif; ?>

        </div>
        </div><!-- /.mobile-navigation -->

    </div>
</header>
