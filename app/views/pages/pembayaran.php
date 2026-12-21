
<?php

$pageTitle = 'Catat Pembayaran - ApartRent';

// Pastikan data tagihan tersedia
$dataTagihan = $dataTagihan ?? [];

if (empty($dataTagihan) || !is_array($dataTagihan) || empty($dataTagihan['id_tagihan'])) {
    http_response_code(404);
    exit('Data tagihan tidak ditemukan. Silakan kembali ke halaman manajemen tagihan.');
}

// Data tagihan
$jumlahTagihan = (float) ($dataTagihan['jumlah'] ?? 0);

$periode = !empty($dataTagihan['periode'])
    ? date('m/Y', strtotime($dataTagihan['periode']))
    : '-';

$jatuhTempo = !empty($dataTagihan['jatuh_tempo'])
    ? date('d/m/Y', strtotime($dataTagihan['jatuh_tempo']))
    : '-';

ob_start();
?>

<section class="billing-page">

    <div class="billing-heading">
        <div>
            <h1>Catat Pembayaran</h1>
            <p>Masukkan informasi pembayaran tagihan penyewa.</p>
        </div>
    </div>

    <div class="billing-table-section">

        <h2>Informasi Tagihan</h2>

        <div class="billing-summary">

            <div class="billing-card">
                <span>ID Tagihan</span>
                <h2><?= (int) $dataTagihan['id_tagihan'] ?></h2>
            </div>

            <div class="billing-card">
                <span>Periode</span>
                <h2><?= htmlspecialchars($periode) ?></h2>
            </div>

            <div class="billing-card">
                <span>Jatuh Tempo</span>
                <h2><?= htmlspecialchars($jatuhTempo) ?></h2>
            </div>

            <div class="billing-card">
                <span>Total Tagihan</span>
                <h2>Rp <?= number_format($jumlahTagihan, 0, ',', '.') ?></h2>
            </div>

        </div>

        <h2>Form Pembayaran</h2>

        <form method="POST" action="<?= BASE_URL ?>/pengelola/tagihan/bayar">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    Session::get('csrf_token') ?? '',
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <input
                type="hidden"
                name="id_tagihan"
                value="<?= (int) $dataTagihan['id_tagihan'] ?>"
            >

            <div class="form-group">

                <label for="tgl_bayar">Tanggal Pembayaran</label>

                <input
                    type="date"
                    id="tgl_bayar"
                    name="tgl_bayar"
                    value="<?= date('Y-m-d') ?>"
                    required
                >

            </div>

            <div class="form-group">

                <label for="jumlah_bayar">Jumlah Pembayaran</label>

                <input
                    type="number"
                    id="jumlah_bayar"
                    name="jumlah_bayar"
                    min="0.01"
                    step="0.01"
                    value="<?= htmlspecialchars(
                        number_format($jumlahTagihan, 2, '.', '')
                    ) ?>"
                    required
                >

                <small>Pembayaran harus sesuai dengan total tagihan.</small>

            </div>

            <div class="form-group">

                <label for="metode">Metode Pembayaran</label>

                <select id="metode" name="metode" required>

                    <option value="">Pilih Metode</option>
                    <option value="Tunai">Tunai</option>
                    <option value="Transfer">Transfer</option>

                </select>

            </div>

            <div class="form-group" id="referensiGroup">

                <label for="no_referensi">Nomor Referensi Transfer</label>

                <input
                    type="text"
                    id="no_referensi"
                    name="no_referensi"
                    maxlength="100"
                    placeholder="Masukkan nomor referensi transfer"
                >

            </div>

            <div class="form-actions">

                <a
                    href="<?= BASE_URL ?>/pengelola/tagihan"
                    class="billing-back"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="billing-submit"
                >
                    Simpan Pembayaran
                </button>

            </div>

        </form>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const metode = document.getElementById('metode');
    const referensiGroup = document.getElementById('referensiGroup');
    const referensi = document.getElementById('no_referensi');

    function aturReferensi() {

        const transfer = metode.value === 'Transfer';

        referensiGroup.style.display = transfer ? 'block' : 'none';

        referensi.required = transfer;

        if (!transfer) {
            referensi.value = '';
        }

    }

    metode.addEventListener('change', aturReferensi);

    aturReferensi();

});
</script>

<?php

$content = ob_get_clean();

require BASE_PATH . '/app/views/layouts/main.php';
