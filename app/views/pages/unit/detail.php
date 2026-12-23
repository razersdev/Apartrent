
<?php

// ==========================================
// MENENTUKAN JENIS AKSES
// ==========================================

$isTenantView = in_array(
    $requestUri,
    [
        '/penyewa/unit/reguler',
        '/penyewa/unit/vip'
    ],
    true
);

// Proteksi halaman khusus penyewa
if ($isTenantView) {
    }

// ==========================================
// MENENTUKAN TIPE UNIT
// ==========================================

$unitType = in_array(
    $requestUri,
    [
        '/unit/vip',
        '/penyewa/unit/vip'
    ],
    true
) ? 'vip' : 'reguler';

// ==========================================
// KETERSEDIAAN UNIT DARI DATABASE
// ==========================================

$unitRepository = new UnitRepository($db);

$statusUnit = $unitRepository->countByType($unitType);

$totalUnit = array_sum($statusUnit);

$unitTersedia = (int) ($statusUnit['Tersedia'] ?? 0);
$unitTerisi = (int) ($statusUnit['Terisi'] ?? 0);
$unitPerawatan = (int) ($statusUnit['Perawatan'] ?? 0);

$semuaPenuh = $totalUnit > 0 && $unitTersedia === 0;

// ==========================================
// DATA UNIT
// ==========================================

$unitData = [

    'reguler' => [

        'title' => 'Kamar Apartemen Reguler',

        'category' => 'TIPE REGULER',

        'description' => 'Nikmati kenyamanan tinggal dengan desain ruangan modern dan fasilitas yang mendukung aktivitas harian Anda.',

        'price' => 'Rp3.000.000',

        'facilities' => [
            'Tempat Tidur',
            'Lemari Pakaian',
            'Meja Kerja',
            'Wi-Fi',
            'Kamar Mandi'
        ],

        'images' => [
            'kamar reguler.png' => 'Kamar utama Reguler',
            'kamar_mandi_reguler.png' => 'Kamar mandi Reguler',
            'tv_reguler.png' => 'Area TV dan fasilitas Reguler'
        ]

    ],

    'vip' => [

        'title' => 'Kamar Apartemen VIP',

        'category' => 'TIPE VIP',

        'description' => 'Nikmati pengalaman tinggal lebih nyaman dengan interior premium dan fasilitas yang menunjang kebutuhan Anda.',

        'price' => 'Rp5.000.000',

        'facilities' => [
            'King Bed',
            'Sofa',
            'Smart TV',
            'Wi-Fi',
            'Kamar Mandi Premium'
        ],

        'images' => [
            'utama_vip.png' => 'Kamar tidur VIP',
            'sofa.png' => 'Area sofa VIP',
            'kamar_mandi_vip.png' => 'Kamar mandi VIP'
        ]

    ]

];

// ==========================================
// MENGAMBIL DATA UNIT
// ==========================================

$data = $unitData[$unitType];

// Harga mengikuti unit termurah dari database untuk tipe ini
$unitTermurah = $unitRepository->findCheapestByType($unitType);

if ($unitTermurah) {
    $data['price'] = 'Rp' . number_format((float) $unitTermurah['harga_sewa'], 0, ',', '.');
}

$imageFolder = BASE_URL . '/images/' . $unitType . '/';

$images = [];

foreach ($data['images'] as $filename => $alt) {

    $images[] = [
        'src' => $imageFolder . $filename,
        'alt' => $alt
    ];

}

// ==========================================
// PENGATURAN HALAMAN
// ==========================================

$pageTitle = $data['title'] . ' - ApartRent';

$loadUnitCss = true;

$backUrl = $isTenantView
    ? BASE_URL . '/penyewa/unit'
    : BASE_URL . '/apartemen';

// PENTING: URL SEWA BERDASARKAN JENIS AKSES
$rentUrl = $isTenantView
    ? BASE_URL . '/penyewa/penyewaan'
    : BASE_URL . '/penyewaan';

// ==========================================
// KONTEN
// ==========================================

