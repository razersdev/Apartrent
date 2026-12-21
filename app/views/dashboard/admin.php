
<?php

require_once BASE_PATH . '/app/Core/Auth.php';

// Proteksi dashboard Administrator

$user = Auth::user();

// ==========================================
// STATISTIK UNIT
// ==========================================

$totalUnit = (int) ($unitStatistics['total_unit'] ?? 0);
$unitTersedia = (int) ($unitStatistics['unit_tersedia'] ?? 0);
$unitTerisi = (int) ($unitStatistics['unit_terisi'] ?? 0);
$unitPerawatan = (int) ($unitStatistics['unit_perawatan'] ?? 0);

// ==========================================
// STATISTIK PENGGUNA, PENYEWA, KONTRAK
// ==========================================

$totalPengguna = (int) ($totalPengguna ?? 0);
$totalPenyewa = (int) ($totalPenyewa ?? 0);
$totalKontrakAktif = (int) ($totalKontrakAktif ?? 0);

$pageTitle = 'Dashboard Administrator - ApartRent';

ob_start();

?>

<section class="admin-dashboard">

    <header class="dashboard-header">

        <div>
            <h1>Dashboard Administrator</h1>
            <p>Panel administrasi ApartRent</p>
        </div>

        <div class="admin-profile">
            <span>Administrator</span>

            <strong>
                <?= htmlspecialchars($user['nama']) ?>
            </strong>
        </div>

    </header>


    <!-- WELCOME -->

    <section class="dashboard-welcome">

        <h2>
            Selamat Datang,
            <?= htmlspecialchars($user['nama']) ?>!
        </h2>

        <p>
            Kelola sistem manajemen sewa apartemen
            melalui dashboard Administrator.
        </p>

    </section>


    <!-- STATISTIK DASHBOARD -->

    <section class="dashboard-statistics">

        <!-- TOTAL UNIT -->

        <div class="stat-card">

            <h3>Total Unit</h3>

            <p><?= $totalUnit ?></p>

            <span>Seluruh unit apartemen</span>

        </div>


        <!-- UNIT TERSEDIA -->

        <div class="stat-card">

            <h3>Unit Tersedia</h3>

            <p><?= $unitTersedia ?></p>

            <span>Unit siap disewakan</span>

        </div>


        <!-- UNIT TERISI -->

        <div class="stat-card">

            <h3>Unit Terisi</h3>

            <p><?= $unitTerisi ?></p>

            <span>Unit sedang disewa</span>

        </div>


        <!-- UNIT PERAWATAN -->

        <div class="stat-card">

            <h3>Unit Perawatan</h3>

            <p><?= $unitPerawatan ?></p>

            <span>Unit dalam perawatan</span>

        </div>


        <!-- TOTAL PENGGUNA -->

        <div class="stat-card">

            <h3>Total Pengguna</h3>

            <p><?= $totalPengguna ?></p>

            <span>Seluruh akun pengguna</span>

        </div>


        <!-- TOTAL PENYEWA -->

        <div class="stat-card">

            <h3>Total Penyewa</h3>

            <p><?= $totalPenyewa ?></p>

            <span>Data penyewa apartemen</span>

        </div>


        <!-- KONTRAK AKTIF -->

        <div class="stat-card">

            <h3>Kontrak Aktif</h3>

            <p><?= $totalKontrakAktif ?></p>

            <span>Kontrak yang sedang aktif</span>

        </div>

    </section>


    <!-- MENU DASHBOARD -->

    <section class="dashboard-menu">

        <a href="<?= BASE_URL ?>/unit" class="dashboard-card">

            <h3>Manajemen Unit</h3>

            <p>
                Melihat dan mengelola data unit apartemen.
            </p>

        </a>


        <a href="<?= BASE_URL ?>/pengguna" class="dashboard-card">

            <h3>Manajemen Pengguna</h3>

            <p>
                Mengelola akun Administrator dan Pengelola.
            </p>

        </a>


        <a href="<?= BASE_URL ?>/admin/apartemen" class="dashboard-card">

            <h3>Data Apartemen</h3>

            <p>
                Melihat dan mengelola informasi apartemen.
            </p>

        </a>


        <a href="<?= BASE_URL ?>/admin/laporan" class="dashboard-card">

            <h3>Laporan</h3>

            <p>
                Melihat laporan operasional apartemen.
            </p>

        </a>

    </section>


    <!-- LOGOUT -->

    <div class="dashboard-logout">

        <a href="<?= BASE_URL ?>/logout">
            Keluar
        </a>

    </div>

</section>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
