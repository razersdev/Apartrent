<?php

$flashError = Session::get('flash_error');
Session::set('flash_error', null);

$pageTitle = 'Daftar Akun - ApartRent';

ob_start();

?>

<section class="auth-container">
    <div class="auth-card">

        <div class="auth-brand">
            <h1>ApartRent</h1>
            <p>Sistem Manajemen Sewa Apartemen</p>
        </div>

        <div class="auth-heading">
            <h2>Buat Akun Baru</h2>
            <p>Lengkapi data berikut untuk mendaftar sebagai penyewa.</p>
        </div>

        <?php if ($flashError): ?>

            <div class="alert alert-error">
                <?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?>
            </div>

        <?php endif; ?>

        <form
            action="<?= BASE_URL ?>/register"
            method="POST"
        >
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">


            <div class="form-group">
                <label for="nama">Nama Lengkap</label>

                <input
                    type="text"
                    id="nama"
                    name="nama"
                    placeholder="Masukkan nama lengkap"
                    maxlength="100"
                    pattern="[A-Za-zÀ-ÖØ-öø-ÿ]+(?:[ '-][A-Za-zÀ-ÖØ-öø-ÿ]+)*"
                    title="Nama hanya boleh huruf, spasi, tanda hubung, atau apostrof"
                    required
                >

                <small>Nama harus berupa huruf, bukan angka.</small>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="contoh@email.com"
                    maxlength="255"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    minlength="8"
                    required
                >

                <small>Password minimal 8 karakter.</small>
            </div>

            <div class="form-group">
                <label for="no_ktp">Nomor KTP</label>

                <input
                    type="text"
                    id="no_ktp"
                    name="no_ktp"
                    placeholder="Masukkan 16 digit nomor KTP"
                    maxlength="16"
                    minlength="16"
                    pattern="[0-9]{16}"
                    inputmode="numeric"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_telepon">Nomor Telepon</label>

                <input
                    type="tel"
                    id="no_telepon"
                    name="no_telepon"
                    placeholder="Contoh: 081234567890"
                    minlength="10"
                    maxlength="15"
                    pattern="[0-9]{10,15}"
                    inputmode="numeric"
                    required
                >
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap</label>

                <textarea
                    id="alamat"
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"
                    required
                ></textarea>
            </div>

            <button type="submit" class="auth-button">
                Daftar Sekarang
            </button>

        </form>

        <div class="auth-footer auth-switch">
            <p>
                Sudah memiliki akun?
                <a href="<?= BASE_URL ?>/masuk">Masuk di sini</a>
            </p>
        </div>

    </div>
</section>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/auth.php';
