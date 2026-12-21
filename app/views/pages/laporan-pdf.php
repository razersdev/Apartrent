
<?php

// ==========================================
// TEMPLATE PDF LAPORAN APARTRENT
// ==========================================

$escape = static function ($value): string {
    return htmlspecialchars(
        (string) ($value ?? '-'),
        ENT_QUOTES,
        'UTF-8'
    );
};

$rupiah = static function ($value): string {
    return 'Rp ' . number_format(
        (float) ($value ?? 0),
        0,
        ',',
        '.'
    );
};

$tanggal = static function ($value): string {
    if (empty($value)) {
        return '-';
    }

    try {
        return (new DateTime($value))->format('d-m-Y');
    } catch (Throwable $e) {
        return '-';
    }
};

$tanggalWaktu = static function ($value): string {
    if (empty($value)) {
        return '-';
    }

    try {
        return (new DateTime($value))->format('d-m-Y H:i');
    } catch (Throwable $e) {
        return '-';
    }
};

// Data statistik
$statistikKontrak = $statistikLaporan['kontrak'] ?? [];
$statistikTagihan = $statistikLaporan['tagihan'] ?? [];
$statistikPembayaran = $statistikLaporan['pembayaran'] ?? [];
$statistikPerawatan = $statistikLaporan['perawatan'] ?? [];

// Data detail
$laporanKontrak = $detailLaporan['kontrak'] ?? [];
$laporanTagihan = $detailLaporan['tagihan'] ?? [];
$laporanPembayaran = $detailLaporan['pembayaran'] ?? [];
$laporanPerawatan = $detailLaporan['perawatan'] ?? [];
$laporanAktivitas = $detailLaporan['aktivitas'] ?? [];

$tanggalMulai = $dataLaporan['filter']['tanggal_mulai'] ?? null;
$tanggalSelesai = $dataLaporan['filter']['tanggal_selesai'] ?? null;

