<?php

$pageTitle = 'Tentang Kami - ApartRent';

ob_start();

?>

<section class="about-section">
    <div class="about-container">
        <span class="section-subtitle">TENTANG APARTRENT</span>
        <h1>Pengelolaan Sewa Apartemen dalam Satu Sistem</h1>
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
                <h2>Data Terpusat</h2>
                <p>Informasi unit, penyewa, kontrak, dan tagihan tersusun dalam satu sistem.</p>
            </article>
            <article class="about-point">
                <h2>Informasi Transparan</h2>
                <p>Penyewa dapat memantau kontrak, tagihan, dan status pembayaran.</p>
            </article>
            <article class="about-point">
                <h2>Layanan Praktis</h2>
                <p>Permintaan perawatan dapat diajukan dan dipantau melalui aplikasi.</p>
            </article>
        </div>
    </div>
</section>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/main.php';

?>
