
<?php

require_once BASE_PATH . '/app/Core/Auth.php';
require_once BASE_PATH . '/app/Core/Session.php';

Auth::requireRole('Penyewa');

$pageTitle = 'Profil Saya';

$profil = $profil ?? [];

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

<section class="profil-page">

    <div class="profil-heading">
        <p>Kelola informasi pribadi dan keamanan akun ApartRent.</p>
    </div>

    <!-- NOTIFIKASI -->
    <?php if ($flashSuccess): ?>

        <div class="profil-alert profil-alert-success">
            <?= $e($flashSuccess) ?>
        </div>

    <?php endif; ?>

    <?php if ($flashError): ?>

        <div class="profil-alert profil-alert-error">
            <?= $e($flashError) ?>
        </div>

    <?php endif; ?>


    <!-- INFORMASI PROFIL -->
    <section class="profil-card">

        <div class="profil-card-heading">

            <h3>Informasi Pribadi</h3>

            <p>
                Perbarui informasi pribadi yang terhubung
                dengan akun ApartRent kamu.
            </p>

        </div>

        <form
            method="POST"
            action="<?= BASE_URL ?>/penyewa/profil"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <div class="profil-form-grid">

                <!-- NAMA -->
                <div class="profil-form-group">

                    <label for="nama">Nama Lengkap</label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        maxlength="100"
                        value="<?= $e($profil['nama'] ?? '') ?>"
                        placeholder="Masukkan nama lengkap"
                        required
                    >

                </div>

                <!-- EMAIL -->
                <div class="profil-form-group">

                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= $e($profil['email'] ?? '') ?>"
                        placeholder="nama@email.com"
                        required
                    >

                </div>

                <!-- NOMOR KTP -->
                <div class="profil-form-group">

                    <label for="no_ktp">Nomor KTP</label>

                    <?php
                    $noKtp = (string) ($profil['no_ktp'] ?? '');
                    $ktpTersamar = $noKtp === ''
                        ? '-'
                        : str_repeat('•', max(0, strlen($noKtp) - 4)) . substr($noKtp, -4);
                    ?>
                    <input
                        type="text"
                        id="no_ktp"
                        value="<?= $e($ktpTersamar) ?>"
                        readonly
                        aria-describedby="ktp-note"
                    >

                    <small class="profil-form-note" id="ktp-note">
                        Nomor KTP disamarkan untuk menjaga privasi dan tidak dapat diubah di sini.
                    </small>

                </div>

                <!-- NOMOR TELEPON -->
                <div class="profil-form-group">

                    <label for="no_telepon">Nomor Telepon</label>

                    <input
                        type="tel"
                        id="no_telepon"
                        name="no_telepon"
                        maxlength="20"
                        value="<?= $e($profil['no_telepon'] ?? '') ?>"
                        placeholder="Masukkan nomor telepon"
                        autocomplete="tel"
                        inputmode="tel"
                        required
                    >

                </div>

                <!-- ALAMAT -->
                <div class="profil-form-group profil-form-full">

                    <label for="alamat">Alamat Lengkap</label>

                    <textarea
                        id="alamat"
                        name="alamat"
                        rows="4"
                        placeholder="Masukkan alamat lengkap"
                        required
                    ><?= $e($profil['alamat'] ?? '') ?></textarea>

                </div>

            </div>

            <button
                type="submit"
                class="profil-primary-button"
            >
                Simpan Perubahan Profil
            </button>

        </form>

    </section>


    <!-- KEAMANAN AKUN -->
    <section class="profil-card">

        <div class="profil-card-heading">

            <h3>Keamanan Akun</h3>

            <p>
                Ubah password secara berkala untuk menjaga
                keamanan akun ApartRent.
            </p>

        </div>

        <div class="profil-security-info">

            Pastikan password baru minimal 8 karakter.
            Kamu harus memasukkan password lama untuk
            melakukan perubahan password.

        </div>

        <form
            method="POST"
            action="<?= BASE_URL ?>/penyewa/profil/password"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <div class="profil-form-grid">

                <!-- PASSWORD LAMA -->
                <div class="profil-form-group profil-form-full">

                    <label for="password_lama">
                        Password Lama
                    </label>

                    <div class="profil-password-field">
                        <input
                            type="password"
                            id="password_lama"
                            name="password_lama"
                            placeholder="Masukkan password lama"
                            autocomplete="current-password"
                            required
                        >
                        <button class="profil-password-toggle" type="button" data-password-toggle="password_lama" aria-pressed="false">Tampilkan</button>
                    </div>

                </div>

                <!-- PASSWORD BARU -->
                <div class="profil-form-group">

                    <label for="password_baru">
                        Password Baru
                    </label>

                    <div class="profil-password-field">
                        <input
                            type="password"
                            id="password_baru"
                            name="password_baru"
                            minlength="8"
                            placeholder="Minimal 8 karakter"
                            autocomplete="new-password"
                            required
                        >
                        <button class="profil-password-toggle" type="button" data-password-toggle="password_baru" aria-pressed="false">Tampilkan</button>
                    </div>

                </div>

                <!-- KONFIRMASI PASSWORD -->
                <div class="profil-form-group">

                    <label for="konfirmasi_password">
                        Konfirmasi Password Baru
                    </label>

                    <div class="profil-password-field">
                        <input
                            type="password"
                            id="konfirmasi_password"
                            name="konfirmasi_password"
                            minlength="8"
                            placeholder="Ulangi password baru"
                            autocomplete="new-password"
                            required
                        >
                        <button class="profil-password-toggle" type="button" data-password-toggle="konfirmasi_password" aria-pressed="false">Tampilkan</button>
                    </div>

                </div>

            </div>

            <button
                type="submit"
                class="profil-primary-button"
            >
                Perbarui Password
            </button>

        </form>

    </section>

</section>

<script>
document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;

        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.textContent = showPassword ? 'Sembunyikan' : 'Tampilkan';
        button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
    });
});
</script>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
