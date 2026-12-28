<?php

$pageTitle = 'Pilihan Kamar Apartemen - ApartRent';

$unitRepository = new UnitRepository($db);

$statusReguler = $unitRepository->countByType('reguler');
$statusVip = $unitRepository->countByType('vip');

$regulerTersedia = (int) ($statusReguler['Tersedia'] ?? 0);
$vipTersedia = (int) ($statusVip['Tersedia'] ?? 0);

$regulerPenuh = array_sum($statusReguler) > 0 && $regulerTersedia === 0;
$vipPenuh = array_sum($statusVip) > 0 && $vipTersedia === 0;

$hargaReguler = $unitRepository->getMinPriceByType('reguler') ?? null;
$hargaVip = $unitRepository->getMinPriceByType('vip') ?? null;

ob_start();

?>

<section class="room-section" id="tipe-kamar">

    <div class="section-heading">
        <span class="section-subtitle">PILIHAN HUNIAN</span>
        <h1>Pilih Tipe Kamar</h1>
        <p>Temukan kamar yang sesuai dengan kebutuhan dan kenyamanan tinggal Anda.</p>
    </div>

    <div class="room-container">

        <article class="room-card">
            <div class="room-image room-image-regular">
                <span class="room-badge badge-regular">Reguler</span>
            </div>

            <div class="room-content">
                <h2>Kamar Reguler</h2>
                <p>Fasilitas standar dengan harga terjangkau.</p>

                <?php if ($regulerPenuh): ?>
                    <p class="room-status room-status-full" role="status">
                        Unit penuh — tidak dapat dipesan saat ini.
                    </p>
                <?php else: ?>
                    <p class="room-status room-status-available" role="status">
                        Tersedia: <?= $regulerTersedia ?> unit
                    </p>
                <?php endif; ?>

                <div class="room-bottom">
                    <div class="room-price">
                        <span>Mulai dari</span>
                        <strong><?= $hargaReguler === null ? '-' : 'Rp' . number_format($hargaReguler, 0, ',', '.') ?> / bulan</strong>
                    </div>

                    <a href="<?= BASE_URL ?>/unit/reguler" class="btn-detail">
                        Lihat Detail &rarr;
                    </a>
                </div>
            </div>
        </article>

        <article class="room-card">
            <div class="room-image room-image-vip">
                <span class="room-badge badge-vip">VIP</span>
            </div>

            <div class="room-content">
                <h2>Kamar VIP</h2>
                <p>Fasilitas lebih lengkap dengan kenyamanan premium.</p>

                <?php if ($vipPenuh): ?>
                    <p class="room-status room-status-full" role="status">
                        Unit penuh — tidak dapat dipesan saat ini.
                    </p>
                <?php else: ?>
                    <p class="room-status room-status-available" role="status">
                        Tersedia: <?= $vipTersedia ?> unit
                    </p>
                <?php endif; ?>

                <div class="room-bottom">
                    <div class="room-price">
                        <span>Mulai dari</span>
                        <strong><?= $hargaVip === null ? '-' : 'Rp' . number_format($hargaVip, 0, ',', '.') ?> / bulan</strong>
                    </div>

                    <a href="<?= BASE_URL ?>/unit/vip" class="btn-detail">
                        Lihat Detail &rarr;
                    </a>
                </div>
            </div>
        </article>

    </div>
</section>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/main.php';

?>
