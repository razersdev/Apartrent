
<?php

require_once BASE_PATH . '/app/views/partials/app-icon.php';

$pageTitle = 'ApartRent - Apartemen Modern untuk Hidup Lebih Baik';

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

$hargaReguler = $unitRepository->getMinPriceByType('reguler') ?? 3000000;
$hargaVip = $unitRepository->getMinPriceByType('vip') ?? 5000000;

ob_start();

?>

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

            <a href="#tipe-kamar" class="btn-hero">
                Lihat Pilihan Kamar
                <span>&rarr;</span>
            </a>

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
                        <strong>Rp<?= number_format($hargaReguler, 0, ',', '.') ?> / bulan</strong>
                    </div>

                    <a href="<?= BASE_URL ?>/unit/reguler" class="btn-detail">
                        Lihat Detail &rarr;
                    </a>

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
                        <strong>Rp<?= number_format($hargaVip, 0, ',', '.') ?> / bulan</strong>
                    </div>

                    <a href="<?= BASE_URL ?>/unit/vip" class="btn-detail">
                        Lihat Detail &rarr;
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- WHY SECTION -->
<section class="why-section">
    <div class="why-container">

        <div class="why-image">
            <img
                src="<?= BASE_URL ?>/images/landing.jpeg"
                alt="Suasana ApartRent Residence"
                loading="lazy"
                decoding="async"
            >
        </div>

        <div class="why-content">
            <span class="section-subtitle">KENAPA APARTRENT</span>
            <h2>Hunian Praktis, Tinggal dengan Tenang</h2>
            <p class="why-lead">
                ApartRent dirancang agar proses mencari dan menyewa kamar
                terasa sederhana — dari melihat unit sampai pembayaran.
            </p>

            <ul class="why-list">
                <li>
                    <span class="why-icon"><?= appIcon('pin') ?></span>
                    <div>
                        <strong>Lokasi Strategis</strong>
                        <p>Akses mudah ke aktivitas harian dengan lingkungan residensial yang nyaman.</p>
                    </div>
                </li>
                <li>
                    <span class="why-icon"><?= appIcon('shield') ?></span>
                    <div>
                        <strong>Keamanan 24 Jam</strong>
                        <p>Lingkungan hunian yang terjaga sehingga penghuni dapat beristirahat dengan tenang.</p>
                    </div>
                </li>
                <li>
                    <span class="why-icon"><?= appIcon('wifi') ?></span>
                    <div>
                        <strong>Wi-Fi Cepat</strong>
                        <p>Koneksi internet yang mendukung belajar, bekerja, dan hiburan setiap hari.</p>
                    </div>
                </li>
                <li>
                    <span class="why-icon"><?= appIcon('headphones') ?></span>
                    <div>
                        <strong>Layanan Profesional</strong>
                        <p>Pengajuan, kontrak, dan tagihan dikelola rapi melalui satu sistem ApartRent.</p>
                    </div>
                </li>
            </ul>
        </div>

    </div>
</section>


<!-- STEPS SECTION -->
<section class="steps-section">
    <div class="section-heading">
        <span class="section-subtitle">CARA MENYEWA</span>
        <h2>Tiga Langkah Mudah</h2>
        <p>
            Dari memilih kamar sampai kontrak aktif, alurnya jelas dan terpantau.
        </p>
    </div>

    <ol class="steps-grid">
        <li class="step-card">
            <span class="step-number">01</span>
            <h3>Pilih Kamar</h3>
            <p>
                Jelajahi kamar Reguler dan VIP, lalu lihat detail,
                fasilitas, harga, dan ketersediaan unitnya.
            </p>
        </li>
        <li class="step-card">
            <span class="step-number">02</span>
            <h3>Ajukan Penyewaan</h3>
            <p>
                Masuk sebagai penyewa, lengkapi profil, lalu isi form
                penyewaan dengan unit dan periode yang dipilih.
            </p>
        </li>
        <li class="step-card">
            <span class="step-number">03</span>
            <h3>Kontrak Diaktifkan</h3>
            <p>
                Pengelola meninjau pengajuan. Setelah disetujui, kontrak
                menjadi aktif dan tagihan pertama dibuat.
            </p>
        </li>
    </ol>
</section>

<!-- ABOUT SECTION -->
<section class="about-section" id="tentang">
    <div class="about-container">
        <span class="section-subtitle">TENTANG APARTRENT</span>
        <h2>Pengelolaan Sewa Apartemen dalam Satu Sistem</h2>
        <p class="about-lead">
            ApartRent adalah aplikasi berbasis web untuk membantu proses
            pengelolaan sewa apartemen agar lebih teratur dan mudah dipantau.
            Pengelola dapat mengelola unit, penyewa, kontrak, tagihan,
            pembayaran, dan permintaan perawatan. Penyewa dapat melihat
            informasi kontrak, tagihan, serta status pembayarannya melalui
            akun masing-masing.
        </p>

        <div class="about-points">
            <article class="about-point">
                <h3>Data Terpusat</h3>
                <p>Informasi unit, penyewa, kontrak, dan tagihan tersusun dalam satu sistem.</p>
            </article>
            <article class="about-point">
                <h3>Informasi Transparan</h3>
                <p>Penyewa dapat memantau kontrak, tagihan, dan status pembayaran.</p>
            </article>
            <article class="about-point">
                <h3>Layanan Praktis</h3>
                <p>Permintaan perawatan dapat diajukan dan dipantau melalui aplikasi.</p>
            </article>
        </div>
    </div>
</section>


<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/main.php';

?>
