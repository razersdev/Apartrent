<?php

require_once BASE_PATH . '/app/views/partials/app-icon.php';

ob_start();

?>

<section class="rental-section">

    <!-- HEADER -->
    <div class="rental-heading">

        <div>

            <span class="rental-subtitle">
                APARTRENT RESIDENCE
            </span>

            <h1>Form Penyewaan</h1>

            <p>
                Lengkapi informasi penyewa dan detail pengajuan penyewaan.
            </p>

        </div>

    </div>


    <div class="rental-container">

        <form class="rental-form" action="" method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Session::csrfToken(), ENT_QUOTES, 'UTF-8') ?>">


            <!-- NOTIFIKASI ERROR -->
            <?php if ($error !== ''): ?>

                <div class="form-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php endif; ?>


            <!-- ================================== -->
            <!-- DATA PENYEWA -->
            <!-- ================================== -->

            <div class="rental-form-section">

                <h2>01. Data Penyewa</h2>

                <p>
                    Identitas diambil otomatis dari akun Anda.
                </p>

                <div class="rental-form-grid">

                    <!-- NAMA -->
                    <div class="form-group">

                        <label for="nama">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            id="nama"
                            value="<?= htmlspecialchars($nama, ENT_QUOTES, 'UTF-8') ?>"
                            readonly
                        >

                    </div>


                    <!-- KTP -->
                    <div class="form-group">

                        <label for="ktp">
                            Nomor KTP
                        </label>

                        <input
                            type="text"
                            id="ktp"
                            value="<?= htmlspecialchars($ktp, ENT_QUOTES, 'UTF-8') ?>"
                            readonly
                        >

                    </div>


                    <!-- EMAIL -->
                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                            readonly
                        >

                    </div>


                    <!-- TELEPON -->
                    <div class="form-group">

                        <label for="telepon">
                            Nomor Telepon
                        </label>

                        <input
                            type="tel"
                            id="telepon"
                            value="<?= htmlspecialchars($telepon, ENT_QUOTES, 'UTF-8') ?>"
                            readonly
                        >

                    </div>


                    <!-- ALAMAT -->
                    <div class="form-group full-width">

                        <label for="alamat">
                            Alamat
                        </label>

                        <textarea
                            id="alamat"
                            readonly
                        ><?= htmlspecialchars($alamat, ENT_QUOTES, 'UTF-8') ?></textarea>

                    </div>

                </div>

            </div>


            <!-- ================================== -->
            <!-- DETAIL PENYEWAAN -->
            <!-- ================================== -->

            <div class="rental-form-section">

                <h2>02. Detail Penyewaan</h2>

                <p>
                    Tentukan unit dan periode penyewaan.
                </p>

                <div class="rental-form-grid">

                    <!-- UNIT -->
                    <div class="form-group">

                        <label for="unit">
                            Pilih Unit
                        </label>

                        <select
                            id="unit"
                            name="unit"
                            required
                        >

                            <option value="">
                                Pilih unit tersedia
                            </option>

                            <?php foreach ($unitTersedia as $unit): ?>

                                <option
                                    value="<?= (int) $unit['id_unit'] ?>"
                                    data-tipe="<?= htmlspecialchars($unit['tipe'], ENT_QUOTES, 'UTF-8') ?>"
                                    <?= ((string) ($_POST['unit'] ?? '') === (string) $unit['id_unit']) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($unit['no_unit'], ENT_QUOTES, 'UTF-8') ?>
                                    -
                                    <?= htmlspecialchars($unit['tipe'], ENT_QUOTES, 'UTF-8') ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (empty($unitTersedia)): ?>

                            <small>
                                Saat ini belum ada unit yang tersedia.
                            </small>

                        <?php endif; ?>

                    </div>


                    <!-- TIPE KAMAR -->
                    <div class="form-group">

                        <label for="tipe">
                            Tipe Kamar
                        </label>

                        <select
                            id="tipe"
                            name="tipe"
                            required
                        >

                            <option value="">
                                Pilih tipe kamar
                            </option>

                            <?php foreach ($daftarTipe as $tipeUnit): ?>

                                <option
                                    value="<?= htmlspecialchars($tipeUnit, ENT_QUOTES, 'UTF-8') ?>"
                                    <?= (($_POST['tipe'] ?? '') === $tipeUnit) ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($tipeUnit, ENT_QUOTES, 'UTF-8') ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- TANGGAL MULAI -->
                    <div class="form-group">

                        <label for="tanggal_mulai">
                            Tanggal Mulai
                        </label>

                        <input
                            type="date"
                            id="tanggal_mulai"
                            name="tanggal_mulai"
                            value="<?= htmlspecialchars($_POST['tanggal_mulai'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                    </div>


                    <!-- TANGGAL SELESAI -->
                    <div class="form-group">

                        <label for="tanggal_selesai">
                            Tanggal Selesai
                        </label>

                        <input
                            type="date"
                            id="tanggal_selesai"
                            name="tanggal_selesai"
                            value="<?= htmlspecialchars($_POST['tanggal_selesai'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >

                    </div>


                    <!-- DEPOSIT -->
                    <div class="form-group full-width">

                        <label for="deposit">
                            Deposit (Rp)
                        </label>

                        <input
                            type="text"
                            id="deposit"
                            name="deposit"
                            placeholder="Contoh: 500.000"
                            inputmode="numeric"
                            autocomplete="off"
                            value="<?= htmlspecialchars(
                                preg_replace(
                                    '/\B(?=(\d{3})+(?!\d))/',
                                    '.',
                                    preg_replace('/\D/', '', $_POST['deposit'] ?? '')
                                ),
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                            required
                        >

                        <small>
                            Minimal deposit Rp500.000.
                        </small>

                    </div>

                </div>

            </div>


            <!-- ================================== -->
            <!-- TOMBOL AKSI -->
            <!-- ================================== -->

            <div class="rental-actions">

                <a
                    href="<?= htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') ?>"
                    class="btn-rental-back"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="btn-rental-submit"
                    <?= (!$profilPenyewa || empty($unitTersedia)) ? 'disabled' : '' ?>
                >
                    Kirim Pengajuan
                </button>

            </div>

        </form>


        <!-- ================================== -->
        <!-- ILUSTRASI -->
        <!-- ================================== -->

        <aside class="rental-illustration">

            <div class="rental-illustration-image">

                <span><?= appIcon('building') ?></span>

                <p>
                    ApartRent Residence
                </p>

            </div>

            <div class="rental-illustration-content">

                <span>
                    APARTRENT RESIDENCE
                </span>

                <h2>
                    Temukan Hunian Nyaman untuk Masa Depan Anda
                </h2>

                <p>
                    Nikmati kenyamanan tinggal dengan fasilitas
                    dan lingkungan yang mendukung.
                </p>

            </div>

        </aside>

    </div>

</section>


<!-- ========================================== -->
<!-- SINKRONISASI TIPE DENGAN UNIT -->
<!-- ========================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const unitSelect = document.getElementById('unit');
    const tipeSelect = document.getElementById('tipe');

    if (!unitSelect || !tipeSelect) {
        return;
    }

    function sinkronisasiTipe() {

        const selectedOption =
            unitSelect.options[unitSelect.selectedIndex];

        const tipe = selectedOption.dataset.tipe || '';

        if (tipe !== '') {
            tipeSelect.value = tipe;
        } else {
            tipeSelect.value = '';
        }
    }

    unitSelect.addEventListener('change', sinkronisasiTipe);

    sinkronisasiTipe();

});
</script>


<?php

$content = ob_get_clean();


// ==========================================
// 13. MEMILIH LAYOUT
// ==========================================

if ($isTenantView) {

    require BASE_PATH . '/app/views/layouts/dashboard.php';

} else {

    require BASE_PATH . '/app/views/layouts/main.php';

}

?>
