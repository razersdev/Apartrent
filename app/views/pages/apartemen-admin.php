<?php

require_once BASE_PATH . '/app/views/partials/app-icon.php';

$pageTitle = 'Profil Apartemen';
$apartemen = $apartemen ?? false;
$unitStatistics = $unitStatistics ?? [];
$csrfToken = Session::get('csrf_token');

if (!is_string($csrfToken) || $csrfToken === '') {
    $csrfToken = bin2hex(random_bytes(32));
    Session::set('csrf_token', $csrfToken);
}

$flashSuccess = Session::get('flash_success');
$flashError = Session::get('flash_error');
Session::set('flash_success', null);
Session::set('flash_error', null);

ob_start();
?>

<section class="apartment-profile-page">
    <header class="apartment-profile-heading">
        <div class="apartment-profile-icon" aria-hidden="true"><?= appIcon('building') ?></div>
        <div>
            <span class="apartment-profile-eyebrow">PENGELOLAAN PROPERTI</span>
            <h2>Profil Apartemen</h2>
            <p>Kelola informasi gedung ApartRent. Penyewa memilih unit, bukan apartemen.</p>
        </div>
    </header>

    <?php if ($flashSuccess): ?>
        <div class="apartment-profile-alert is-success" role="status">
            <?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
        <div class="apartment-profile-alert is-error" role="alert">
            <?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if (!$apartemen): ?>
        <div class="apartment-profile-empty">
            <h3>Profil apartemen belum tersedia</h3>
            <p>Tambahkan satu data apartemen melalui pengaturan database sebelum mengelola unit.</p>
        </div>
    <?php else: ?>
        <section class="apartment-unit-summary" aria-label="Ringkasan unit">
            <article class="apartment-unit-stat">
                <span>Total Unit</span>
                <strong><?= (int) ($apartemen['total_unit'] ?? 0) ?></strong>
            </article>
            <article class="apartment-unit-stat is-available">
                <span>Tersedia</span>
                <strong><?= (int) ($apartemen['unit_tersedia'] ?? 0) ?></strong>
            </article>
            <article class="apartment-unit-stat is-occupied">
                <span>Terisi</span>
                <strong><?= (int) ($apartemen['unit_terisi'] ?? 0) ?></strong>
            </article>
            <article class="apartment-unit-stat is-maintenance">
                <span>Perawatan</span>
                <strong><?= (int) ($apartemen['unit_perawatan'] ?? 0) ?></strong>
            </article>
        </section>

        <section class="apartment-profile-card">
            <div class="apartment-profile-card-heading">
                <div>
                    <h3>Informasi Gedung</h3>
                    <p>Perubahan informasi ini tidak mengubah data unit maupun kontrak.</p>
                </div>
                <span class="apartment-single-badge">1 Apartemen</span>
            </div>

            <form method="POST" action="<?= BASE_URL ?>/admin/apartemen">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id_apartemen" value="<?= (int) $apartemen['id_apartemen'] ?>">

                <div class="apartment-profile-form-grid">
                    <div class="apartment-profile-field">
                        <label for="nama-apartemen">Nama Apartemen</label>
                        <input
                            id="nama-apartemen"
                            name="nama"
                            type="text"
                            maxlength="150"
                            value="<?= htmlspecialchars($apartemen['nama'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="organization"
                            required
                        >
                    </div>

                    <div class="apartment-profile-field is-full">
                        <label for="alamat-apartemen">Alamat Lengkap</label>
                        <textarea
                            id="alamat-apartemen"
                            name="alamat"
                            rows="4"
                            maxlength="5000"
                            autocomplete="street-address"
                            required
                        ><?= htmlspecialchars($apartemen['alamat'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                </div>

                <div class="apartment-profile-actions">
                    <a href="<?= BASE_URL ?>/admin/unit">Lihat Manajemen Unit</a>
                    <button type="submit">Simpan Profil</button>
                </div>
            </form>
        </section>
    <?php endif; ?>
</section>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/dashboard.php';
