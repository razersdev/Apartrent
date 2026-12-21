
<?php


require_once BASE_PATH . '/app/views/partials/app-icon.php';

$user = Auth::user();

$namaPengelola = $user['nama'] ?? 'Pengelola';

$pageTitle = 'Dashboard Pengelola';

// ==========================================
// RINGKASAN DATA NYATA DARI DATABASE
// ==========================================

$jumlahUnitTersedia = $jumlahUnitTersedia ?? 0;
$jumlahPenyewa = $jumlahPenyewa ?? 0;
$kontrakDrafList = $kontrakDrafList ?? [];
$jumlahKontrakDraf = $jumlahKontrakDraf ?? 0;
$tagihanTerlambat = $tagihanTerlambat ?? 0;
$tagihanBelumLunas = $tagihanBelumLunas ?? 0;
$tagihanTerdekat = $tagihanTerdekat ?? null;
$perawatanBaru = $perawatanBaru ?? 0;

// ==========================================
// KONTEN DASHBOARD
// ==========================================

ob_start();

?>

<!-- BUTUH TINDAKAN -->
<section class="manager-action-panel">
    <div class="manager-action-heading">
        <h3>Butuh Tindakan</h3>
        <p>Hal-hal yang menunggu diproses oleh Pengelola.</p>
    </div>

    <div class="manager-action-grid">
        <div class="manager-action-card">
            <span class="manager-action-count"><?= (int) $jumlahKontrakDraf ?></span>
            <h4>Pengajuan Kontrak</h4>
            <p>Kontrak berstatus Draf yang menunggu persetujuan.</p>

            <?php foreach ($kontrakDrafList as $kontrak): ?>
                <p class="manager-action-detail">
                    <?= htmlspecialchars($kontrak['no_kontrak'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                    — <?= htmlspecialchars($kontrak['nama_penyewa'] ?? 'Penyewa', ENT_QUOTES, 'UTF-8') ?>
                    — Unit <?= htmlspecialchars($kontrak['no_unit'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endforeach; ?>

            <a href="<?= BASE_URL ?>/pengelola/kontrak">Tinjau Pengajuan →</a>
        </div>

        <div class="manager-action-card">
            <span class="manager-action-count<?= $tagihanTerlambat > 0 ? ' is-danger' : '' ?>"><?= (int) $tagihanTerlambat ?></span>
            <h4>Tagihan Terlambat</h4>
            <p>
                dari <?= (int) $tagihanBelumLunas ?> tagihan yang belum lunas.
                <?php if ($tagihanTerdekat): ?>
                    Jatuh tempo terdekat: <?= htmlspecialchars(date('d/m/Y', strtotime($tagihanTerdekat['jatuh_tempo'])), ENT_QUOTES, 'UTF-8') ?>.
                <?php endif; ?>
            </p>
            <a href="<?= BASE_URL ?>/pengelola/tagihan">Kelola Tagihan →</a>
        </div>

        <div class="manager-action-card">
            <span class="manager-action-count"><?= (int) $perawatanBaru ?></span>
            <h4>Perawatan Baru</h4>
            <p>Laporan perawatan yang belum ditangani.</p>
            <a href="<?= BASE_URL ?>/pengelola/perawatan">Lihat Perawatan →</a>
        </div>

        <div class="manager-action-card">
            <span class="manager-action-count"><?= (int) $jumlahUnitTersedia ?></span>
            <h4>Unit Tersedia</h4>
            <p>Unit yang siap disewakan saat ini.</p>
            <a href="<?= BASE_URL ?>/pengelola/unit">Lihat Unit →</a>
        </div>
    </div>
</section>

<div class="manager-action-heading">
        <h3>Manajemen</h3>
        <p>Halaman pengelolaan data apartemen.</p>
    </div>

    <div class="dashboard-grid">

    <!-- MANAJEMEN KONTRAK -->
    <div class="dashboard-card">

        <div class="card-icon"><?= appIcon('file') ?></div>

        <h3>Manajemen Kontrak</h3>

        <p>
            Kelola kontrak penyewaan, buat kontrak baru,
            dan aktifkan kontrak penyewa.
        </p>

        <a href="<?= BASE_URL ?>/pengelola/kontrak">
            Kelola Kontrak →
        </a>

    </div>

    <!-- MANAJEMEN UNIT -->
    <div class="dashboard-card">

        <div class="card-icon"><?= appIcon('building') ?></div>

        <h3>Manajemen Unit</h3>

        <p>
            Kelola informasi dan ketersediaan unit apartemen.
            Saat ini ada <strong><?= $jumlahUnitTersedia ?> unit</strong> yang tersedia.
        </p>

        <a href="<?= BASE_URL ?>/pengelola/unit">
            Kelola Unit →
        </a>

    </div>

    <!-- MANAJEMEN PENYEWA -->
    <div class="dashboard-card">

        <div class="card-icon"><?= appIcon('users') ?></div>

        <h3>Data Penyewa</h3>

        <p>
            Lihat dan kelola data penyewa ApartRent.
            Total <strong><?= $jumlahPenyewa ?> penyewa</strong> terdaftar.
        </p>

        <a href="<?= BASE_URL ?>/pengelola/penyewa">
            Kelola Penyewa →
        </a>

    </div>

    <!-- MANAJEMEN TAGIHAN -->
    <div class="dashboard-card">

        <div class="card-icon"><?= appIcon('wallet') ?></div>

        <h3>Manajemen Tagihan</h3>

        <p>
            Pantau tagihan dan status pembayaran penyewa.
            Ada <strong><?= $tagihanBelumLunas ?> tagihan</strong> yang belum lunas.
        </p>

        <a href="<?= BASE_URL ?>/pengelola/tagihan">
            Kelola Tagihan →
        </a>

    </div>

</div>

<?php

$content = ob_get_clean();

// ==========================================
// MEMUAT LAYOUT DASHBOARD
// ==========================================

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