$isAdministrator = ($role ?? '') === 'Administrator';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan ApartRent</title>

    <style>
        @page {
            size: A4 landscape;
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #222;
        }

        h1 {
            font-size: 21px;
            margin: 0 0 5px;
            color: #172554;
        }

        h2 {
            font-size: 13px;
            margin: 20px 0 8px;
            color: #172554;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
        }

        p {
            margin: 3px 0;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .subtitle {
            color: #64748b;
            font-size: 10px;
        }

        .metadata {
            margin-top: 12px;
            padding: 9px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
        }

        .stat-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .stat-grid td {
            width: 25%;
            border: 1px solid #dbe2ea;
            padding: 9px;
            vertical-align: top;
        }

        .stat-label {
            color: #64748b;
            font-size: 8px;
        }

        .stat-value {
            display: block;
            margin-top: 5px;
            font-size: 13px;
            font-weight: bold;
            color: #172554;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data th {
            background: #172554;
            color: #fff;
            font-weight: bold;
            text-align: left;
        }

        table.data th,
        table.data td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            vertical-align: top;
        }

        table.data tr:nth-child(even) {
            background: #f8fafc;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 12px;
        }

        .footer {
            margin-top: 25px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            text-align: center;
            color: #64748b;
            font-size: 8px;
        }

        .page-break {
            page-break-before: always;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>

<body>

    <!-- HEADER -->

    <div class="header">

        <h1>APARTRENT</h1>

        <p class="subtitle">
            Laporan Manajemen Penyewaan Apartemen
        </p>

        <p>
            Dicetak oleh:
            <strong><?= $escape($role ?? '-') ?></strong>
        </p>

    </div>

    <div class="metadata">

        <strong>Periode Laporan:</strong>

        <?php if ($tanggalMulai || $tanggalSelesai): ?>

            <?= $tanggal($tanggalMulai) ?>
            sampai
            <?= $tanggal($tanggalSelesai) ?>

        <?php else: ?>

            Seluruh Periode

        <?php endif; ?>

        <br>

        <strong>Tanggal Cetak:</strong>
        <?= date('d-m-Y H:i:s') ?>

    </div>


    <!-- STATISTIK KONTRAK -->

    <h2>1. Statistik Kontrak</h2>

    <table class="stat-grid">
        <tr>
            <td>
                <span class="stat-label">Total Kontrak</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikKontrak['total_kontrak'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Kontrak Draf</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikKontrak['kontrak_draf'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Kontrak Aktif</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikKontrak['kontrak_aktif'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Kontrak Selesai</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikKontrak['kontrak_selesai'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>
        </tr>
    </table>


    <!-- STATISTIK TAGIHAN -->

    <h2>2. Statistik Tagihan</h2>

    <table class="stat-grid">
        <tr>
            <td>
                <span class="stat-label">Total Tagihan</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikTagihan['total_tagihan'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Nilai Tagihan</span>
                <span class="stat-value">
                    <?= $rupiah($statistikTagihan['total_nilai_tagihan'] ?? 0) ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Tagihan Lunas</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikTagihan['tagihan_lunas'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Belum Dibayar</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikTagihan['tagihan_belum_dibayar'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>
        </tr>
    </table>


    <!-- STATISTIK PEMBAYARAN -->

    <h2>3. Statistik Pembayaran</h2>

    <table class="stat-grid">
        <tr>
            <td>
                <span class="stat-label">Total Transaksi</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikPembayaran['total_transaksi'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Total Pemasukan</span>
                <span class="stat-value">
                    <?= $rupiah($statistikPembayaran['total_pemasukan'] ?? 0) ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Pembayaran Tunai</span>
                <span class="stat-value">
                    <?= $rupiah($statistikPembayaran['pembayaran_tunai'] ?? 0) ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Pembayaran Transfer</span>
                <span class="stat-value">
                    <?= $rupiah($statistikPembayaran['pembayaran_transfer'] ?? 0) ?>
                </span>
            </td>
        </tr>
    </table>


    <!-- STATISTIK PERAWATAN -->

    <h2>4. Statistik Perawatan</h2>

    <table class="stat-grid">
        <tr>
            <td>
                <span class="stat-label">Total Perawatan</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikPerawatan['total_perawatan'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Perawatan Baru</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikPerawatan['perawatan_baru'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Sedang Diproses</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikPerawatan['perawatan_diproses'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>

            <td>
                <span class="stat-label">Perawatan Selesai</span>
                <span class="stat-value">
                    <?= number_format((int) ($statistikPerawatan['perawatan_selesai'] ?? 0), 0, ',', '.') ?>
                </span>
            </td>
        </tr>
    </table>


    <!-- DETAIL KONTRAK -->

    <h2>5. Data Kontrak</h2>

    <table class="data">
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
                    <td colspan="9" class="empty">
                        Tidak ada data kontrak.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($laporanKontrak as $i => $row): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $escape($row['no_kontrak'] ?? '-') ?></td>
                        <td><?= $escape($row['nama_penyewa'] ?? '-') ?></td>
                        <td><?= $escape($row['no_unit'] ?? '-') ?></td>
                        <td><?= $tanggal($row['tgl_mulai'] ?? null) ?></td>
                        <td><?= $tanggal($row['tgl_selesai'] ?? null) ?></td>
                        <td><?= $rupiah($row['harga_sewa'] ?? 0) ?></td>
                        <td><?= $rupiah($row['deposit'] ?? 0) ?></td>
                        <td><?= $escape($row['status'] ?? '-') ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>


    <!-- DETAIL TAGIHAN -->

    <h2>6. Data Tagihan</h2>

    <table class="data">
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
                    <td colspan="8" class="empty">
                        Tidak ada data tagihan.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($laporanTagihan as $i => $row): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $escape($row['no_kontrak'] ?? '-') ?></td>
                        <td><?= $escape($row['nama_penyewa'] ?? '-') ?></td>
                        <td><?= $escape($row['no_unit'] ?? '-') ?></td>
                        <td><?= $tanggal($row['periode'] ?? null) ?></td>
                        <td><?= $rupiah($row['jumlah'] ?? 0) ?></td>
                        <td><?= $tanggal($row['jatuh_tempo'] ?? null) ?></td>
                        <td><?= $escape($row['status'] ?? '-') ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>


    <!-- DETAIL PEMBAYARAN -->

    <h2>7. Data Pembayaran</h2>

    <table class="data">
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
                    <td colspan="9" class="empty">
                        Tidak ada data pembayaran.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($laporanPembayaran as $i => $row): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $escape($row['no_kontrak'] ?? '-') ?></td>
                        <td><?= $escape($row['nama_penyewa'] ?? '-') ?></td>
                        <td><?= $escape($row['no_unit'] ?? '-') ?></td>
                        <td><?= $tanggalWaktu($row['tgl_bayar'] ?? null) ?></td>
                        <td><?= $rupiah($row['jumlah_bayar'] ?? 0) ?></td>
                        <td><?= $escape($row['metode'] ?? '-') ?></td>
                        <td><?= $escape($row['no_referensi'] ?? '-') ?></td>
                        <td><?= $escape($row['nama_petugas'] ?? '-') ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>


    <!-- DETAIL PERAWATAN -->

    <h2>8. Data Perawatan</h2>

    <table class="data">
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
                    <td colspan="8" class="empty">
                        Tidak ada data perawatan.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($laporanPerawatan as $i => $row): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= $escape($row['no_unit'] ?? '-') ?></td>
                        <td><?= $escape($row['nama_penyewa'] ?? '-') ?></td>
                        <td><?= $escape($row['judul'] ?? '-') ?></td>
                        <td><?= $escape($row['deskripsi'] ?? '-') ?></td>
                        <td><?= $escape($row['status'] ?? '-') ?></td>
                        <td><?= $tanggalWaktu($row['tgl_lapor'] ?? null) ?></td>
                        <td><?= $tanggalWaktu($row['tgl_selesai'] ?? null) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>
    </table>


    <!-- LOG AKTIVITAS KHUSUS ADMINISTRATOR -->

    <?php if ($isAdministrator): ?>

        <h2>9. Log Aktivitas</h2>

        <table class="data">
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
                        <td colspan="7" class="empty">
                            Tidak ada data aktivitas.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($laporanAktivitas as $i => $row): ?>

                        <tr>
                            <td><?= $i + 1 ?></td>
                            <td><?= $escape($row['nama_pengguna'] ?? '-') ?></td>
                            <td><?= $escape($row['peran'] ?? '-') ?></td>
                            <td><?= $escape($row['aksi'] ?? '-') ?></td>
                            <td><?= $escape($row['nama_tabel'] ?? '-') ?></td>
                            <td><?= $escape($row['id_data'] ?? '-') ?></td>
                            <td><?= $tanggalWaktu($row['waktu'] ?? null) ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>
        </table>

    <?php endif; ?>


    <!-- FOOTER -->

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh sistem ApartRent.
        <br>
        Laporan internal — <?= date('Y') ?>
    </div>

</body>
</html>
