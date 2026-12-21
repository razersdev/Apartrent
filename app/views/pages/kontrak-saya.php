
<?php

// ==========================================
// PAGE CONFIGURATION
// ==========================================

require_once BASE_PATH . '/app/views/partials/app-icon.php';

$pageTitle = 'Kontrak Saya';

// ==========================================
// DATA KONTRAK
// ==========================================

$daftarKontrak = $daftarKontrak ?? [];

$totalKontrak = count($daftarKontrak);
$totalAktif = 0;
$totalSelesai = 0;

foreach ($daftarKontrak as $kontrak) {

    $status = strtolower($kontrak['status'] ?? '');

    if ($status === 'aktif') {
        $totalAktif++;
    } elseif ($status === 'selesai') {
        $totalSelesai++;
    }
}

// ==========================================
// FORMAT DATA
// ==========================================

function formatTanggalKontrak(?string $tanggal): string
{
    if (!$tanggal) {
        return '-';
    }

    return date('d-m-Y', strtotime($tanggal));
}

function formatRupiahKontrak($nominal): string
{
    return 'Rp ' . number_format((float) $nominal, 0, ',', '.');
}

function statusKontrakClass(?string $status): string
{
    return match (strtolower($status ?? '')) {
        'aktif' => 'active',
        'selesai' => 'completed',
        'dibatalkan' => 'cancelled',
        'draf' => 'draft',
        default => 'draft',
    };
}

// ==========================================
// MULAI CONTENT
// ==========================================

ob_start();

?>

<div class="my-contract-page">

    <!-- HEADER -->
    <div class="my-contract-header">
        <div>
            <h2>Kontrak Saya</h2>
            <p>Informasi kontrak penyewaan apartemen Anda.</p>
        </div>
    </div>

    <!-- SUMMARY -->
    <div class="my-contract-summary">

        <div class="my-contract-card">
            <span class="my-contract-card-label">Total Kontrak</span>
            <h2><?= $totalKontrak ?></h2>
            <p>Seluruh kontrak Anda</p>
        </div>

        <div class="my-contract-card">
            <span class="my-contract-card-label">Kontrak Aktif</span>
            <h2><?= $totalAktif ?></h2>
            <p>Kontrak yang sedang berjalan</p>
        </div>

        <div class="my-contract-card">
            <span class="my-contract-card-label">Kontrak Selesai</span>
            <h2><?= $totalSelesai ?></h2>
            <p>Kontrak yang telah berakhir</p>
        </div>

    </div>

    <!-- RIWAYAT KONTRAK -->
    <div class="my-contract-list">

        <div class="my-contract-list-header">
            <div>
                <h2>Riwayat Kontrak</h2>
                <p>Daftar kontrak penyewaan Anda.</p>
            </div>
        </div>

        <?php if (empty($daftarKontrak)): ?>

            <div class="my-contract-empty">

                <div class="my-contract-empty-icon"><?= appIcon('file') ?></div>

                <h3>Belum Ada Kontrak</h3>

                <p>
                    Anda belum memiliki kontrak penyewaan.
                    Kontrak akan muncul di sini setelah dibuat oleh pengelola.
                </p>

            </div>

        <?php else: ?>

            <div class="my-contract-table-wrapper">

                <table class="my-contract-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Kontrak</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Harga Sewa</th>
                            <th>Deposit</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($daftarKontrak as $index => $kontrak): ?>

                            <?php $status = $kontrak['status'] ?? ''; ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars(
                                            $kontrak['no_kontrak'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= formatTanggalKontrak(
                                        $kontrak['tgl_mulai'] ?? null
                                    ) ?>
                                </td>

                                <td>
                                    <?= formatTanggalKontrak(
                                        $kontrak['tgl_selesai'] ?? null
                                    ) ?>
                                </td>

                                <td>
                                    <?= formatRupiahKontrak(
                                        $kontrak['harga_sewa'] ?? 0
                                    ) ?>
                                </td>

                                <td>
                                    <?= formatRupiahKontrak(
                                        $kontrak['deposit'] ?? 0
                                    ) ?>
                                </td>

                                <td>
                                    <span class="my-contract-status <?= statusKontrakClass($status) ?>">
                                        <?= htmlspecialchars(
                                            $status ?: '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </span>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php

// ==========================================
// SIMPAN CONTENT
// ==========================================

$content = ob_get_clean();

// ==========================================
// LOAD DASHBOARD LAYOUT
// ==========================================

require BASE_PATH . '/app/views/layouts/dashboard.php';
