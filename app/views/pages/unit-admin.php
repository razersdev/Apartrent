
<?php

require_once BASE_PATH . '/app/Core/Auth.php';
require_once BASE_PATH . '/app/Core/Session.php';


$pageTitle = 'Manajemen Unit';

$daftarUnit = $daftarUnit ?? [];
$statistikUnit = $statistikUnit ?? [];

// Statistik unit
$totalUnit = (int) ($statistikUnit['total_unit'] ?? count($daftarUnit));
$totalTersedia = (int) ($statistikUnit['unit_tersedia'] ?? 0);
$totalTerisi = (int) ($statistikUnit['unit_terisi'] ?? 0);
$totalPerawatan = (int) ($statistikUnit['unit_perawatan'] ?? 0);

// Token CSRF
$csrfToken = Session::get('csrf_token');

if (!$csrfToken) {
    $csrfToken = bin2hex(random_bytes(32));
    Session::set('csrf_token', $csrfToken);
}

// Flash message
$flashSuccess = Session::get('flash_success');
$flashError = Session::get('flash_error');

Session::set('flash_success', null);
Session::set('flash_error', null);

// Helper escape HTML
$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

ob_start();

?>

<section class="unit-admin-management">

    <!-- PAGE HEADING -->
    <div class="unit-admin-heading">

        <div>
            <h2>Manajemen Unit</h2>
            <p>Kelola informasi dan status unit ApartRent Residence.</p>
        </div>

        <a
            href="<?= BASE_URL ?>/dashboard/admin"
            class="unit-admin-back-button"
        >
            Kembali ke Dashboard
        </a>

    </div>

    <!-- NOTIFIKASI -->
    <?php if ($flashSuccess): ?>
        <div class="unit-admin-alert unit-admin-alert-success">
            <?= $e($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="unit-admin-alert unit-admin-alert-error">
            <?= $e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <div class="unit-admin-statistics">

        <div class="unit-admin-stat-card">
            <span>Total Unit</span>
            <strong><?= $totalUnit ?></strong>
            <small>Seluruh unit terdaftar</small>
        </div>

        <div class="unit-admin-stat-card">
            <span>Unit Tersedia</span>
            <strong><?= $totalTersedia ?></strong>
            <small>Siap disewakan</small>
        </div>

        <div class="unit-admin-stat-card">
            <span>Unit Terisi</span>
            <strong><?= $totalTerisi ?></strong>
            <small>Sedang disewa</small>
        </div>

        <div class="unit-admin-stat-card">
            <span>Unit Perawatan</span>
            <strong><?= $totalPerawatan ?></strong>
            <small>Sedang dalam perawatan</small>
        </div>

    </div>

    <!-- TAMBAH UNIT -->
    <details class="unit-admin-form-panel">

        <summary>+ Tambah Unit Baru</summary>

        <form
            method="POST"
            action="<?= BASE_URL ?>/admin/unit"
            class="unit-admin-form"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <input type="hidden" name="action" value="create">

            <div class="unit-admin-form-grid">

                <div class="unit-admin-form-group">
                    <label for="no_unit">Nomor Unit</label>

                    <input
                        type="text"
                        id="no_unit"
                        name="no_unit"
                        maxlength="10"
                        required
                        placeholder="Contoh: A-101"
                    >
                </div>

                <div class="unit-admin-form-group">
                    <label for="lantai">Lantai</label>

                    <input
                        type="number"
                        id="lantai"
                        name="lantai"
                        min="-128"
                        max="127"
                        required
                        placeholder="Contoh: 1"
                    >
                </div>

                <div class="unit-admin-form-group">
                    <label for="tipe">Tipe Unit</label>

                    <input
                        type="text"
                        id="tipe"
                        name="tipe"
                        maxlength="30"
                        required
                        placeholder="Contoh: Reguler atau VIP"
                    >
                </div>

                <div class="unit-admin-form-group">
                    <label for="luas">Luas Unit (m²)</label>

                    <input
                        type="number"
                        id="luas"
                        name="luas"
                        min="0.01"
                        max="9999.99"
                        step="0.01"
                        required
                        placeholder="Contoh: 36.00"
                    >
                </div>

                <div class="unit-admin-form-group">
                    <label for="harga_sewa">Harga Sewa (Rp)</label>

                    <input
                        type="number"
                        id="harga_sewa"
                        name="harga_sewa"
                        min="0"
                        max="9999999999.99"
                        step="0.01"
                        required
                        placeholder="Contoh: 1500000"
                    >
                </div>

            </div>

            <button type="submit" class="unit-admin-primary-button">
                Simpan Unit
            </button>

        </form>

    </details>

    <!-- DAFTAR UNIT -->
    <section class="unit-admin-table-panel">

        <div class="unit-admin-table-heading">

            <div>
                <h3>Daftar Unit</h3>
                <p>Informasi seluruh unit yang terdaftar di ApartRent.</p>
            </div>

            <input
                type="search"
                id="unitAdminSearch"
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
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($daftarUnit)): ?>

                        <tr>
                            <td colspan="8" class="unit-admin-empty">
                                Belum ada data unit.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarUnit as $index => $unit): ?>

                            <?php
                                $id = (int) $unit['id_unit'];
                                $status = $unit['status'] ?? 'Tersedia';

                                $statusClass = match ($status) {
                                    'Tersedia' => 'unit-status-available',
                                    'Terisi' => 'unit-status-occupied',
                                    'Perawatan' => 'unit-status-maintenance',
                                    default => '',
                                };
                            ?>

                            <tr class="unit-admin-table-row">

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong>
                                        <?= $e($unit['no_unit']) ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= $e($unit['lantai']) ?>
                                </td>

                                <td>
                                    <?= $e($unit['tipe']) ?>
                                </td>

                                <td>
                                    <?= $e(number_format((float) $unit['luas'], 2, ',', '.')) ?>
                                    m²
                                </td>

                                <td>
                                    Rp <?= $e(number_format((float) $unit['harga_sewa'], 0, ',', '.')) ?>
                                </td>

                                <td>
                                    <span class="unit-admin-status <?= $statusClass ?>">
                                        <?= $e($status) ?>
                                    </span>
                                </td>

                                <td>

                                    <div class="unit-admin-actions">

                                        <!-- EDIT UNIT -->
                                        <details class="unit-admin-edit-details">

                                            <summary class="unit-admin-edit-button">
                                                Edit
                                            </summary>

                                            <div class="unit-admin-edit-panel">

                                                <form
                                                    method="POST"
                                                    action="<?= BASE_URL ?>/admin/unit"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="csrf_token"
                                                        value="<?= $e($csrfToken) ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="action"
                                                        value="update"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_unit"
                                                        value="<?= $id ?>"
                                                    >

                                                    <label>Nomor Unit</label>

                                                    <input
                                                        type="text"
                                                        name="no_unit"
                                                        maxlength="10"
                                                        value="<?= $e($unit['no_unit']) ?>"
                                                        required
                                                    >

                                                    <label>Lantai</label>

                                                    <input
                                                        type="number"
                                                        name="lantai"
                                                        min="-128"
                                                        max="127"
                                                        value="<?= $e($unit['lantai']) ?>"
                                                        required
                                                    >

                                                    <label>Tipe Unit</label>

                                                    <input
                                                        type="text"
                                                        name="tipe"
                                                        maxlength="30"
                                                        value="<?= $e($unit['tipe']) ?>"
                                                        required
                                                    >

                                                    <label>Luas (m²)</label>

                                                    <input
                                                        type="number"
                                                        name="luas"
                                                        min="0.01"
                                                        max="9999.99"
                                                        step="0.01"
                                                        value="<?= $e($unit['luas']) ?>"
                                                        required
                                                    >

                                                    <label>Harga Sewa (Rp)</label>

                                                    <input
                                                        type="number"
                                                        name="harga_sewa"
                                                        min="0"
                                                        max="9999999999.99"
                                                        step="0.01"
                                                        value="<?= $e($unit['harga_sewa']) ?>"
                                                        required
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="unit-admin-primary-button"
                                                    >
                                                        Simpan Perubahan
                                                    </button>

                                                </form>

                                            </div>

                                        </details>

                                        <!-- UBAH STATUS -->
                                        <?php if ($status !== 'Terisi'): ?>

                                            <form
                                                method="POST"
                                                action="<?= BASE_URL ?>/admin/unit"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= $e($csrfToken) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="action"
                                                    value="status"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_unit"
                                                    value="<?= $id ?>"
                                                >

                                                <select
                                                    name="status"
                                                    class="unit-admin-status-select"
                                                    aria-label="Status unit <?= $e($unit['no_unit']) ?>"
                                                >

                                                    <option
                                                        value="Tersedia"
                                                        <?= $status === 'Tersedia' ? 'selected' : '' ?>
                                                    >
                                                        Tersedia
                                                    </option>

                                                    <option
                                                        value="Perawatan"
                                                        <?= $status === 'Perawatan' ? 'selected' : '' ?>
                                                    >
                                                        Perawatan
                                                    </option>

                                                </select>

                                                <button
                                                    type="submit"
                                                    class="unit-admin-status-button"
                                                >
                                                    Ubah
                                                </button>

                                            </form>

                                        <?php else: ?>

                                            <span class="unit-admin-locked-label">
                                                Status dikelola melalui kontrak
                                            </span>

                                        <?php endif; ?>

                                        <!-- HAPUS UNIT -->
                                        <?php if ($status !== 'Terisi'): ?>

                                            <form
                                                method="POST"
                                                action="<?= BASE_URL ?>/admin/unit"
                                                onsubmit="return confirm('Yakin ingin menghapus unit <?= $e($unit['no_unit']) ?>?')"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= $e($csrfToken) ?>"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="action"
                                                    value="delete"
                                                >

                                                <input
                                                    type="hidden"
                                                    name="id_unit"
                                                    value="<?= $id ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="unit-admin-delete-button"
                                                >
                                                    Hapus
                                                </button>

                                            </form>

                                        <?php endif; ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</section>

<!-- PENCARIAN UNIT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('unitAdminSearch');
    const tableRows = document.querySelectorAll('.unit-admin-table-row');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();

        tableRows.forEach(function (row) {

            const rowText = row.textContent.toLowerCase();

            row.style.display = rowText.includes(keyword) ? '' : 'none';

        });

    });

});
</script>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
