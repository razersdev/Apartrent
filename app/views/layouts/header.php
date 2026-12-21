
<?php
require_once BASE_PATH . '/app/Core/Auth.php';

$baseUrl = BASE_URL;
$isLoggedIn = Auth::check();
$user = $isLoggedIn ? Auth::user() : null;
?>

<header class="main-header">
    <div class="container header-container">

        <!-- Logo -->
        <a href="<?= $baseUrl ?>/" class="logo">
            <span class="logo-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21V4a1 1 0 0 1 1-1h7a1 1 0 0 1 1 1v17"/><path d="M14 10h4a1 1 0 0 1 1 1v10"/><path d="M3 21h18"/><path d="M7.5 7.5h2M10.5 7.5h2M7.5 11h2M10.5 11h2M7.5 14.5h2M15.5 14h2"/><path d="M9.5 21v-3h2v3"/></svg></span>
            <span class="logo-text">ApartRent</span>
        </a>

        <!-- Navigasi Publik -->
        <nav class="navbar">
            <a href="<?= $baseUrl ?>/" class="nav-link active">
                Beranda
            </a>

            <a href="<?= $baseUrl ?>/apartemen" class="nav-link">
                Apartemen
            </a>

            <a href="#tentang" class="nav-link">
                Tentang Kami
            </a>

            <a href="#kontak" class="nav-link">
                Kontak
            </a>
        </nav>

        <!-- Navigasi Auth -->
        <div class="header-actions">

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

    </div>
</header>
