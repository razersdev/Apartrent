<?php

$pageTitle = 'Login - ApartRent';

$flashSuccess = Session::get('flash_success');
$flashError = Session::get('flash_error');
Session::set('flash_success', null);
Session::set('flash_error', null);

ob_start();
?>

<section class="auth-container">
    <div class="auth-card">

        <div class="auth-brand">
            <h1>ApartRent</h1>
            <p>Sistem Manajemen Sewa Apartemen</p>
        </div>

        <div class="auth-heading">
            <h2>Selamat Datang!</h2>
            <p>Silakan masuk ke akun Anda.</p>
        </div>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($flashError): ?>
            <div class="alert alert-error">
                <?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="<?= BASE_URL ?>/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">


            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email Anda"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="auth-button">
                Masuk
            </button>

        </form>

        <div class="auth-footer">
            <p class="auth-switch">
                Belum memiliki akun?
                <a href="<?= BASE_URL ?>/daftar">Daftar di sini</a>
            </p>

            <p>© <?= date('Y') ?> ApartRent. All rights reserved.</p>
        </div>

    </div>
</section>

<?php
$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/auth.php';
?>