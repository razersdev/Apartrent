
<?php

// ==========================================
// AUTENTIKASI
// ==========================================

Auth::requireRole('Penyewa');

$pageTitle = 'Tagihan Saya';

// Data tagihan dari database
$tagihan = $tagihan ?? [];

// ==========================================
// FORMAT TANGGAL
// ==========================================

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

$formatTanggal = function ($tanggal) use ($namaBulan): string {

    if (empty($tanggal)) {
        return '-';
    }

    try {
        $date = new DateTimeImmutable($tanggal);

        $hari = $date->format('j');
        $bulan = (int) $date->format('n');
        $tahun = $date->format('Y');

        return $hari . ' ' . $namaBulan[$bulan] . ' ' . $tahun;

    } catch (Throwable $e) {
        return '-';
    }
};

$formatPeriode = function ($periode) use ($namaBulan): string {

    if (empty($periode)) {
        return '-';
    }

    try {
        $date = new DateTimeImmutable($periode);

        $bulan = (int) $date->format('n');
        $tahun = $date->format('Y');

        return $namaBulan[$bulan] . ' ' . $tahun;

    } catch (Throwable $e) {
        return '-';
    }
};

// ==========================================
// RINGKASAN TAGIHAN
// ==========================================

$totalTagihan = count($tagihan);

$totalLunas = count(array_filter(
    $tagihan,
    fn($item) => $item['status'] === 'Lunas'
));

$totalBelum = count(array_filter(
    $tagihan,
    fn($item) => $item['status'] !== 'Lunas'
));

// ==========================================
// NOMOR TAGIHAN
// ==========================================

$buatNomorTagihan = function ($item): string {

    $tahun = date('Y', strtotime($item['periode']));

    return 'TGH-' . $tahun . '-' .
        str_pad(
            (string) $item['id_tagihan'],
            4,
            '0',
            STR_PAD_LEFT
        );
};

ob_start();
?>

<section class="my-billing-page">

    <div class="my-billing-heading">
        <h1>Tagihan Saya</h1>
        <p>Pantau tagihan dan riwayat pembayaran sewa apartemen Anda.</p>
    </div>

    <div class="my-billing-summary">

        <div class="my-billing-card">
            <span>Total Tagihan</span>
            <h2><?= $totalTagihan ?></h2>
            <p>Seluruh tagihan Anda</p>
        </div>

        <div class="my-billing-card">
            <span>Sudah Dibayar</span>
            <h2><?= $totalLunas ?></h2>
            <p>Tagihan lunas</p>
        </div>

        <div class="my-billing-card">
            <span>Belum Dibayar</span>
            <h2><?= $totalBelum ?></h2>
            <p>Menunggu pembayaran</p>
        </div>

    </div>

    <div class="my-billing-list">

        <div class="my-billing-list-heading">
            <div>
                <h2>Riwayat Tagihan</h2>
                <p>Daftar tagihan sewa unit Anda.</p>
            </div>
        </div>

        <div class="my-billing-table-wrapper">

            <table class="my-billing-table">

                <thead>
                    <tr>
                        <th>No. Tagihan</th>
                        <th>Unit</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($tagihan)): ?>

                        <?php foreach ($tagihan as $item): ?>

                            <?php

                            $nomor = $buatNomorTagihan($item);

                            $status = $item['status'];

                            $statusClass = strtolower(
                                str_replace(' ', '-', $status)
                            );

                            ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars(
                                        $nomor,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $item['no_unit'] ?? '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $formatPeriode($item['periode']),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    Rp <?= number_format(
                                        (float) $item['jumlah'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $formatTanggal($item['jatuh_tempo']),
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>

                                <td>
                                    <span class="my-billing-status <?= htmlspecialchars(
                                        $statusClass,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>">
                                        <?= htmlspecialchars(
                                            $status,
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="my-billing-actions">
                                        <a
                                            href="<?= BASE_URL ?>/invoice-saya/<?= (int) $item['id_tagihan'] ?>"
                                            class="my-billing-invoice-link"
                                        >
                                            Lihat Invoice
                                        </a>
                                        <?php if ($status !== 'Lunas'): ?>
                                            <a
                                                href="<?= BASE_URL ?>/pembayaran-saya/<?= (int) $item['id_tagihan'] ?>"
                                                class="btn btn-primary"
                                            >
                                                Bayar Sekarang
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" style="text-align: center; padding: 30px;">
                                Belum ada tagihan untuk akun Anda.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="my-billing-note">
            * Data tagihan diambil langsung dari database ApartRent.
        </p>

    </div>

</section>

<?php

$content = ob_get_clean();

// Gunakan layout dashboard agar sidebar Penyewa tetap tampil
require BASE_PATH . '/app/views/layouts/dashboard.php';
