
<?php
$user = Auth::user();
$pageTitle = 'Manajemen Kontrak';
$pesanSukses = Session::get('flash_success') ?? '';
$pesanError = Session::get('flash_error') ?? '';
Session::set('flash_success', null);
Session::set('flash_error', null);

// ==========================================
// KONTEN HALAMAN
// ==========================================
ob_start();
?>

<div class="contract-page">
    <div class="contract-header">
        <div>
            <span class="contract-eyebrow">MANAJEMEN PROPERTI</span>
            <h2>Manajemen Kontrak</h2>
            <p>Kelola perjanjian penyewaan unit apartemen.</p>
        </div>
        <a href="<?= BASE_URL ?>/dashboard/pengelola" class="contract-back">
            Kembali ke Dashboard
        </a>
    </div>

    <!-- NOTIFIKASI -->
    <?php if ($pesanSukses): ?>
        <div class="contract-alert contract-alert-success">
            <?= htmlspecialchars($pesanSukses) ?>
        </div>
    <?php endif; ?>

    <?php if ($pesanError): ?>
        <div class="contract-alert contract-alert-error">
            <?= htmlspecialchars($pesanError) ?>
        </div>
    <?php endif; ?>

    <!-- FORM PEMBUATAN KONTRAK -->
    <section class="contract-card">
        <div class="contract-card-header">
            <div>
                <h3>Buat Kontrak Baru</h3>
                <p>Lengkapi informasi untuk membuat kontrak penyewaan.</p>
            </div>
            <span class="contract-draft-label">DRAF BARU</span>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/pengelola/kontrak" class="contract-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="aksi" value="buat">

            <!-- INFORMASI PENYEWA -->
            <div class="contract-section-title">
                <span class="contract-section-number">01</span>
                <div>
                    <h4>Informasi Penyewa</h4>
                    <p>Pilih penyewa yang akan membuat kontrak.</p>
                </div>
            </div>

            <div class="contract-field full-width">
                <label for="id_penyewa">Pilih Penyewa</label>
                <select name="id_penyewa" id="id_penyewa" required>
                    <option value="">Pilih penyewa</option>
                    <?php foreach ($daftarPenyewa as $penyewa): ?>
                        <option value="<?= (int) $penyewa['id_penyewa'] ?>">
                            Penyewa #<?= (int) $penyewa['id_penyewa'] ?> — KTP: <?= htmlspecialchars($penyewa['no_ktp'] ?? '-') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="contract-divider"></div>

            <!-- INFORMASI UNIT -->
            <div class="contract-section-title">
                <span class="contract-section-number">02</span>
                <div>
                    <h4>Informasi Unit</h4>
                    <p>Tentukan unit apartemen yang akan disewakan.</p>
                </div>
            </div>

            <div class="contract-field full-width">
                <label for="id_unit">Pilih Unit Tersedia</label>
                <select name="id_unit" id="id_unit" required>
                    <option value="">Pilih unit tersedia</option>
                    <?php foreach ($daftarUnit as $unit): ?>
                        <option
                            value="<?= (int) $unit['id_unit'] ?>"
                            data-harga="<?= (float) $unit['harga_sewa'] ?>"
                        >
                            <?= htmlspecialchars($unit['no_unit']) ?> — <?= htmlspecialchars($unit['tipe']) ?> — Rp <?= number_format((float) $unit['harga_sewa'], 0, ',', '.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <small>Hanya unit dengan status Tersedia yang ditampilkan.</small>
            </div>

            <div class="contract-divider"></div>

            <!-- PERIODE DAN BIAYA -->
            <div class="contract-section-title">
                <span class="contract-section-number">03</span>
                <div>
                    <h4>Periode dan Biaya</h4>
                    <p>Tentukan masa berlaku dan biaya kontrak.</p>
                </div>
            </div>

            <div class="contract-field">
                <label for="tgl_mulai">Tanggal Mulai</label>
                <input type="date" name="tgl_mulai" id="tgl_mulai" required>
            </div>

            <div class="contract-field">
                <label for="tgl_selesai">Tanggal Selesai</label>
                <input type="date" name="tgl_selesai" id="tgl_selesai" required>
            </div>

            <div class="contract-field">
                <label for="harga_sewa">Harga Sewa (Rp)</label>
                <input
                    type="number"
                    name="harga_sewa"
                    id="harga_sewa"
                    min="1"
                    step="1"
                    placeholder="Contoh: 2500000"
                    required
                >
            </div>

            <div class="contract-field">
                <label for="deposit">Deposit (Rp)</label>
                <input
                    type="number"
                    name="deposit"
                    id="deposit"
                    min="0"
                    step="1"
                    placeholder="Contoh: 500000"
                    required
                >
            </div>

            <div class="contract-form-footer">
                <p>Kontrak akan disimpan dengan status <strong>Draf</strong>.</p>
                <button type="submit" class="contract-submit">
                    Simpan Kontrak Draf
                </button>
            </div>
        </form>
    </section>

    <!-- DAFTAR KONTRAK -->
    <section class="contract-card contract-list-card">
        <div class="contract-card-header">
            <div>
                <h3>Daftar Kontrak</h3>
                <p>Informasi seluruh kontrak penyewaan.</p>
            </div>
            <span class="contract-count">
                <?= count($daftarKontrak) ?> Kontrak
            </span>
        </div>

        <?php if (empty($daftarKontrak)): ?>
            <div class="contract-empty">
                <h4>Belum Ada Kontrak</h4>
                <p>Kontrak yang dibuat akan ditampilkan di sini.</p>
            </div>
        <?php else: ?>
            <div class="contract-table-wrapper">
                <table class="contract-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>No. Kontrak</th>
                            <th>Penyewa</th>
                            <th>Unit</th>
                            <th>Periode</th>
                            <th>Harga Sewa</th>
                            <th>Deposit</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftarKontrak as $index => $kontrak): ?>
                            <?php
                            $status = $kontrak['status'];
                            $statusClass = match ($status) {
                                'Aktif' => 'active',
                                'Draf' => 'draft',
                                'Selesai' => 'finished',
                                'Dibatalkan' => 'cancelled',
                                default => 'unknown'
                            };
                            ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($kontrak['no_kontrak']) ?></strong>
                                </td>
                                <td>#<?= (int) $kontrak['id_penyewa'] ?></td>
                                <td>#<?= (int) $kontrak['id_unit'] ?></td>
                                <td>
                                    <div class="contract-period">
                                        <?= htmlspecialchars($kontrak['tgl_mulai']) ?>
                                        <span>s/d</span>
                                        <?= htmlspecialchars($kontrak['tgl_selesai']) ?>
                                    </div>
                                </td>
                                <td>
                                    Rp <?= number_format((float) $kontrak['harga_sewa'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    Rp <?= number_format((float) $kontrak['deposit'], 0, ',', '.') ?>
                                </td>
                                <td>
                                    <span class="contract-status <?= $statusClass ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($status === 'Draf'): ?>
                                        <form
                                            method="POST"
                                            action="<?= BASE_URL ?>/pengelola/kontrak"
                                            class="contract-activate-form"
                                            data-confirm="Aktifkan kontrak ini? Unit akan berubah menjadi Terisi dan tagihan pertama akan dibuat."
                                        >
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="aksi" value="aktifkan">
                                            <input type="hidden" name="id_kontrak" value="<?= (int) $kontrak['id_kontrak'] ?>">
                                            <button type="submit" class="contract-activate-button">
                                                Aktifkan
                                            </button>
                                        </form>
                                    <?php elseif ($status === 'Aktif'): ?>
                                        <span class="contract-action-muted">Sedang Aktif</span>
                                    <?php else: ?>
                                        <span class="contract-action-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<!-- JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const unitSelect = document.getElementById('id_unit');
    const hargaInput = document.getElementById('harga_sewa');
    const tanggalMulai = document.getElementById('tgl_mulai');
    const tanggalSelesai = document.getElementById('tgl_selesai');

    // AUTOFILL HARGA UNIT
    if (unitSelect && hargaInput) {
        unitSelect.addEventListener('change', function () {
            const option = this.options[this.selectedIndex];
            hargaInput.value = option.dataset.harga || '';
        });
    }

    // VALIDASI TANGGAL
    if (tanggalMulai && tanggalSelesai) {
        tanggalMulai.addEventListener('change', function () {
            tanggalSelesai.min = this.value;

            if (tanggalSelesai.value && tanggalSelesai.value <= this.value) {
                tanggalSelesai.value = '';
            }
        });
    }

    // KONFIRMASI AKTIVASI KONTRAK
    const activationForms = document.querySelectorAll('.contract-activate-form');

    activationForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const konfirmasi = window.confirm(form.dataset.confirm);

            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    });
});
</script>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/dashboard.php';
?>
