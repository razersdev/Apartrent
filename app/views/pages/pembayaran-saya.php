
<?php

$pageTitle = 'Pembayaran Tagihan - ApartRent';

$tagihan = $tagihan ?? [];

if (empty($tagihan) || empty($tagihan['id_tagihan'])) {
    http_response_code(404);
    exit('Data tagihan tidak ditemukan.');
}

$periode = !empty($tagihan['periode'])
    ? date('F Y', strtotime($tagihan['periode']))
    : '-';

$namaBulan = [
    'January' => 'Januari',
    'February' => 'Februari',
    'March' => 'Maret',
    'April' => 'April',
    'May' => 'Mei',
    'June' => 'Juni',
    'July' => 'Juli',
    'August' => 'Agustus',
    'September' => 'September',
    'October' => 'Oktober',
    'November' => 'November',
    'December' => 'Desember'
];

$periode = strtr($periode, $namaBulan);

$statusLunas = ($tagihan['status'] ?? '') === 'Lunas';

$environment = $_ENV['MIDTRANS_ENVIRONMENT']
    ?? getenv('MIDTRANS_ENVIRONMENT')
    ?: 'sandbox';

$clientKey = $_ENV['MIDTRANS_CLIENT_KEY']
    ?? getenv('MIDTRANS_CLIENT_KEY')
    ?: '';

$snapScript = strtolower($environment) === 'production'
    ? 'https://app.midtrans.com/snap/snap.js'
    : 'https://app.sandbox.midtrans.com/snap/snap.js';

// ==========================================
// CSRF TOKEN
// ==========================================

$csrfToken = Session::get('csrf_token');

if (!is_string($csrfToken) || $csrfToken === '') {
    $csrfToken = bin2hex(random_bytes(32));
    Session::set('csrf_token', $csrfToken);
}

ob_start();
?>

