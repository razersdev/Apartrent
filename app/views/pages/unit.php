
<?php

$pageTitle = 'Detail Kamar - ApartRent';

ob_start();

?>

<section class="unit-detail-section">

    <div class="unit-breadcrumb">
        <a href="<?= BASE_URL ?>/">Beranda</a>
        <span>/</span>
        <a href="<?= BASE_URL ?>/apartemen">Apartemen</a>
        <span>/</span>
        <span>Detail Kamar</span>
    </div>

    <div class="unit-detail-container">

        <!-- GALERI FOTO -->
        <div class="unit-gallery">

            <div class="unit-main-image">
                <img
                    src="<?= BASE_URL ?>/images/kamar reguler.png"
                    alt="Interior kamar apartemen"
                >
            </div>

            <div class="unit-thumbnail">
                <div class="unit-thumbnail-item">
                    <img src="<?= BASE_URL ?>/images/kamar reguler.png" alt="Foto kamar 1">
                </div>

                <div class="unit-thumbnail-item">
                    <img src="<?= BASE_URL ?>/images/vip.jpeg" alt="Foto kamar 2">
                </div>

                <div class="unit-thumbnail-item">
                    <img src="<?= BASE_URL ?>/images/kamar reguler.png" alt="Foto kamar 3">
                </div>
            </div>

        </div>

        <!-- INFORMASI KAMAR -->
        <div class="unit-information">

            <span class="unit-category">TIPE REGULER</span>

            <h1>Kamar Apartemen Reguler</h1>

            <p class="unit-description">
                Nikmati kenyamanan tinggal dengan desain ruangan
                modern dan fasilitas yang mendukung aktivitas harian Anda.
            </p>

            <div class="unit-divider"></div>

            <h3>Informasi Kamar</h3>

            <div class="unit-info-list">
                <div class="unit-info-item">
                    <span>Tipe Kamar</span>
                    <strong>Reguler</strong>
                </div>

                <div class="unit-info-item">
                    <span>Status</span>
                    <strong>Tersedia</strong>
                </div>

                <div class="unit-info-item">
                    <span>Durasi Sewa</span>
                    <strong>Bulanan</strong>
                </div>
            </div>

            <div class="unit-divider"></div>

            <h3>Fasilitas Kamar</h3>

            <div class="unit-facilities">
                <span>Tempat Tidur</span>
                <span>Lemari Pakaian</span>
                <span>Wi-Fi</span>
                <span>Kamar Mandi</span>
            </div>

            <div class="unit-price-box">
                <div>
                    <span>Harga Sewa</span>
                    <h2>Rp - / bulan</h2>
                </div>

                <a href="<?= BASE_URL ?>/penyewaan" class="btn-rent">
                    Sewa Sekarang
                </a>
            </div>

        </div>

    </div>

</section>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/main.php';

?>

