
<?php

// ==========================================
// MENENTUKAN JENIS AKSES
// ==========================================

// Halaman khusus Penyewa
$isTenantView = ($requestUri === '/penyewa/pengajuan-berhasil');

// Hak akses rute diperiksa oleh PageAccessController.

// ==========================================
// PENGATURAN HALAMAN
// ==========================================

$pageTitle = 'Pengajuan Berhasil - ApartRent';

// ==========================================
// MENGAMBIL DATA PENGAJUAN DARI SESSION
// ==========================================

$pengajuan = $_SESSION['pengajuan_sementara'] ?? null;

// ==========================================
// URL BERDASARKAN JENIS AKSES
// ==========================================

$homeUrl = $isTenantView
    ? BASE_URL . '/dashboard/penyewa'
    : BASE_URL . '/';

$rentalUrl = $isTenantView
    ? BASE_URL . '/penyewa/penyewaan'
    : BASE_URL . '/penyewaan';

$billingUrl = $isTenantView
    ? BASE_URL . '/tagihan-saya'
    : BASE_URL . '/';

// ==========================================
// FUNGSI MENGAMANKAN OUTPUT
// ==========================================

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// ==========================================
// KONTEN HALAMAN
// ==========================================

ob_start();

?>

<section class="submission-page">

    <div class="submission-container">

        <?php if ($pengajuan !== null): ?>

            <!-- ICON SUKSES -->
            <div class="submission-success-icon">
                <span>✓</span>
            </div>


            <!-- HEADER -->
            <div class="submission-heading">

                <h1>Pengajuan Berhasil Dikirim!</h1>

                <p>
                    Terima kasih telah memilih ApartRent.
                    Pengajuan penyewaan kamu berhasil dikirim
                    dan sedang menunggu pemeriksaan Pengelola.
                </p>

                <span class="submission-status">
                    <?= e($pengajuan['status'] ?? 'Menunggu Persetujuan') ?>
                </span>

            </div>


            <!-- RINGKASAN PENGAJUAN -->
            <div class="submission-details">

                <h2>Ringkasan Pengajuan</h2>

                <p>
                    <span>Nomor Pengajuan</span>
                    <strong>
                        <?= e($pengajuan['nomor'] ?? '-') ?>
                    </strong>
                </p>

                <p>
                    <span>Nama Penyewa</span>
                    <strong>
                        <?= e($pengajuan['nama'] ?? '-') ?>
                    </strong>
                </p>

                <p>
                    <span>Unit Apartemen</span>
                    <strong>
                        <?= e($pengajuan['unit'] ?? '-') ?>
                    </strong>
                </p>

                <p>
                    <span>Tipe Kamar</span>
                    <strong>
                        <?= e($pengajuan['tipe'] ?? '-') ?>
                    </strong>
                </p>

                <p>
                    <span>Tanggal Pengajuan</span>
                    <strong>
                        <?= e($pengajuan['tanggal_pengajuan'] ?? '-') ?>
                    </strong>
                </p>

            </div>


            <!-- INFORMASI SELANJUTNYA -->
            <div class="submission-information">

                <div class="submission-information-icon">
                    ℹ
                </div>

                <div>

                    <h3>Apa Selanjutnya?</h3>

                    <p>
                        Pengelola akan memeriksa pengajuan kamu.
                        Jika disetujui, kontrak akan diaktifkan
                        dan invoice pertama akan tersedia
                        di menu Tagihan Saya.
                    </p>

                </div>

            </div>


            <!-- TOMBOL AKSI -->
            <div class="submission-actions">

                <a
                    href="<?= e($homeUrl) ?>"
                    class="submission-home-button"
                >
                    <?= $isTenantView
                        ? 'Kembali ke Dashboard'
                        : 'Kembali ke Beranda' ?>
                </a>

                <?php if ($isTenantView): ?>

                    <a
                        href="<?= e($billingUrl) ?>"
                        class="submission-billing-button"
                    >
                        Lihat Tagihan Saya
                    </a>

                <?php else: ?>

                    <a
                        href="<?= e($rentalUrl) ?>"
                        class="submission-billing-button"
                    >
                        Kembali ke Apartemen
                    </a>

                <?php endif; ?>

            </div>


            <!-- CATATAN -->
            <p class="submission-note">
                Pembayaran belum tersedia sebelum kontrak
                diaktifkan dan invoice diterbitkan.
            </p>


        <?php else: ?>

            <!-- JIKA DATA PENGAJUAN TIDAK DITEMUKAN -->
            <div class="submission-heading">

                <h1>Data Pengajuan Tidak Ditemukan</h1>

                <p>
                    Silakan isi formulir penyewaan terlebih dahulu
                    untuk mengirim pengajuan.
                </p>

                <div class="submission-actions">

                    <a
                        href="<?= e($rentalUrl) ?>"
                        class="submission-billing-button"
                    >
                        Kembali ke Form Penyewaan
                    </a>

                </div>

            </div>

        <?php endif; ?>

    </div>

</section>


<?php

// ==========================================
// MENYIAPKAN KONTEN
// ==========================================

$content = ob_get_clean();


// ==========================================
// MEMILIH LAYOUT BERDASARKAN AKSES
// ==========================================

if ($isTenantView) {

    // CSS khusus card di dashboard
    $loadSubmissionCss = true;

    // Layout Dashboard Penyewa
    require BASE_PATH . '/app/views/layouts/dashboard.php';

} else {

    // Layout publik untuk pengunjung
    require BASE_PATH . '/app/views/layouts/main.php';

}

?>