<section class="my-billing-page">

    <div class="my-billing-heading">
        <h1>Pembayaran Tagihan</h1>
        <p>Periksa detail tagihan sebelum melanjutkan pembayaran.</p>
    </div>

    <div class="my-billing-list">

        <div class="my-billing-list-heading">
            <div>
                <h2>Detail Tagihan</h2>
                <p>Tagihan ini terhubung dengan akun Penyewa yang sedang login.</p>
            </div>
        </div>

        <div class="my-billing-table-wrapper">

            <table class="my-billing-table">
                <tbody>

                    <tr>
                        <th>Nomor Tagihan</th>
                        <td>
                            <?= 'TGH-' .
                                date('Y', strtotime($tagihan['periode'])) .
                                '-' .
                                str_pad(
                                    (string) $tagihan['id_tagihan'],
                                    4,
                                    '0',
                                    STR_PAD_LEFT
                                )
                            ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Unit</th>
                        <td>
                            <?= htmlspecialchars(
                                $tagihan['no_unit'] ?? '-',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Periode</th>
                        <td>
                            <?= htmlspecialchars(
                                $periode,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Jumlah Tagihan</th>
                        <td>
                            <strong>
                                Rp <?= number_format(
                                    (float) $tagihan['jumlah'],
                                    0,
                                    ',',
                                    '.'
                                ) ?>
                            </strong>
                        </td>
                    </tr>

                    <tr>
                        <th>Jatuh Tempo</th>
                        <td>
                            <?= htmlspecialchars(
                                $tagihan['jatuh_tempo'] ?? '-',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>
                    </tr>

                    <tr>
                        <th>Status</th>
                        <td>
                            <?= htmlspecialchars(
                                $tagihan['status'] ?? '-',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>
                        </td>
                    </tr>

                </tbody>
            </table>

        </div>

        <div style="margin-top: 24px;">

            <h2>Pilih Metode Pembayaran</h2>

            <div class="my-billing-summary">

                <!-- PEMBAYARAN TUNAI -->

                <div class="my-billing-card">

                    <h3>Tunai</h3>

                    <p>
                        Pembayaran dilakukan langsung kepada Pengelola
                        ApartRent. Status tagihan akan diperbarui setelah
                        pembayaran diterima dan dicatat oleh Pengelola.
                    </p>

                    <?php if ($statusLunas): ?>

                        <span class="my-billing-status">
                            Tagihan sudah lunas
                        </span>

                    <?php else: ?>

                        <span class="my-billing-status">
                            Pembayaran langsung ke Pengelola
                        </span>

                    <?php endif; ?>

                </div>

                <!-- PEMBAYARAN TRANSFER -->

                <div class="my-billing-card">

                    <h3>Transfer Online</h3>

                    <p>
                        Pembayaran online menggunakan Midtrans Snap.
                        Kamu dapat memilih metode pembayaran yang tersedia
                        pada halaman checkout.
                    </p>

                    <?php if ($statusLunas): ?>

                        <span class="my-billing-status">
                            Tagihan sudah lunas
                        </span>

                    <?php else: ?>

                        <span class="my-billing-status">
                            Midtrans Sandbox
                        </span>

                        <button
                            type="button"
                            id="btnBayarMidtrans"
                            class="button button-primary"
                            style="margin-top: 15px;"
                        >
                            Bayar Sekarang
                        </button>

                        <button
                            type="button"
                            id="btnGantiMetode"
                            class="button"
                            style="margin-top: 10px; display: none;"
                        >
                            Ganti Metode Pembayaran
                        </button>

                        <button
                            type="button"
                            id="btnCekStatusMidtrans"
                            class="button"
                            style="margin-top: 10px;"
                        >
                            Cek Status Pembayaran
                        </button>

                        <p
                            id="paymentMessage"
                            role="status"
                            aria-live="polite"
                            style="margin-top: 12px;"
                        ></p>

                    <?php endif; ?>

                </div>

            </div>

            <p class="my-billing-note">
                Status tagihan hanya berubah menjadi Lunas setelah
                pembayaran diverifikasi oleh server melalui notifikasi
                Midtrans atau pengecekan status transaksi dari server.
            </p>

            <a
                href="<?= BASE_URL ?>/tagihan-saya"
                class="button button-primary"
            >
                Kembali ke Tagihan Saya
            </a>

        </div>

    </div>

</section>

<?php if (!$statusLunas): ?>

    <script
        src="<?= htmlspecialchars($snapScript, ENT_QUOTES, 'UTF-8') ?>"
        data-client-key="<?= htmlspecialchars(
            $clientKey,
            ENT_QUOTES,
            'UTF-8'
        ) ?>"
    ></script>

    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const tombolBayar = document.getElementById('btnBayarMidtrans');
        const tombolGanti = document.getElementById('btnGantiMetode');
        const tombolCekStatus = document.getElementById('btnCekStatusMidtrans');
        const pesan = document.getElementById('paymentMessage');

        if (
            !tombolBayar ||
            !tombolGanti ||
            !tombolCekStatus ||
            !pesan
        ) {
            return;
        }

        const idTagihan = <?= json_encode((int) $tagihan['id_tagihan']) ?>;
        const csrfToken = <?= json_encode($csrfToken) ?>;

        let transaksiDisiapkan = false;
        let sedangMemproses = false;

        // ==========================================
        // FUNGSI REQUEST KE BACKEND
        // ==========================================

        async function kirimRequest(url) {

            const formData = new URLSearchParams();

            formData.append('id_tagihan', idTagihan);
            formData.append('csrf_token', csrfToken);

            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: formData.toString(),
                credentials: 'same-origin'
            });

            let result;

            try {
                result = await response.json();
            } catch (error) {
                throw new Error('Respons server tidak valid.');
            }

            if (!response.ok) {
                throw new Error(
                    result.message ||
                    result.error ||
                    'Permintaan tidak dapat diproses.'
                );
            }

            return result;
        }

        // ==========================================
        // CEK STATUS PEMBAYARAN MIDTRANS
        // ==========================================

        async function cekStatusPembayaran() {

            if (sedangMemproses) {
                return;
            }

            sedangMemproses = true;

            tombolCekStatus.disabled = true;
            tombolCekStatus.textContent = 'Memeriksa status...';

            pesan.textContent = '';

            try {

                const result = await kirimRequest(
                    <?= json_encode(BASE_URL . '/pembayaran/midtrans/check') ?>
                );

                if (result.is_paid === true) {

                    pesan.textContent =
                        'Pembayaran berhasil diverifikasi. Tagihan sudah lunas.';

                    tombolBayar.disabled = true;
                    tombolGanti.style.display = 'none';

                    tombolCekStatus.disabled = true;
                    tombolCekStatus.textContent = 'Pembayaran Lunas';

                    setTimeout(function () {
                        window.location.reload();
                    }, 1500);

                    return;
                }

                pesan.textContent =
                    result.message ||
                    'Pembayaran belum terkonfirmasi. Silakan periksa kembali nanti.';

            } catch (error) {

                pesan.textContent = error.message;

            } finally {

                sedangMemproses = false;

                if (tombolCekStatus.disabled &&
                    tombolCekStatus.textContent === 'Pembayaran Lunas') {
                    return;
                }

                tombolCekStatus.disabled = false;
                tombolCekStatus.textContent = 'Cek Status Pembayaran';
            }
        }

        // ==========================================
        // FUNGSI MENAMPILKAN CHECKOUT MIDTRANS
        // ==========================================

        async function mulaiPembayaran() {

            if (sedangMemproses) {
                return;
            }

            if (typeof window.snap === 'undefined') {
                pesan.textContent =
                    'Midtrans Snap belum berhasil dimuat. Periksa koneksi internet.';
                return;
            }

            sedangMemproses = true;

            tombolBayar.disabled = true;
            tombolBayar.textContent = 'Menyiapkan pembayaran...';
            tombolGanti.style.display = 'none';

            pesan.textContent = '';

            try {

                const result = await kirimRequest(
                    <?= json_encode(BASE_URL . '/pembayaran/midtrans/create') ?>
                );

                const paymentData = result.data || result;

                if (!paymentData.snap_token) {
                    throw new Error(
                        'Snap Token tidak ditemukan dari server.'
                    );
                }

                transaksiDisiapkan = true;

                tombolBayar.textContent = 'Lanjutkan Pembayaran';

                sedangMemproses = false;

                window.snap.pay(
                    paymentData.snap_token,
                    {

                        onSuccess: function () {

                            pesan.textContent =
                                'Pembayaran berhasil diproses. Silakan cek status pembayaran untuk verifikasi server.';

                            tombolBayar.disabled = true;
                            tombolGanti.style.display = 'none';

                        },

                        onPending: function () {

                            pesan.textContent =
                                'Pembayaran masih menunggu penyelesaian.';

                            tombolBayar.disabled = false;
                            tombolBayar.textContent = 'Lanjutkan Pembayaran';

                            tombolGanti.style.display = 'inline-block';

                        },

                        onError: function () {

                            pesan.textContent =
                                'Pembayaran gagal. Periksa status transaksi sebelum mencoba kembali.';

                            tombolBayar.disabled = false;
                            tombolBayar.textContent = 'Lanjutkan Pembayaran';

                            tombolGanti.style.display = 'inline-block';

                        },

                        onClose: function () {

                            pesan.textContent =
                                'Checkout ditutup. Transaksi mungkin masih aktif.';

                            tombolBayar.disabled = false;
                            tombolBayar.textContent = 'Lanjutkan Pembayaran';

                            if (transaksiDisiapkan) {
                                tombolGanti.style.display = 'inline-block';
                            }

                        }

                    }
                );

            } catch (error) {

                pesan.textContent = error.message;

                tombolBayar.disabled = false;
                tombolBayar.textContent = 'Coba Lagi';

                sedangMemproses = false;

            }
        }

        // ==========================================
        // TOMBOL BAYAR SEKARANG
        // ==========================================

        tombolBayar.addEventListener('click', function () {
            mulaiPembayaran();
        });

        // ==========================================
        // TOMBOL CEK STATUS PEMBAYARAN
        // ==========================================

        tombolCekStatus.addEventListener('click', function () {
            cekStatusPembayaran();
        });

        // ==========================================
        // TOMBOL GANTI METODE PEMBAYARAN
        // ==========================================

        tombolGanti.addEventListener('click', async function () {

            if (sedangMemproses) {
                return;
            }

            const konfirmasi = confirm(
                'Transaksi Midtrans yang sedang aktif akan diminta pembatalan. ' +
                'Kamu hanya bisa memilih metode baru setelah Midtrans mengonfirmasi pembatalan. Lanjutkan?'
            );

            if (!konfirmasi) {
                return;
            }

            sedangMemproses = true;

            tombolGanti.disabled = true;
            tombolGanti.textContent = 'Memproses pembatalan...';

            tombolBayar.disabled = true;

            pesan.textContent = '';

            try {

                const result = await kirimRequest(
                    <?= json_encode(BASE_URL . '/pembayaran/midtrans/cancel') ?>
                );

                const cancelData = result.data || result;

                // ==========================================
                // VALIDASI STATUS PEMBATALAN MIDTRANS
                // HANYA STATUS CANCEL YANG DITERIMA
                // ==========================================

                if (
                    String(cancelData.transaction_status || '').toLowerCase() !== 'cancel'
                ) {
                    throw new Error(
                        'Transaksi belum dikonfirmasi batal oleh Midtrans.'
                    );
                }

                transaksiDisiapkan = false;

                tombolGanti.style.display = 'none';

                tombolBayar.disabled = false;
                tombolBayar.textContent = 'Bayar Sekarang';

                pesan.textContent =
                    result.message ||
                    'Transaksi lama berhasil dibatalkan. Silakan pilih metode pembayaran baru.';

            } catch (error) {

                pesan.textContent = error.message;

                tombolBayar.disabled = false;
                tombolBayar.textContent = 'Periksa / Lanjutkan Pembayaran';

            } finally {

                sedangMemproses = false;

                tombolGanti.disabled = false;
                tombolGanti.textContent = 'Ganti Metode Pembayaran';

            }

        });

    });
    </script>

<?php endif; ?>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/main.php';
