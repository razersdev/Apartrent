
<?php

$pageTitle = 'Riwayat Pembayaran';

// Pastikan data pembayaran berasal dari controller
$daftarPembayaran = $daftarPembayaran ?? [];

if (!is_array($daftarPembayaran)) {
    $daftarPembayaran = [];
}

// Nama bulan Indonesia
$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

// Format tanggal Indonesia
$formatTanggal = function ($tanggal) use ($namaBulan) {

    if (empty($tanggal)) {
        return '-';
    }

    $timestamp = strtotime($tanggal);

    if ($timestamp === false) {
        return '-';
    }

    $hari = date('d', $timestamp);
    $bulan = (int) date('m', $timestamp);
    $tahun = date('Y', $timestamp);

    return $hari . ' ' . $namaBulan[$bulan] . ' ' . $tahun;
};

// Format periode pembayaran
$formatPeriode = function ($periode) use ($namaBulan) {

    if (empty($periode)) {
        return '-';
    }

    $timestamp = strtotime($periode);

    if ($timestamp === false) {
        return '-';
    }

    $bulan = (int) date('m', $timestamp);
    $tahun = date('Y', $timestamp);

    return $namaBulan[$bulan] . ' ' . $tahun;
};

// Menghitung statistik pembayaran
$totalTransaksi = count($daftarPembayaran);
$totalPemasukan = 0;

foreach ($daftarPembayaran as $item) {
    $totalPemasukan += (float) ($item['jumlah_bayar'] ?? 0);
}

ob_start();
?>

<section class="payment-history-page">

    <!-- HEADER -->
    <div class="payment-history-heading">

        <div>
            <h1>Riwayat Pembayaran</h1>
            <p>Daftar transaksi pembayaran tagihan yang telah dicatat.</p>
        </div>

        <a
            href="<?= BASE_URL ?>/pengelola/tagihan"
            class="payment-history-back"
        >
            Kembali ke Tagihan
        </a>

    </div>


    <!-- RINGKASAN PEMBAYARAN -->
    <div class="payment-history-summary">

        <div class="payment-history-card">

            <span>Total Transaksi</span>

            <h2>
                <?= number_format($totalTransaksi, 0, ',', '.') ?>
            </h2>

            <p>Seluruh pembayaran tercatat</p>

        </div>


        <div class="payment-history-card">

            <span>Total Pemasukan</span>

            <h2>
                Rp <?= number_format($totalPemasukan, 0, ',', '.') ?>
            </h2>

            <p>Akumulasi pembayaran lunas</p>

        </div>

    </div>


    <!-- DAFTAR TRANSAKSI -->
    <div class="payment-history-table-section">

        <div class="payment-history-table-heading">

            <div>
                <h2>Daftar Transaksi</h2>
                <p>Informasi seluruh pembayaran yang telah dilakukan penyewa.</p>
            </div>

            <span>
                <?= number_format($totalTransaksi, 0, ',', '.') ?>
                Transaksi
            </span>

        </div>


        <div class="payment-history-table-wrapper">

            <table class="payment-history-table">

                <thead>
                    <tr>
                        <th>ID Pembayaran</th>
                        <th>No. Tagihan</th>
                        <th>Penyewa</th>
                        <th>Apartemen</th>
                        <th>Unit</th>
                        <th>Periode</th>
                        <th>Tanggal Bayar</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>No. Referensi</th>
                    </tr>
                </thead>


                <tbody>

                    <?php if (!empty($daftarPembayaran)): ?>

                        <?php foreach ($daftarPembayaran as $item): ?>

                            <?php

                            $idPembayaran = (int) (
                                $item['id_pembayaran'] ?? 0
                            );

                            $idTagihan = (int) (
                                $item['id_tagihan'] ?? 0
                            );

                            $periodeAsli = $item['periode'] ?? '';

                            $tahunTagihan = !empty($periodeAsli)
                                ? date('Y', strtotime($periodeAsli))
                                : date('Y');

                            $nomorTagihan = 'TGH-'
                                . $tahunTagihan
                                . '-'
                                . str_pad(
                                    (string) $idTagihan,
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                );

                            $namaPenyewa = $item['nama_penyewa']
                                ?? 'Penyewa tidak ditemukan';

                            $namaApartemen = $item['nama_apartemen']
                                ?? '-';

                            $nomorUnit = $item['no_unit']
                                ?? '-';

                            $metode = $item['metode'] ?? '-';

                            $referensi = $item['no_referensi'] ?? '-';

                            ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars(
                                        (string) $idPembayaran,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        $nomorTagihan,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        (string) $namaPenyewa,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        (string) $namaApartemen,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        (string) $nomorUnit,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        $formatPeriode($periodeAsli),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        $formatTanggal(
                                            $item['tgl_bayar'] ?? ''
                                        ),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    Rp <?= number_format(
                                        (float) ($item['jumlah_bayar'] ?? 0),
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        (string) $metode,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        (string) $referensi,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="10" style="text-align: center; padding: 30px;">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>


<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
