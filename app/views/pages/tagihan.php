
<?php

$pageTitle = 'Manajemen Tagihan';

// Pastikan data tagihan berasal dari controller
$tagihan = $tagihan ?? [];

if (!is_array($tagihan)) {
    $tagihan = [];
}

// Nama bulan dalam Bahasa Indonesia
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

// Format periode tagihan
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

// Menghitung statistik tagihan
$totalTagihan = count($tagihan);
$totalLunas = 0;
$totalBelumDibayar = 0;
$totalTerlambat = 0;

foreach ($tagihan as $item) {

    $status = $item['status'] ?? '';

    if ($status === 'Lunas') {
        $totalLunas++;
    } elseif ($status === 'Belum Dibayar') {
        $totalBelumDibayar++;
    } elseif ($status === 'Terlambat') {
        $totalTerlambat++;
    }
}

ob_start();
?>

<section class="billing-page">

    <div class="billing-heading">
        <div>
            <h1>Manajemen Tagihan</h1>
            <p>Kelola tagihan dan pantau pembayaran penyewa.</p>
        </div>
    </div>

    <!-- RINGKASAN TAGIHAN -->
    <div class="billing-summary">

        <div class="billing-card">
            <span>Total Tagihan</span>
            <h2><?= $totalTagihan ?></h2>
            <p>Seluruh tagihan</p>
        </div>

        <div class="billing-card">
            <span>Sudah Dibayar</span>
            <h2><?= $totalLunas ?></h2>
            <p>Tagihan lunas</p>
        </div>

        <div class="billing-card">
            <span>Belum Dibayar</span>
            <h2><?= $totalBelumDibayar ?></h2>
            <p>Menunggu pembayaran</p>
        </div>

        <div class="billing-card">
            <span>Terlambat</span>
            <h2><?= $totalTerlambat ?></h2>
            <p>Melewati jatuh tempo</p>
        </div>

    </div>

    <!-- DAFTAR TAGIHAN -->
    <div class="billing-table-section">

        <div class="billing-table-heading">

            <div>
                <h2>Daftar Tagihan</h2>
                <p>Informasi tagihan sewa seluruh penyewa.</p>
            </div>

            <div class="billing-filter">

                <select name="status" id="filterStatus">
                    <option value="">Semua Status</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Belum Dibayar">Belum Dibayar</option>
                    <option value="Terlambat">Terlambat</option>
                </select>

            </div>

        </div>

        <div class="billing-table-wrapper">

            <table class="billing-table">

                <thead>
                    <tr>
                        <th>No. Tagihan</th>
                        <th>Penyewa</th>
                        <th>Unit</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="billingTableBody">

                    <?php if (!empty($tagihan)): ?>

                        <?php foreach ($tagihan as $item): ?>

                            <?php

                            $idTagihan = (int) ($item['id_tagihan'] ?? 0);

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

                            $nomorUnit = $item['no_unit']
                                ?? '-';

                            $status = $item['status'] ?? '';

                            $statusClass = strtolower(
                                str_replace(' ', '-', $status)
                            );

                            ?>

                            <tr data-status="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>">

                                <td>
                                    <?= htmlspecialchars($nomorTagihan) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($namaPenyewa) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($nomorUnit) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $formatPeriode($periodeAsli)
                                    ) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) ($item['jumlah'] ?? 0),
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $formatTanggal(
                                            $item['jatuh_tempo'] ?? ''
                                        )
                                    ) ?>
                                </td>

                                <td>
                                    <span class="billing-status <?= htmlspecialchars($statusClass) ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if ($status !== 'Lunas' && $idTagihan > 0): ?>

                                        <a
                                            href="<?= BASE_URL ?>/pengelola/tagihan/bayar/<?= $idTagihan ?>"
                                            class="billing-action"
                                        >
                                            Catat Pembayaran
                                        </a>

                                    <?php elseif ($status === 'Lunas'): ?>

                                        <span class="billing-completed">
                                            Selesai
                                        </span>

                                    <?php else: ?>

                                        <span class="billing-completed">
                                            ID Tidak Valid
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px;">
                                Belum ada data tagihan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</section>

<!-- FILTER STATUS TAGIHAN -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const filterStatus = document.getElementById('filterStatus');

    const barisTagihan = document.querySelectorAll(
        '#billingTableBody tr[data-status]'
    );

    filterStatus.addEventListener('change', function () {

        const statusDipilih = this.value;

        barisTagihan.forEach(function (baris) {

            const statusTagihan = baris.dataset.status;

            if (
                statusDipilih === '' ||
                statusTagihan === statusDipilih
            ) {
                baris.style.display = '';
            } else {
                baris.style.display = 'none';
            }

        });

    });

});
</script>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';