ob_start();

?>

<section class="unit-detail-section">

    <!-- BREADCRUMB -->
    <div class="unit-breadcrumb">

        <a href="<?= htmlspecialchars(
            $isTenantView ? $backUrl : BASE_URL . '/',
            ENT_QUOTES,
            'UTF-8'
        ) ?>">
            <?= $isTenantView ? 'Jelajahi Unit' : 'Beranda' ?>
        </a>

        <span>/</span>

        <?php if (!$isTenantView): ?>
            <a href="<?= BASE_URL ?>/apartemen">Apartemen</a>
            <span>/</span>
        <?php endif; ?>

        <span aria-current="page">
            <?= htmlspecialchars($data['category'], ENT_QUOTES, 'UTF-8') ?>
        </span>

    </div>

    <div class="unit-detail-container">

        <!-- GALERI FOTO -->
        <div class="unit-gallery">

            <div class="unit-main-image">

                <img
                    id="unit-main-photo"
                    src="<?= htmlspecialchars($images[0]['src'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($images[0]['alt'], ENT_QUOTES, 'UTF-8') ?>"
                >

                <button
                    type="button"
                    class="unit-zoom-trigger"
                    id="unit-zoom-trigger"
                    aria-label="Perbesar foto: <?= htmlspecialchars($images[0]['alt'], ENT_QUOTES, 'UTF-8') ?>"
                >
                    <span aria-hidden="true">⌕</span>
                    <span>Perbesar</span>
                </button>

                <button
                    type="button"
                    class="unit-gallery-btn unit-gallery-prev"
                    id="unit-gallery-prev"
                    aria-label="Foto sebelumnya"
                >
                    &#8249;
                </button>

                <button
                    type="button"
                    class="unit-gallery-btn unit-gallery-next"
                    id="unit-gallery-next"
                    aria-label="Foto berikutnya"
                >
                    &#8250;
                </button>

            </div>

            <div class="unit-thumbnail">

                <?php foreach ($images as $index => $image): ?>

                    <button
                        type="button"
                        class="unit-thumbnail-item <?= $index === 0 ? 'active' : '' ?>"
                        data-image="<?= htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8') ?>"
                        data-alt="<?= htmlspecialchars($image['alt'], ENT_QUOTES, 'UTF-8') ?>"
                        aria-label="Lihat <?= htmlspecialchars($image['alt'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                        <img
                            src="<?= htmlspecialchars($image['src'], ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($image['alt'], ENT_QUOTES, 'UTF-8') ?>"
                            loading="lazy"
                            decoding="async"
                        >

                    </button>

                <?php endforeach; ?>

            </div>

        </div>

        <dialog class="unit-lightbox" id="unit-lightbox" aria-label="Foto unit dalam ukuran besar">
            <div class="unit-lightbox-content">
                <button
                    type="button"
                    class="unit-lightbox-close"
                    id="unit-lightbox-close"
                    aria-label="Tutup foto"
                >
                    &times;
                </button>

                <button
                    type="button"
                    class="unit-lightbox-nav unit-lightbox-prev"
                    id="unit-lightbox-prev"
                    aria-label="Foto sebelumnya"
                >
                    &#8249;
                </button>

                <img id="unit-lightbox-photo" src="" alt="">

                <button
                    type="button"
                    class="unit-lightbox-nav unit-lightbox-next"
                    id="unit-lightbox-next"
                    aria-label="Foto berikutnya"
                >
                    &#8250;
                </button>

                <p class="unit-lightbox-caption" id="unit-lightbox-caption"></p>
            </div>
        </dialog>

        <!-- INFORMASI KAMAR -->
        <div class="unit-information">

            <span class="unit-category">
                <?= htmlspecialchars($data['category'], ENT_QUOTES, 'UTF-8') ?>
            </span>

            <h1>
                <?= htmlspecialchars($data['title'], ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <p class="unit-description">
                <?= htmlspecialchars($data['description'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div class="unit-divider"></div>

            <h3>Informasi Kamar</h3>

            <div class="unit-info-list">

                <div class="unit-info-item">
                    <span>Tipe Kamar</span>
                    <strong><?= ucfirst($unitType) ?></strong>
                </div>

                <div class="unit-info-item">
                    <span>Status</span>
                    <strong>
                        <?php if ($semuaPenuh): ?>
                            Penuh
                        <?php elseif ($unitTersedia > 0): ?>
                            Tersedia (<?= $unitTersedia ?> unit)
                        <?php else: ?>
                            Tidak tersedia
                        <?php endif; ?>
                    </strong>
                </div>

                <div class="unit-info-item">
                    <span>Durasi Sewa</span>
                    <strong>Bulanan</strong>
                </div>

            </div>

            <div class="unit-divider"></div>

            <h3>Fasilitas Kamar</h3>

            <div class="unit-facilities">

                <?php foreach ($data['facilities'] as $facility): ?>

                    <span>
                        <?= htmlspecialchars($facility, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                <?php endforeach; ?>

            </div>

            <!-- NOTIFIKASI UNIT PENUH -->
            <?php if ($semuaPenuh): ?>

                <div class="unit-notif unit-notif-penuh" role="alert">
                    <strong>Unit penuh.</strong>
                    Seluruh kamar <?= htmlspecialchars(ucfirst($unitType), ENT_QUOTES, 'UTF-8') ?>
                    sedang terisi. Silakan pilih tipe kamar lain atau cek kembali nanti.
                </div>

            <?php endif; ?>

            <!-- HARGA SEWA -->
            <div class="unit-price-box">

                <div>

                    <span>Harga Sewa</span>

                    <h2>
                        <?= htmlspecialchars($data['price'], ENT_QUOTES, 'UTF-8') ?> / bulan
                    </h2>

                </div>

                <?php if ($semuaPenuh): ?>

                    <button type="button" class="btn-rent" disabled>
                        Unit Penuh
                    </button>

                <?php else: ?>

                    <a
                        href="<?= htmlspecialchars($rentUrl, ENT_QUOTES, 'UTF-8') ?>"
                        class="btn-rent"
                    >
                        Sewa Sekarang
                    </a>

                <?php endif; ?>

            </div>

        </div>

    </div>

</section>

<!-- JAVASCRIPT GALERI -->
<script>

document.addEventListener('DOMContentLoaded', function () {

    const mainPhoto = document.getElementById('unit-main-photo');
    const prevButton = document.getElementById('unit-gallery-prev');
    const nextButton = document.getElementById('unit-gallery-next');

    const thumbnails = document.querySelectorAll(
        '.unit-thumbnail-item'
    );

    if (!mainPhoto || thumbnails.length === 0) {
        return;
    }

    let currentIndex = 0;

    function showPhoto(index) {
        currentIndex = (index + thumbnails.length) % thumbnails.length;

        const thumbnail = thumbnails[currentIndex];

        mainPhoto.classList.add('is-fading');

        setTimeout(function () {
            mainPhoto.src = thumbnail.dataset.image;
            mainPhoto.alt = thumbnail.dataset.alt;
            mainPhoto.classList.remove('is-fading');
        }, 150);

        thumbnails.forEach(function (item) {
            item.classList.remove('active');
        });

        thumbnail.classList.add('active');
    }

    thumbnails.forEach(function (thumbnail, index) {

        thumbnail.addEventListener('click', function () {
            showPhoto(index);
        });

    });

    if (prevButton) {
        prevButton.addEventListener('click', function () {
            showPhoto(currentIndex - 1);
        });
    }

    if (nextButton) {
        nextButton.addEventListener('click', function () {
            showPhoto(currentIndex + 1);
        });
    }

});

</script>

<?php

$content = ob_get_clean();

// ==========================================
// MEMILIH LAYOUT
// ==========================================

if ($isTenantView) {

    require BASE_PATH . '/app/views/layouts/dashboard.php';

} else {

    require BASE_PATH . '/app/views/layouts/main.php';

}

?>
