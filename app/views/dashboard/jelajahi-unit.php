
<?php


require_once BASE_PATH . '/app/views/partials/app-icon.php';

$pageTitle = 'Jelajahi Unit - ApartRent';
$loadLandingCss = true;

// ==========================================
// KETERSEDIAAN UNIT DARI DATABASE
// ==========================================

$unitRepository = new UnitRepository($db);

$statusReguler = $unitRepository->countByType('reguler');
$statusVip = $unitRepository->countByType('vip');

$regulerTersedia = (int) ($statusReguler['Tersedia'] ?? 0);
$vipTersedia = (int) ($statusVip['Tersedia'] ?? 0);

$regulerPenuh = array_sum($statusReguler) > 0 && $regulerTersedia === 0;
$vipPenuh = array_sum($statusVip) > 0 && $vipTersedia === 0;

$semuaPenuh = $regulerPenuh && $vipPenuh;

$hargaReguler = $unitRepository->getMinPriceByType('reguler') ?? null;
$hargaVip = $unitRepository->getMinPriceByType('vip') ?? null;

ob_start();

?>

<div class="tenant-explore-page">

    <?php if ($semuaPenuh): ?>

        <div class="explore-notif explore-notif-full" role="alert">
            <strong>Unit penuh.</strong>
            Saat ini tidak ada unit tersedia, sehingga pemesanan belum dapat dilakukan.
            Silakan cek kembali nanti.
        </div>

    <?php endif; ?>

    <!-- HERO SECTION -->
    <section class="hero-section">

        <div class="hero-content">

            <span class="hero-label">APARTRENT RESIDENCE</span>

            <h1>
                Apartemen Modern
                <br>
                untuk Hidup Lebih Baik
            </h1>

            <p>
                Nikmati kenyamanan tinggal di apartemen
                kami dengan fasilitas lengkap dan lokasi strategis.
            </p>

            <?php if ($semuaPenuh): ?>

                <button type="button" class="btn-hero" disabled>
                    Unit Penuh
                </button>

            <?php else: ?>

                <a href="#tipe-kamar" class="btn-hero">
                    Pesan Sekarang
                    <span>&rarr;</span>
                </a>

            <?php endif; ?>

        </div>

    </section>

    <!-- FEATURE SECTION -->
    <section class="feature-section">

        <div class="feature-item">
            <span class="feature-icon"><?= appIcon('pin') ?></span>
            <span>Lokasi Strategis</span>
        </div>

        <div class="feature-item">
            <span class="feature-icon"><?= appIcon('shield') ?></span>
            <span>Keamanan 24 Jam</span>
        </div>

        <div class="feature-item">
            <span class="feature-icon"><?= appIcon('wifi') ?></span>
            <span>Wi-Fi Cepat</span>
        </div>

        <div class="feature-item">
            <span class="feature-icon"><?= appIcon('headphones') ?></span>
            <span>Layanan Profesional</span>
        </div>

    </section>

    <!-- ROOM SECTION -->
    <section class="room-section" id="tipe-kamar">

        <div class="section-heading">

            <span class="section-subtitle">PILIHAN HUNIAN</span>

            <h2>Pilih Tipe Kamar</h2>

            <p>
                Temukan kamar yang sesuai dengan kebutuhan
                dan kenyamanan tinggal Anda.
            </p>

        </div>

        <div class="room-container">

            <!-- KAMAR REGULER -->
            <div class="room-card">

                <div class="room-image room-image-regular">

                    <span class="room-badge badge-regular">
                        Reguler
                    </span>

                </div>

                <div class="room-content">

                    <h3>Kamar Reguler</h3>

                    <p>
                        Fasilitas standar dengan harga terjangkau.
                    </p>

                    <?php if ($regulerPenuh): ?>

                        <p class="room-status room-status-full">
                            Unit penuh — tidak dapat dipesan saat ini.
                        </p>

                    <?php else: ?>

                        <p class="room-status room-status-available">
                            Tersedia: <?= $regulerTersedia ?> unit
                        </p>

                    <?php endif; ?>

                    <div class="room-bottom">

                        <div class="room-price">
                            <span>Mulai dari</span>
                            <strong><?= $hargaReguler === null ? '-' : 'Rp' . number_format($hargaReguler, 0, ',', '.') ?> / bulan</strong>
                        </div>

                        <?php if ($regulerPenuh): ?>

                            <button type="button" class="btn-detail" disabled>
                                Unit Penuh
                            </button>

                        <?php else: ?>

                            <a
                                href="<?= BASE_URL ?>/penyewa/unit/reguler"
                                class="btn-detail"
                            >
                                Lihat Detail &rarr;
                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

            <!-- KAMAR VIP -->
            <div class="room-card">

                <div class="room-image room-image-vip">

                    <span class="room-badge badge-vip">
                        VIP
                    </span>

                </div>

                <div class="room-content">

                    <h3>Kamar VIP</h3>

                    <p>
                        Fasilitas lebih lengkap dengan kenyamanan premium.
                    </p>

                    <?php if ($vipPenuh): ?>

                        <p class="room-status room-status-full">
                            Unit penuh — tidak dapat dipesan saat ini.
                        </p>

                    <?php else: ?>

                        <p class="room-status room-status-available">
                            Tersedia: <?= $vipTersedia ?> unit
                        </p>

                    <?php endif; ?>

                    <div class="room-bottom">

                        <div class="room-price">
                            <span>Mulai dari</span>
                            <strong><?= $hargaVip === null ? '-' : 'Rp' . number_format($hargaVip, 0, ',', '.') ?> / bulan</strong>
                        </div>

                        <?php if ($vipPenuh): ?>

                            <button type="button" class="btn-detail" disabled>
                                Unit Penuh
                            </button>

                        <?php else: ?>

                            <a
                                href="<?= BASE_URL ?>/penyewa/unit/vip"
                                class="btn-detail"
                            >
                                Lihat Detail &rarr;
                            </a>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

    </section>

</div>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/dashboard.php';

?>
