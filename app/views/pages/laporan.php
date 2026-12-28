
<?php

// ==========================================
// HALAMAN LAPORAN ADMINISTRATOR
// ==========================================

require_once BASE_PATH . '/app/Core/Auth.php';
require_once BASE_PATH . '/app/Core/Session.php';


$pageTitle = 'Laporan Administrator';

// ==========================================
// HELPER
// ==========================================

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
};

$formatRupiah = static function ($nominal): string {
    return 'Rp ' . number_format(
        (float) ($nominal ?? 0),
        0,
        ',',
        '.'
    );
};

$formatTanggal = static function ($tanggal): string {
    if (empty($tanggal)) {
        return '-';
    }

    try {
        return (new DateTime($tanggal))->format('d-m-Y');
    } catch (Throwable $e) {
        return '-';
    }
};

$formatTanggalWaktu = static function ($tanggal): string {
    if (empty($tanggal)) {
        return '-';
    }

    try {
        return (new DateTime($tanggal))->format('d-m-Y H:i');
    } catch (Throwable $e) {
        return '-';
    }
};

$statistikKontrak = $statistikLaporan['kontrak'] ?? [];
$statistikTagihan = $statistikLaporan['tagihan'] ?? [];
$statistikPembayaran = $statistikLaporan['pembayaran'] ?? [];
$statistikPerawatan = $statistikLaporan['perawatan'] ?? [];

$laporanKontrak = $detailLaporan['kontrak'] ?? [];
$laporanTagihan = $detailLaporan['tagihan'] ?? [];
$laporanPembayaran = $detailLaporan['pembayaran'] ?? [];
$laporanPerawatan = $detailLaporan['perawatan'] ?? [];
$laporanAktivitas = $detailLaporan['aktivitas'] ?? [];

$tanggalMulai = $dataLaporan['filter']['tanggal_mulai'] ?? '';
$tanggalSelesai = $dataLaporan['filter']['tanggal_selesai'] ?? '';

// ==========================================
// MEMULAI BUFFER KONTEN
// ==========================================

ob_start();

?>

