
<?php


$pageTitle = 'Manajemen Unit';

// ==========================================
// KONTEN HALAMAN
// ==========================================

ob_start();

?>

<div class="dashboard-welcome">

    <h2>Manajemen Unit Apartemen</h2>

    <p>
        Lihat informasi dan ketersediaan seluruh unit apartemen
        yang terdaftar di ApartRent.
    </p>

</div>

<!-- DAFTAR UNIT -->
<section class="unit-admin-table-panel">

    <div class="unit-admin-table-heading">

        <div>
            <h3>Daftar Unit</h3>

            <p>
                Informasi unit apartemen dan status ketersediaannya.
            </p>
        </div>

        <input
            type="search"
            id="unitPengelolaSearch"
            class="unit-admin-search"
            placeholder="Cari nomor atau tipe unit..."
        >

    </div>

    <div class="unit-admin-table-wrapper">

        <table class="unit-admin-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Unit</th>
                    <th>Lantai</th>
                    <th>Tipe</th>
                    <th>Luas</th>
                    <th>Harga Sewa</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($daftarUnit)): ?>

                    <tr>
                        <td colspan="7" class="unit-admin-empty">
                            Belum ada data unit.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($daftarUnit as $index => $unit): ?>

                        <?php

                        $status = $unit['status'] ?? 'Tersedia';

                        $statusClass = match ($status) {
                            'Tersedia' => 'unit-status-available',
                            'Terisi' => 'unit-status-occupied',
                            'Perawatan' => 'unit-status-maintenance',
                            default => '',
                        };

                        ?>

                        <tr class="unit-pengelola-row">

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $unit['no_unit'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    (string) ($unit['lantai'] ?? '-'),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $unit['tipe'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    (string) ($unit['luas'] ?? '-'),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?> m²
                            </td>

                            <td>
                                Rp <?= number_format(
                                    (float) ($unit['harga_sewa'] ?? 0),
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </td>

                            <td>

                                <span class="<?= htmlspecialchars($statusClass) ?>">
                                    <?= htmlspecialchars(
                                        $status,
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('unitPengelolaSearch');

    const rows = document.querySelectorAll('.unit-pengelola-row');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase();

        rows.forEach(function (row) {

            const text = row.textContent.toLowerCase();

            row.style.display = text.includes(keyword) ? '' : 'none';

        });

    });

});
</script>

<?php

$content = ob_get_clean();

// ==========================================
// MEMUAT LAYOUT DASHBOARD
// ==========================================

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
