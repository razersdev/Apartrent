<?php

$pageTitle = 'Invoice Tagihan';
$invoice = $invoice ?? [];
$e = static fn($value): string => htmlspecialchars(
    (string) $value,
    ENT_QUOTES,
    'UTF-8'
);

$tanggal = static function ($value) use ($e): string {
    if (!$value) {
        return '-';
    }

    $timestamp = strtotime((string) $value);
    return $timestamp === false ? '-' : date('d/m/Y', $timestamp);
};

$nomorInvoice = 'INV-' . date('Y', strtotime($invoice['periode'])) . '-'
    . str_pad((string) $invoice['id_tagihan'], 5, '0', STR_PAD_LEFT);

ob_start();
?>

<section class="tenant-invoice-page">
    <div class="tenant-invoice-toolbar">
        <a href="<?= BASE_URL ?>/tagihan-saya" class="tenant-invoice-back">← Kembali ke Tagihan</a>
        <button type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <article class="tenant-invoice">
        <header class="tenant-invoice-header">
            <div>
                <span class="tenant-invoice-eyebrow">APARTRENT</span>
                <h2>Invoice Tagihan</h2>
                <p><?= $e($invoice['nama_apartemen'] ?? 'ApartRent') ?></p>
            </div>
            <div class="tenant-invoice-number">
                <span>Nomor Invoice</span>
                <strong><?= $e($nomorInvoice) ?></strong>
                <span class="tenant-invoice-status <?= ($invoice['status'] ?? '') === 'Lunas' ? 'is-paid' : 'is-unpaid' ?>">
                    <?= $e($invoice['status'] ?? 'Belum Dibayar') ?>
                </span>
            </div>
        </header>

        <div class="tenant-invoice-address">
            <div>
                <span>Alamat Apartemen</span>
                <p><?= nl2br($e($invoice['alamat_apartemen'] ?? '-')) ?></p>
            </div>
            <div>
                <span>Alamat Penyewa</span>
                <p><?= nl2br($e($invoice['alamat_penyewa'] ?? '-')) ?></p>
            </div>
        </div>

        <section class="tenant-invoice-parties">
            <div>
                <span>Ditagihkan kepada</span>
                <strong><?= $e($invoice['nama_penyewa'] ?? '-') ?></strong>
                <span><?= $e($invoice['email_penyewa'] ?? '-') ?></span>
                <span>Unit <?= $e($invoice['no_unit'] ?? '-') ?> · <?= $e($invoice['tipe_unit'] ?? '-') ?></span>
            </div>
            <div>
                <span>Detail tagihan</span>
                <strong>Kontrak <?= $e($invoice['no_kontrak'] ?? '-') ?></strong>
                <span>Periode: <?= $e(date('m/Y', strtotime($invoice['periode']))) ?></span>
                <span>Jatuh tempo: <?= $e($tanggal($invoice['jatuh_tempo'] ?? null)) ?></span>
            </div>
        </section>

        <table class="tenant-invoice-table">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Periode</th>
                    <th class="is-amount">Jumlah</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Sewa unit <?= $e($invoice['no_unit'] ?? '-') ?> (<?= $e($invoice['tipe_unit'] ?? '-') ?>)</td>
                    <td><?= $e(date('m/Y', strtotime($invoice['periode']))) ?></td>
                    <td class="is-amount">Rp <?= number_format((float) ($invoice['jumlah'] ?? 0), 0, ',', '.') ?></td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2">Total Tagihan</th>
                    <th class="is-amount">Rp <?= number_format((float) ($invoice['jumlah'] ?? 0), 0, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>

        <?php if (($invoice['status'] ?? '') === 'Lunas'): ?>
            <section class="tenant-invoice-payment">
                <h3>Informasi Pembayaran</h3>
                <?php if (!empty($invoice['tgl_bayar'])): ?>
                    <div><span>Tanggal bayar</span><strong><?= $e($tanggal($invoice['tgl_bayar'])) ?></strong></div>
                    <div><span>Metode</span><strong><?= $e($invoice['metode'] ?? '-') ?></strong></div>
                    <div><span>Nomor referensi</span><strong><?= $e($invoice['no_referensi'] ?? '-') ?></strong></div>
                    <div><span>Jumlah dibayar</span><strong>Rp <?= number_format((float) ($invoice['jumlah_bayar'] ?? 0), 0, ',', '.') ?></strong></div>
                <?php else: ?>
                    <p>Tagihan tercatat lunas. Rincian transaksi belum tersedia.</p>
                <?php endif; ?>
            </section>
        <?php else: ?>
            <p class="tenant-invoice-notice">
                Invoice tagihan ini belum lunas dan bukan bukti pembayaran.
            </p>
        <?php endif; ?>

        <footer class="tenant-invoice-footer">
            <span>Invoice diterbitkan pada <?= date('d/m/Y') ?></span>
            <span>Dokumen ini dibuat oleh sistem ApartRent.</span>
        </footer>
    </article>
</section>

<?php
$content = ob_get_clean();
require BASE_PATH . '/app/views/layouts/dashboard.php';
