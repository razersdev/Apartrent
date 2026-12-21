
<?php

require_once BASE_PATH . '/app/Core/Auth.php';

// Pastikan pengguna sudah login dan memiliki role Administrator

$pageTitle = 'Dashboard Administrator - ApartRent';

ob_start();

?>

<section class="admin-dashboard">

    <header class="dashboard-header">
        <div>
            <h1>Dashboard Administrator</h1>
            <p>Selamat datang di panel administrasi ApartRent.</p>
        </div>

        <div class="admin-profile">
            <span>Administrator</span>
            <strong>
                <?= htmlspecialchars(Auth::user()['nama']) ?>
            </strong>
        </div>
    </header>

    <section class="dashboard-welcome">
        <h2>Selamat Datang, <?= htmlspecialchars(Auth::user()['nama']) ?>!</h2>
        <p>
            Kelola data apartemen, unit, pengguna, dan laporan
            melalui dashboard Administrator.
        </p>
    </section>

    <section class="dashboard-menu">

        <a href="<?= BASE_URL ?>/unit" class="dashboard-card">
            <h3>Manajemen Unit</h3>
            <p>Melihat dan mengelola data unit apartemen.</p>
        </a>

        <a href="<?= BASE_URL ?>/pengguna" class="dashboard-card">
            <h3>Manajemen Pengguna</h3>
            <p>Mengelola akun Administrator, Pengelola, dan Penyewa.</p>
        </a>

        <a href="#" class="dashboard-card">
            <h3>Data Apartemen</h3>
            <p>Melihat dan mengelola informasi apartemen.</p>
        </a>

        <a href="#" class="dashboard-card">
            <h3>Laporan</h3>
            <p>Melihat laporan dan informasi operasional.</p>
        </a>

    </section>

    <div class="dashboard-logout">
        <a href="<?= BASE_URL ?>/logout">Keluar</a>
    </div>

</section>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
