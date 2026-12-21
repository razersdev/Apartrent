
<?php

require_once BASE_PATH . '/app/Core/Auth.php';
require_once BASE_PATH . '/app/Core/Session.php';


$pageTitle = 'Manajemen Pengguna';

$daftarPengguna = $daftarPengguna ?? [];

$totalPengguna = count($daftarPengguna);
$totalAktif = 0;
$totalNonaktif = 0;

foreach ($daftarPengguna as $pengguna) {
    if ((int) ($pengguna['aktif'] ?? 0) === 1) {
        $totalAktif++;
    } else {
        $totalNonaktif++;
    }
}

// Token CSRF untuk seluruh form
$csrfToken = Session::get('csrf_token');

if (!$csrfToken) {
    $csrfToken = bin2hex(random_bytes(32));
    Session::set('csrf_token', $csrfToken);
}

$flashSuccess = Session::get('flash_success');
$flashError = Session::get('flash_error');

Session::set('flash_success', null);
Session::set('flash_error', null);

$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

ob_start();

?>

<section class="user-management">

    <div class="user-page-heading">
        <div>
            <h2>Manajemen Pengguna</h2>
            <p>Kelola akun Administrator, Pengelola, dan Penyewa ApartRent.</p>
        </div>

        <a href="<?= BASE_URL ?>/dashboard/admin" class="user-back-button">
            Kembali ke Dashboard
        </a>
    </div>

    <?php if ($flashSuccess): ?>
        <div class="user-alert user-alert-success">
            <?= $e($flashSuccess) ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="user-alert user-alert-error">
            <?= $e($flashError) ?>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->
    <div class="user-statistics">

        <div class="user-stat-card">
            <span>Total Pengguna</span>
            <strong><?= $totalPengguna ?></strong>
            <small>Seluruh akun terdaftar</small>
        </div>

        <div class="user-stat-card">
            <span>Pengguna Aktif</span>
            <strong><?= $totalAktif ?></strong>
            <small>Akun yang dapat digunakan</small>
        </div>

        <div class="user-stat-card">
            <span>Pengguna Nonaktif</span>
            <strong><?= $totalNonaktif ?></strong>
            <small>Akun yang dinonaktifkan</small>
        </div>

    </div>

    <!-- TAMBAH PENGGUNA -->
    <details class="user-form-panel">

        <summary>+ Tambah Pengguna Baru</summary>

        <form method="POST" action="<?= BASE_URL ?>/pengguna" class="user-form">

            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
            <input type="hidden" name="action" value="create">

            <div class="user-form-grid">

                <div class="user-form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        maxlength="100"
                        required
                        placeholder="Masukkan nama lengkap"
                    >
                </div>

                <div class="user-form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="nama@email.com"
                    >
                </div>

                <div class="user-form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="8"
                        required
                        placeholder="Minimal 8 karakter"
                    >
                </div>

                <div class="user-form-group">
                    <label for="peran">Peran Pengguna</label>
                    <select id="peran" name="peran" required>
                        <option value="">Pilih peran</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Pengelola">Pengelola</option>
                        <option value="Penyewa">Penyewa</option>
                    </select>
                </div>

                <div class="user-form-group">
                    <label for="no_ktp">Nomor KTP</label>
                    <input
                        type="text"
                        id="no_ktp"
                        name="no_ktp"
                        maxlength="16"
                        inputmode="numeric"
                        placeholder="16 digit, khusus Penyewa"
                    >
                </div>

                <div class="user-form-group">
                    <label for="no_telepon">Nomor Telepon</label>
                    <input
                        type="text"
                        id="no_telepon"
                        name="no_telepon"
                        maxlength="15"
                        inputmode="numeric"
                        placeholder="Nomor telepon, khusus Penyewa"
                    >
                </div>

                <div class="user-form-group user-form-full">
                    <label for="alamat">Alamat</label>
                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="3"
                        placeholder="Alamat lengkap, khusus Penyewa"
                    ></textarea>
                </div>

            </div>

            <button type="submit" class="user-primary-button">
                Simpan Pengguna
            </button>

        </form>

    </details>

    <!-- DAFTAR PENGGUNA -->
    <section class="user-table-panel">

        <div class="user-table-heading">
            <div>
                <h3>Daftar Pengguna</h3>
                <p>Informasi seluruh akun yang terdaftar di ApartRent.</p>
            </div>

            <input
                type="search"
                id="userSearch"
                class="user-search"
                placeholder="Cari nama atau email..."
            >
        </div>

        <div class="user-table-wrapper">

            <table class="user-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pengguna</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="userTableBody">

                    <?php if (empty($daftarPengguna)): ?>

                        <tr>
                            <td colspan="6" class="user-empty">
                                Belum ada data pengguna.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarPengguna as $index => $pengguna): ?>

                            <?php
                                $id = (int) $pengguna['id_pengguna'];
                                $aktif = (int) ($pengguna['aktif'] ?? 0) === 1;
                                $isCurrentUser = $id === (int) (Auth::user()['id_pengguna'] ?? 0);
                            ?>

                            <tr class="user-table-row">

                                <td><?= $index + 1 ?></td>

                                <td>
                                    <strong><?= $e($pengguna['nama']) ?></strong>
                                    <?php if ($isCurrentUser): ?>
                                        <small class="user-current-label">Akun Anda</small>
                                    <?php endif; ?>
                                </td>

                                <td><?= $e($pengguna['email']) ?></td>

                                <td>
                                    <span class="user-role">
                                        <?= $e($pengguna['peran']) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="user-status <?= $aktif ? 'status-active' : 'status-inactive' ?>">
                                        <?= $aktif ? 'Aktif' : 'Nonaktif' ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="user-actions">

                                        <details class="user-edit-details">

                                            <summary class="user-edit-button">
                                                Edit
                                            </summary>

                                            <div class="user-edit-panel">

                                                <form method="POST" action="<?= BASE_URL ?>/pengguna">

                                                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="id_pengguna" value="<?= $id ?>">

                                                    <label>Nama</label>
                                                    <input
                                                        type="text"
                                                        name="nama"
                                                        maxlength="100"
                                                        value="<?= $e($pengguna['nama']) ?>"
                                                        required
                                                    >

                                                    <label>Email</label>
                                                    <input
                                                        type="email"
                                                        name="email"
                                                        value="<?= $e($pengguna['email']) ?>"
                                                        required
                                                    >

                                                    <label>Password Baru</label>
                                                    <input
                                                        type="password"
                                                        name="password"
                                                        minlength="8"
                                                        placeholder="Kosongkan jika tidak diubah"
                                                    >

                                                    <button type="submit" class="user-primary-button">
                                                        Simpan Perubahan
                                                    </button>

                                                </form>

                                            </div>

                                        </details>

                                        <form
                                            method="POST"
                                            action="<?= BASE_URL ?>/pengguna"
                                            onsubmit="return confirm('Yakin ingin <?= $aktif ? 'menonaktifkan' : 'mengaktifkan' ?> akun ini?')"
                                        >

                                            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken) ?>">
                                            <input type="hidden" name="action" value="status">
                                            <input type="hidden" name="id_pengguna" value="<?= $id ?>">
                                            <input type="hidden" name="aktif" value="<?= $aktif ? 0 : 1 ?>">

                                            <button
                                                type="submit"
                                                class="<?= $aktif ? 'user-disable-button' : 'user-enable-button' ?>"
                                                <?= $isCurrentUser ? 'disabled title="Tidak dapat menonaktifkan akun sendiri"' : '' ?>
                                            >
                                                <?= $aktif ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>

                                        </form>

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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('userSearch');
    const tableRows = document.querySelectorAll('.user-table-row');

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
