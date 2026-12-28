
<?php

$pageTitle = 'Manajemen Perawatan';

$daftarPerawatan = $daftarPerawatan ?? [];
$daftarKontrakAktif = $daftarKontrakAktif ?? [];

$totalPerawatan = count($daftarPerawatan);
$totalBaru = 0;
$totalDiproses = 0;
$totalSelesai = 0;

foreach ($daftarPerawatan as $item) {
    if ($item['status'] === 'Baru') {
        $totalBaru++;
    } elseif ($item['status'] === 'Diproses') {
        $totalDiproses++;
    } elseif ($item['status'] === 'Selesai') {
        $totalSelesai++;
    }
}

$csrfToken = Session::get('csrf_token');

ob_start();
?>

<div class="maintenance-page">

    <div class="maintenance-heading">
        <div>
            <h2>Manajemen Perawatan</h2>
            <p>Kelola laporan dan proses perawatan unit apartemen.</p>
        </div>
    </div>

    <?php if (!empty($flashSuccess)): ?>
        <div class="maintenance-alert success">
            <?= htmlspecialchars($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($flashError)): ?>
        <div class="maintenance-alert error">
            <?= htmlspecialchars($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <div class="maintenance-summary">

        <div class="maintenance-card">
            <div class="maintenance-card-icon total">
                🔧
            </div>
            <div>
                <span>Total Perawatan</span>
                <h3><?= $totalPerawatan ?></h3>
            </div>
        </div>

        <div class="maintenance-card">
            <div class="maintenance-card-icon new">
                📝
            </div>
            <div>
                <span>Laporan Baru</span>
                <h3><?= $totalBaru ?></h3>
            </div>
        </div>

        <div class="maintenance-card">
            <div class="maintenance-card-icon process">
                🛠️
            </div>
            <div>
                <span>Diproses</span>
                <h3><?= $totalDiproses ?></h3>
            </div>
        </div>

        <div class="maintenance-card">
            <div class="maintenance-card-icon done">
                ✅
            </div>
            <div>
                <span>Selesai</span>
                <h3><?= $totalSelesai ?></h3>
            </div>
        </div>

    </div>

    <!-- FORM TAMBAH PERAWATAN -->
    <div class="maintenance-form-section">

        <div class="maintenance-section-heading">
            <div>
                <h3>Tambah Laporan Perawatan</h3>
                <p>Buat laporan perawatan berdasarkan kontrak aktif.</p>
            </div>
        </div>

        <form
            action="<?= BASE_URL ?>/pengelola/perawatan"
            method="POST"
            class="maintenance-form"
        >

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken ?? '') ?>">

            <input type="hidden" name="action" value="create">

            <div class="maintenance-form-group">
                <label for="id_kontrak">Pilih Kontrak Aktif</label>

                <select name="id_kontrak" id="id_kontrak" required>
                    <option value="">-- Pilih kontrak --</option>

                    <?php foreach ($daftarKontrakAktif as $kontrak): ?>
                        <option value="<?= (int) $kontrak['id_kontrak'] ?>">
                            <?= htmlspecialchars($kontrak['no_kontrak']) ?>
                            -
                            <?= htmlspecialchars($kontrak['nama_penyewa']) ?>
                            -
                            <?= htmlspecialchars($kontrak['nama_apartemen']) ?>
                            (Unit <?= htmlspecialchars($kontrak['no_unit']) ?>)
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="maintenance-form-group">
                <label for="judul">Judul Perawatan</label>
                <input
                    type="text"
                    name="judul"
                    id="judul"
                    maxlength="150"
                    placeholder="Contoh: AC tidak dingin"
                    required
                >
            </div>

            <div class="maintenance-form-group full">
                <label for="deskripsi">Deskripsi Perawatan</label>
                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    rows="4"
                    placeholder="Jelaskan masalah atau kebutuhan perawatan unit..."
                    required
                ></textarea>
            </div>

            <div class="maintenance-form-action">
                <button type="submit" class="maintenance-submit-button">
                    <i class="fas fa-plus"></i>
                    Tambah Laporan
                </button>
            </div>

        </form>

    </div>

    <!-- DAFTAR PERAWATAN -->
    <div class="maintenance-table-section">

        <div class="maintenance-section-heading">
            <div>
                <h3>Daftar Perawatan</h3>
                <p>Seluruh laporan perawatan unit apartemen.</p>
            </div>

            <span class="maintenance-count">
                <?= $totalPerawatan ?> Laporan
            </span>
        </div>

        <div class="maintenance-table-wrapper">

            <table class="maintenance-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Laporan</th>
                        <th>Penyewa</th>
                        <th>Unit</th>
                        <th>Tanggal Lapor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (empty($daftarPerawatan)): ?>

                        <tr>
                            <td colspan="7" class="maintenance-empty">
                                <i class="fas fa-clipboard-list"></i>
                                <p>Belum ada laporan perawatan.</p>
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarPerawatan as $index => $item): ?>

                            <?php
                            $statusClass = match ($item['status']) {
                                'Baru' => 'status-new',
                                'Diproses' => 'status-process',
                                'Selesai' => 'status-done',
                                default => ''
                            };
                            ?>

                            <tr>

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <div class="maintenance-report-title">
                                        <?= htmlspecialchars($item['judul']) ?>
                                    </div>
                                    <small>
                                        ID: <?= (int) $item['id_perawatan'] ?>
                                    </small>
                                </td>

                                <td>
                                    <?= htmlspecialchars($item['nama_penyewa']) ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= htmlspecialchars($item['no_unit']) ?>
                                    </strong>
                                    <small class="maintenance-apartment">
                                        <?= htmlspecialchars($item['nama_apartemen']) ?>
                                    </small>
                                </td>

                                <td>
                                    <?= !empty($item['tgl_lapor'])
                                        ? date('d-m-Y H:i', strtotime($item['tgl_lapor']))
                                        : '-' ?>
                                </td>

                                <td>
                                    <span class="maintenance-status <?= $statusClass ?>">
                                        <?= htmlspecialchars($item['status']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="maintenance-action">

                                        <button
                                            type="button"
                                            class="maintenance-detail-button"
                                            onclick="showMaintenanceDetail(
                                                <?= htmlspecialchars(json_encode(
                                                    $item,
                                                    JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP
                                                ), ENT_QUOTES, 'UTF-8') ?>
                                            )"
                                        >
                                            Detail
                                        </button>

                                        <?php if ($item['status'] !== 'Selesai'): ?>

                                            <form
                                                action="<?= BASE_URL ?>/pengelola/perawatan"
                                                method="POST"
                                            >

                                                <input type="hidden" name="csrf_token"
                                                       value="<?= htmlspecialchars($csrfToken ?? '') ?>">

                                                <input type="hidden" name="action"
                                                       value="update_status">

                                                <input type="hidden" name="id_perawatan"
                                                       value="<?= (int) $item['id_perawatan'] ?>">

                                                <select
                                                    name="status"
                                                    class="maintenance-status-select"
                                                    required
                                                >
                                                    <option value="Baru"
                                                        <?= $item['status'] === 'Baru' ? 'selected' : '' ?>>
                                                        Baru
                                                    </option>

                                                    <option value="Diproses"
                                                        <?= $item['status'] === 'Diproses' ? 'selected' : '' ?>>
                                                        Diproses
                                                    </option>

                                                    <option value="Selesai">
                                                        Selesai
                                                    </option>
                                                </select>

                                                <button type="submit"
                                                        class="maintenance-update-button">
                                                    Simpan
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

    </div>

