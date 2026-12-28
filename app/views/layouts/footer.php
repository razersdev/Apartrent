
<footer class="main-footer">

    <div class="footer-container">

        <!-- KOLOM 1: BRAND -->
        <section class="footer-brand">
            <h2>ApartRent</h2>
            <p>
                Solusi praktis untuk menemukan dan mengelola
                hunian apartemen.
            </p>
        </section>

        <!-- KOLOM 2: NAVIGASI -->
        <nav class="footer-links">
            <h3>Navigasi</h3>

            <a href="<?= BASE_URL ?>/">Beranda</a>
            <a href="<?= BASE_URL ?>/apartemen">Apartemen</a>
            <a href="<?= BASE_URL ?>/login">Masuk</a>
            <a href="<?= BASE_URL ?>/register">Daftar</a>
        </nav>

        <!-- KOLOM 3: KONTAK -->
        <section class="footer-contact" id="kontak">
            <h3>Kontak Demo</h3>

            <p class="footer-contact-note">
                Informasi berikut hanya contoh untuk kebutuhan demo.
            </p>

            <div class="footer-contact-item">
                <span class="footer-contact-label">
                    Telepon / WhatsApp
                </span>
                <span class="footer-contact-value">
                    08xx-xxxx-xxxx
                </span>
            </div>

            <div class="footer-contact-item">
                <span class="footer-contact-label">
                    Email
                </span>
                <span class="footer-contact-value">
                    kontak-demo@apartrent.local
                </span>
            </div>

            <div class="footer-contact-item">
                <span class="footer-contact-label">
                    Lokasi
                </span>
                <span class="footer-contact-value">
                    ApartRent Residence (alamat demo)
                </span>
            </div>
        </section>

    </div>

    <!-- COPYRIGHT -->
    <div class="footer-bottom">
        <p>
            &copy; <?= date('Y') ?> ApartRent. All Rights Reserved.
        </p>
    </div>

</footer>
