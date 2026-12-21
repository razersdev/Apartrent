
<?php


$pageTitle = 'Manajemen Penyewa';

// ==========================================
// KONTEN HALAMAN
// ==========================================

ob_start();

?>

<div class="dashboard-welcome">

    <h2>Manajemen Penyewa</h2>

    <p>
        Lihat informasi seluruh penyewa yang terdaftar
        di ApartRent beserta status akun mereka.
    </p>

</div>

<!-- DAFTAR PENYEWA -->
<section class="unit-admin-table-panel">

    <div class="unit-admin-table-heading">

        <div>
            <h3>Daftar Penyewa</h3>

            <p>
                Informasi identitas dan akun penyewa ApartRent.
            </p>
        </div>

        <input
            type="search"
            id="penyewaPengelolaSearch"
            class="unit-admin-search"
            placeholder="Cari nama, email, atau nomor KTP..."
        >

    </div>

    <div class="unit-admin-table-wrapper">

        <table class="unit-admin-table">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Penyewa</th>
                    <th>Email</th>
                    <th>No. KTP</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Status Akun</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($daftarPenyewa)): ?>

                    <tr>
                        <td colspan="7" class="unit-admin-empty">
                            Belum ada data penyewa.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($daftarPenyewa as $index => $penyewa): ?>

                        <?php

                        $memilikiAkun = !empty($penyewa['id_pengguna']);

                        if (!$memilikiAkun) {
                            $statusAkun = 'Belum Memiliki Akun';
                            $statusClass = 'unit-status-maintenance';
                        } elseif ((int) ($penyewa['aktif'] ?? 0) === 1) {
                            $statusAkun = 'Aktif';
                            $statusClass = 'unit-status-available';
                        } else {
                            $statusAkun = 'Nonaktif';
                            $statusClass = 'unit-status-occupied';
                        }

                        ?>

                        <tr class="penyewa-pengelola-row">

                            <td>
                                <?= $index + 1 ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $penyewa['nama'] ?? 'Belum terhubung',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $penyewa['email'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $penyewa['no_ktp'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $penyewa['no_telepon'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $penyewa['alamat'] ?? '-',
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </td>

                            <td>
                                <span class="<?= htmlspecialchars($statusClass) ?>">
                                    <?= htmlspecialchars(
                                        $statusAkun,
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

    const searchInput = document.getElementById(
        'penyewaPengelolaSearch'
    );

    const rows = document.querySelectorAll(
        '.penyewa-pengelola-row'
    );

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