</div>

<!-- MODAL DETAIL -->
<div class="maintenance-modal" id="maintenanceModal">

    <div class="maintenance-modal-content">

        <div class="maintenance-modal-heading">
            <h3>Detail Perawatan</h3>

            <button type="button" onclick="closeMaintenanceDetail()">
                &times;
            </button>
        </div>

        <div class="maintenance-modal-body">

            <div class="maintenance-detail-item">
                <span>Judul</span>
                <strong id="detailJudul">-</strong>
            </div>

            <div class="maintenance-detail-item">
                <span>Penyewa</span>
                <strong id="detailPenyewa">-</strong>
            </div>

            <div class="maintenance-detail-item">
                <span>Apartemen</span>
                <strong id="detailApartemen">-</strong>
            </div>

            <div class="maintenance-detail-item">
                <span>Unit</span>
                <strong id="detailUnit">-</strong>
            </div>

            <div class="maintenance-detail-item">
                <span>Status</span>
                <strong id="detailStatus">-</strong>
            </div>

            <div class="maintenance-detail-item full">
                <span>Deskripsi</span>
                <p id="detailDeskripsi">-</p>
            </div>

            <div class="maintenance-detail-item">
                <span>Tanggal Lapor</span>
                <strong id="detailTanggalLapor">-</strong>
            </div>

            <div class="maintenance-detail-item">
                <span>Tanggal Selesai</span>
                <strong id="detailTanggalSelesai">-</strong>
            </div>

        </div>

    </div>

</div>

<script>
function showMaintenanceDetail(item) {
    document.getElementById('detailJudul').textContent = item.judul || '-';
    document.getElementById('detailPenyewa').textContent = item.nama_penyewa || '-';
    document.getElementById('detailApartemen').textContent = item.nama_apartemen || '-';
    document.getElementById('detailUnit').textContent = item.no_unit || '-';
    document.getElementById('detailStatus').textContent = item.status || '-';
    document.getElementById('detailDeskripsi').textContent = item.deskripsi || '-';
    document.getElementById('detailTanggalLapor').textContent = item.tgl_lapor || '-';
    document.getElementById('detailTanggalSelesai').textContent = item.tgl_selesai || '-';

    document.getElementById('maintenanceModal').classList.add('active');
}

function closeMaintenanceDetail() {
    document.getElementById('maintenanceModal').classList.remove('active');
}

document.getElementById('maintenanceModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeMaintenanceDetail();
    }
});
</script>

<?php
$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';