<div class="laporan-page">

    <!-- ================================== -->
    <!-- HEADER HALAMAN -->
    <!-- ================================== -->

    <div class="laporan-header">

        <div class="laporan-header-info">

            <span class="laporan-eyebrow">
                ADMINISTRATOR
            </span>

            <h1>Laporan ApartRent</h1>

            <p>
                Ringkasan informasi kontrak, tagihan, pembayaran,
                perawatan, dan aktivitas sistem.
            </p>

        </div>

    </div>

    <!-- ================================== -->
    <!-- FILTER TANGGAL -->
    <!-- ================================== -->

    <section class="laporan-filter">

        <div class="laporan-section-heading">

            <div>
                <h2>Filter Periode</h2>

                <p>
                    Tentukan rentang tanggal untuk melihat laporan.
                </p>
            </div>

        </div>

        <form
            action="<?= BASE_URL ?>/admin/laporan"
            method="GET"
            class="laporan-filter-form"
        >

            <div class="laporan-filter-field">

                <label for="tanggal_mulai">
                    Tanggal Mulai
                </label>

                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="<?= $escape($tanggalMulai) ?>"
                >

            </div>

            <div class="laporan-filter-field">

                <label for="tanggal_selesai">
                    Tanggal Selesai
                </label>

                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="<?= $escape($tanggalSelesai) ?>"
                >

            </div>

            <div class="laporan-filter-actions">

                <button type="submit" class="btn-laporan-filter">
                    Terapkan Filter
                </button>

                <a
                    href="<?= BASE_URL ?>/admin/laporan"
                    class="btn-laporan-reset"
                >
                    Reset
                </a>

                <?php
                $urlPdf = BASE_URL . '/admin/laporan/pdf';

                $paramsPdf = [];

                if ($tanggalMulai !== '') {
                    $paramsPdf['tanggal_mulai'] = $tanggalMulai;
                }

                if ($tanggalSelesai !== '') {
                    $paramsPdf['tanggal_selesai'] = $tanggalSelesai;
                }

                if (!empty($paramsPdf)) {
                    $urlPdf .= '?' . http_build_query($paramsPdf);
                }
                ?>

                <a
                    href="<?= $escape($urlPdf) ?>"
                    class="btn-laporan-filter"
                >
                    Cetak PDF
                </a>

            </div>

        </form>

    </section>

    <!-- ================================== -->
    <!-- STATISTIK KONTRAK -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Statistik Kontrak</h2>

                <p>Ringkasan status kontrak penyewaan.</p>
            </div>

        </div>

        <div class="laporan-stat-grid">

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Total Kontrak
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikKontrak['total_kontrak'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Kontrak Aktif
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikKontrak['kontrak_aktif'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Kontrak Draf
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikKontrak['kontrak_draf'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Kontrak Selesai
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikKontrak['kontrak_selesai'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Kontrak Dibatalkan
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikKontrak['kontrak_dibatalkan'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

        </div>

    </section>

    <!-- ================================== -->
    <!-- STATISTIK TAGIHAN -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Statistik Tagihan</h2>

                <p>Ringkasan tagihan penyewaan apartemen.</p>
            </div>

        </div>

        <div class="laporan-stat-grid">

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Total Tagihan
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikTagihan['total_tagihan'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Total Nilai Tagihan
                </span>

                <strong class="laporan-stat-money">
                    <?= $formatRupiah(
                        $statistikTagihan['total_nilai_tagihan'] ?? 0
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Tagihan Lunas
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikTagihan['tagihan_lunas'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Belum Dibayar
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikTagihan['tagihan_belum_dibayar'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Terlambat
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikTagihan['tagihan_terlambat'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

        </div>

    </section>

    <!-- ================================== -->
    <!-- STATISTIK PEMBAYARAN -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Statistik Pembayaran</h2>

                <p>Ringkasan pemasukan dari pembayaran penyewa.</p>
            </div>

        </div>

        <div class="laporan-stat-grid">

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Total Transaksi
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikPembayaran['total_transaksi'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card laporan-stat-highlight">

                <span class="laporan-stat-label">
                    Total Pemasukan
                </span>

                <strong class="laporan-stat-money">
                    <?= $formatRupiah(
                        $statistikPembayaran['total_pemasukan'] ?? 0
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Pembayaran Tunai
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikPembayaran['pembayaran_tunai'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Pembayaran Transfer
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikPembayaran['pembayaran_transfer'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

        </div>

    </section>

    <!-- ================================== -->
    <!-- STATISTIK PERAWATAN -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Statistik Perawatan</h2>

                <p>Ringkasan laporan perawatan unit.</p>
            </div>

        </div>

        <div class="laporan-stat-grid">

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Total Perawatan
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikPerawatan['total_perawatan'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Baru
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikPerawatan['perawatan_baru'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Diproses
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikPerawatan['perawatan_diproses'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

            <div class="laporan-stat-card">

                <span class="laporan-stat-label">
                    Selesai
                </span>

                <strong>
                    <?= number_format(
                        (int) ($statistikPerawatan['perawatan_selesai'] ?? 0),
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>

            </div>

        </div>

    </section>

    <!-- ================================== -->
    <!-- DETAIL LAPORAN KONTRAK -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Data Kontrak</h2>

                <p>Daftar kontrak penyewaan apartemen.</p>
            </div>

            <span class="laporan-count">
                <?= count($laporanKontrak) ?> Data
            </span>

        </div>

        <div class="laporan-table-wrapper">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Kontrak</th>
                        <th>Nama Penyewa</th>
                        <th>Unit</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Selesai</th>
                        <th>Harga Sewa</th>
                        <th>Deposit</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($laporanKontrak)): ?>

                        <tr>
                            <td colspan="9" class="laporan-empty">
                                Belum ada data kontrak.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($laporanKontrak as $index => $kontrak): ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td><?= $escape($kontrak['no_kontrak'] ?? '-') ?></td>

                                <td><?= $escape($kontrak['nama_penyewa'] ?? '-') ?></td>

                                <td><?= $escape($kontrak['no_unit'] ?? '-') ?></td>

                                <td><?= $formatTanggal($kontrak['tgl_mulai'] ?? null) ?></td>

                                <td><?= $formatTanggal($kontrak['tgl_selesai'] ?? null) ?></td>

                                <td><?= $formatRupiah($kontrak['harga_sewa'] ?? 0) ?></td>

                                <td><?= $formatRupiah($kontrak['deposit'] ?? 0) ?></td>

                                <td>
                                    <span class="laporan-status">
                                        <?= $escape($kontrak['status'] ?? '-') ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- ================================== -->
    <!-- DETAIL LAPORAN TAGIHAN -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Data Tagihan</h2>

                <p>Daftar tagihan penyewaan apartemen.</p>
            </div>

            <span class="laporan-count">
                <?= count($laporanTagihan) ?> Data
            </span>

        </div>

        <div class="laporan-table-wrapper">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Kontrak</th>
                        <th>Nama Penyewa</th>
                        <th>Unit</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($laporanTagihan)): ?>

                        <tr>
                            <td colspan="8" class="laporan-empty">
                                Belum ada data tagihan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($laporanTagihan as $index => $tagihan): ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td><?= $escape($tagihan['no_kontrak'] ?? '-') ?></td>

                                <td><?= $escape($tagihan['nama_penyewa'] ?? '-') ?></td>

                                <td><?= $escape($tagihan['no_unit'] ?? '-') ?></td>

                                <td><?= $formatTanggal($tagihan['periode'] ?? null) ?></td>

                                <td><?= $formatRupiah($tagihan['jumlah'] ?? 0) ?></td>

                                <td><?= $formatTanggal($tagihan['jatuh_tempo'] ?? null) ?></td>

                                <td>
                                    <span class="laporan-status">
                                        <?= $escape($tagihan['status'] ?? '-') ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- ================================== -->
    <!-- DETAIL LAPORAN PEMBAYARAN -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Data Pembayaran</h2>

                <p>Daftar transaksi pembayaran penyewa.</p>
            </div>

            <span class="laporan-count">
                <?= count($laporanPembayaran) ?> Data
            </span>

        </div>

        <div class="laporan-table-wrapper">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Kontrak</th>
                        <th>Nama Penyewa</th>
                        <th>Unit</th>
                        <th>Tanggal Bayar</th>
                        <th>Jumlah Bayar</th>
                        <th>Metode</th>
                        <th>No. Referensi</th>
                        <th>Petugas</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($laporanPembayaran)): ?>

                        <tr>
                            <td colspan="9" class="laporan-empty">
                                Belum ada data pembayaran.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($laporanPembayaran as $index => $pembayaran): ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td><?= $escape($pembayaran['no_kontrak'] ?? '-') ?></td>

                                <td><?= $escape($pembayaran['nama_penyewa'] ?? '-') ?></td>

                                <td><?= $escape($pembayaran['no_unit'] ?? '-') ?></td>

                                <td><?= $formatTanggal($pembayaran['tgl_bayar'] ?? null) ?></td>

                                <td><?= $formatRupiah($pembayaran['jumlah_bayar'] ?? 0) ?></td>

                                <td><?= $escape($pembayaran['metode'] ?? '-') ?></td>

                                <td><?= $escape($pembayaran['no_referensi'] ?? '-') ?></td>

                                <td><?= $escape($pembayaran['nama_petugas'] ?? '-') ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- ================================== -->
    <!-- DETAIL LAPORAN PERAWATAN -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Data Perawatan</h2>

                <p>Daftar laporan perawatan unit apartemen.</p>
            </div>

            <span class="laporan-count">
                <?= count($laporanPerawatan) ?> Data
            </span>

        </div>

        <div class="laporan-table-wrapper">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Unit</th>
                        <th>Nama Penyewa</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Tanggal Lapor</th>
                        <th>Tanggal Selesai</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($laporanPerawatan)): ?>

                        <tr>
                            <td colspan="8" class="laporan-empty">
                                Belum ada data perawatan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($laporanPerawatan as $index => $perawatan): ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td><?= $escape($perawatan['no_unit'] ?? '-') ?></td>

                                <td><?= $escape($perawatan['nama_penyewa'] ?? '-') ?></td>

                                <td><?= $escape($perawatan['judul'] ?? '-') ?></td>

                                <td><?= $escape($perawatan['deskripsi'] ?? '-') ?></td>

                                <td>
                                    <span class="laporan-status">
                                        <?= $escape($perawatan['status'] ?? '-') ?>
                                    </span>
                                </td>

                                <td><?= $formatTanggalWaktu($perawatan['tgl_lapor'] ?? null) ?></td>

                                <td><?= $formatTanggalWaktu($perawatan['tgl_selesai'] ?? null) ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

    <!-- ================================== -->
    <!-- DETAIL LOG AKTIVITAS -->
    <!-- ================================== -->

    <section class="laporan-section">

        <div class="laporan-section-heading">

            <div>
                <h2>Log Aktivitas</h2>

                <p>Riwayat aktivitas pengguna dalam sistem.</p>
            </div>

            <span class="laporan-count">
                <?= count($laporanAktivitas) ?> Data
            </span>

        </div>

        <div class="laporan-table-wrapper">

            <table class="laporan-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Peran</th>
                        <th>Aktivitas</th>
                        <th>Nama Tabel</th>
                        <th>ID Data</th>
                        <th>Waktu</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($laporanAktivitas)): ?>

                        <tr>
                            <td colspan="7" class="laporan-empty">
                                Belum ada data aktivitas.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($laporanAktivitas as $index => $aktivitas): ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td><?= $escape($aktivitas['nama_pengguna'] ?? '-') ?></td>

                                <td><?= $escape($aktivitas['peran'] ?? '-') ?></td>

                                <td><?= $escape($aktivitas['aksi'] ?? '-') ?></td>

                                <td><?= $escape($aktivitas['nama_tabel'] ?? '-') ?></td>

                                <td><?= $escape($aktivitas['id_data'] ?? '-') ?></td>

                                <td><?= $formatTanggalWaktu($aktivitas['waktu'] ?? null) ?></td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</div>

<?php

// ==========================================
// MENYIMPAN KONTEN DAN MEMUAT LAYOUT
// ==========================================

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';
