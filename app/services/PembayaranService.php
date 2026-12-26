

<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../repositories/PembayaranRepository.php';

class PembayaranService extends BaseService
{
    private PembayaranRepository $pembayaranRepository;

    public function __construct(PembayaranRepository $pembayaranRepository)
    {
        $this->pembayaranRepository = $pembayaranRepository;
    }

    // ==========================================
    // KONFIGURASI MIDTRANS
    // ==========================================

    private function configureMidtrans(): void
    {
        if (!class_exists(\Midtrans\Config::class)) {
            throw new RuntimeException(
                'Midtrans SDK belum tersedia.'
            );
        }

        $serverKey = $_ENV['MIDTRANS_SERVER_KEY']
            ?? getenv('MIDTRANS_SERVER_KEY');

        $environment = $_ENV['MIDTRANS_ENVIRONMENT']
            ?? getenv('MIDTRANS_ENVIRONMENT')
            ?: 'sandbox';

        if (!$serverKey) {
            throw new RuntimeException(
                'MIDTRANS_SERVER_KEY belum dikonfigurasi.'
            );
        }

        \Midtrans\Config::$serverKey = $serverKey;

        \Midtrans\Config::$isProduction =
            strtolower($environment) === 'production';

        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }

    // ==========================================
    // KONVERSI NOMINAL KE SATUAN SEN
    // ==========================================

    private function toCents(string|int|float $amount): int
    {
        $amount = trim((string) $amount);

        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount)) {
            throw new InvalidArgumentException(
                'Nominal pembayaran tidak valid.'
            );
        }

        [$whole, $decimal] = array_pad(
            explode('.', $amount, 2),
            2,
            '0'
        );

        $decimal = str_pad($decimal, 2, '0');

        return ((int) $whole * 100) + (int) $decimal;
    }

    // ==========================================
    // MENGAMBIL SELURUH PEMBAYARAN
    // ==========================================

    public function getAllPayments(): array
    {
        return $this->pembayaranRepository->findAll();
    }

    // ==========================================
    // MENGAMBIL PEMBAYARAN BESERTA DETAIL
    // ==========================================

    public function getAllPaymentsWithDetails(): array
    {
        return $this->pembayaranRepository->findAllWithDetails();
    }

    // ==========================================
    // MENGAMBIL PEMBAYARAN BERDASARKAN ID
    // ==========================================

    public function getPaymentById(int $id): array|false
    {
        return $this->pembayaranRepository->findById($id);
    }

    // ==========================================
    // MENGAMBIL PEMBAYARAN BERDASARKAN ID TAGIHAN
    // ==========================================

    public function getPaymentsByBillId(int $idTagihan): array
    {
        return $this->pembayaranRepository->findByBillId($idTagihan);
    }

    // ==========================================
    // MENCATAT PEMBAYARAN MANUAL
    // TUNAI / TRANSFER OLEH PENGELOLA
    // ==========================================

    public function recordFullPayment(array $data): int
    {
        $requiredFields = [
            'id_tagihan',
            'id_pengguna',
            'tgl_bayar',
            'jumlah_bayar',
            'metode'
        ];

        foreach ($requiredFields as $field) {
            if (
                !isset($data[$field]) ||
                trim((string) $data[$field]) === ''
            ) {
                throw new InvalidArgumentException(
                    "Field {$field} wajib diisi."
                );
            }
        }

        if (
            filter_var($data['id_tagihan'], FILTER_VALIDATE_INT) === false ||
            (int) $data['id_tagihan'] <= 0
        ) {
            throw new InvalidArgumentException(
                'ID tagihan tidak valid.'
            );
        }

        if (
            filter_var($data['id_pengguna'], FILTER_VALIDATE_INT) === false ||
            (int) $data['id_pengguna'] <= 0
        ) {
            throw new InvalidArgumentException(
                'ID pengelola tidak valid.'
            );
        }

        $jumlahBayar = trim((string) $data['jumlah_bayar']);

        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $jumlahBayar)) {
            throw new InvalidArgumentException(
                'Nominal pembayaran tidak valid.'
            );
        }

        if ((float) $jumlahBayar <= 0) {
            throw new InvalidArgumentException(
                'Nominal pembayaran harus lebih dari nol.'
            );
        }

        $tanggal = DateTime::createFromFormat(
            '!Y-m-d',
            $data['tgl_bayar']
        );

        if (
            !$tanggal ||
            $tanggal->format('Y-m-d') !== $data['tgl_bayar']
        ) {
            throw new InvalidArgumentException(
                'Tanggal pembayaran tidak valid.'
            );
        }

        $metodeDiizinkan = ['Tunai', 'Transfer'];

        if (!in_array($data['metode'], $metodeDiizinkan, true)) {
            throw new InvalidArgumentException(
                'Metode pembayaran tidak valid.'
            );
        }

        $noReferensi = trim($data['no_referensi'] ?? '');

        if (
            $data['metode'] === 'Transfer' &&
            $noReferensi === ''
        ) {
            throw new InvalidArgumentException(
                'Nomor referensi transfer wajib diisi.'
            );
        }

        $data['no_referensi'] = $data['metode'] === 'Tunai'
            ? '-'
            : $noReferensi;

        return $this->pembayaranRepository->createFullPayment($data);
    }

    // ==========================================
    // MEMBUAT / MENGGUNAKAN KEMBALI TRANSAKSI SNAP
    // ==========================================

    public function createSnapPayment(
        array $tagihan,
        array $user
    ): array {
        $this->configureMidtrans();

        // Validasi data tagihan
        if (
            empty($tagihan['id_tagihan']) ||
            !isset($tagihan['jumlah']) ||
            !isset($tagihan['status'])
        ) {
            throw new InvalidArgumentException(
                'Data tagihan tidak lengkap.'
            );
        }

        if ($tagihan['status'] === 'Lunas') {
            throw new RuntimeException(
                'Tagihan sudah lunas.'
            );
        }

        // Validasi identitas pengguna
        if (
            empty($user['id_pengguna']) ||
            empty($user['email']) ||
            empty($user['nama'])
        ) {
            throw new RuntimeException(
                'Data pengguna tidak lengkap.'
            );
        }

        // Nominal dari database
        $jumlahCents = $this->toCents($tagihan['jumlah']);

        if ($jumlahCents <= 0 || $jumlahCents % 100 !== 0) {
            throw new RuntimeException(
                'Nominal tagihan tidak valid untuk pembayaran IDR.'
            );
        }

        $grossAmount = intdiv($jumlahCents, 100);

        // ==========================================
        // CEK TRANSAKSI PENDING AKTIF
        // ==========================================

        $transaksiAktif =
            $this->pembayaranRepository->findActivePendingByBillId(
                (int) $tagihan['id_tagihan']
            );

        if ($transaksiAktif) {
            $nominalLama = $this->toCents(
                $transaksiAktif['jumlah_bayar']
            );

            if ($nominalLama !== $jumlahCents) {
                throw new RuntimeException(
                    'Nominal transaksi sebelumnya tidak sesuai dengan tagihan.'
                );
            }

            if (
                empty($transaksiAktif['snap_token']) ||
                empty($transaksiAktif['order_id'])
            ) {
                throw new RuntimeException(
                    'Data transaksi sebelumnya tidak lengkap.'
                );
            }

            // Gunakan kembali transaksi sebelumnya
            return [
                'id_pembayaran' => (int) $transaksiAktif['id_pembayaran'],
                'order_id' => $transaksiAktif['order_id'],
                'snap_token' => $transaksiAktif['snap_token'],
                'gross_amount' => $grossAmount,
                'expiry_time' => $transaksiAktif['expiry_time']
            ];
        }

        // ==========================================
        // BUAT TRANSAKSI BARU JIKA BELUM ADA
        // ==========================================

        $orderId = 'APT-' .
            (int) $tagihan['id_tagihan'] .
            '-' .
            bin2hex(random_bytes(8));

        // Masa berlaku transaksi: 24 jam
        $timezone = new DateTimeZone('Asia/Jakarta');

        $now = new DateTimeImmutable('now', $timezone);

        $expiry = $now->modify('+24 hours');

        $expiryTime = $expiry->format('Y-m-d H:i:s');

        $expiryStart = $now->format('Y-m-d H:i:s O');

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount
            ],

            'customer_details' => [
                'first_name' => mb_substr(
                    $user['nama'],
                    0,
                    50
                ),
                'email' => $user['email']
            ],

            'expiry' => [
                'start_time' => $expiryStart,
                'unit' => 'hour',
                'duration' => 24
            ]
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);

            if (
                !is_string($snapToken) ||
                trim($snapToken) === ''
            ) {
                throw new RuntimeException(
                    'Midtrans tidak menghasilkan Snap Token.'
                );
            }

            $idPembayaran =
                $this->pembayaranRepository->createPendingMidtransPayment([
                    'id_tagihan' => (int) $tagihan['id_tagihan'],
                    'id_pengguna' => (int) $user['id_pengguna'],
                    'jumlah_bayar' => $tagihan['jumlah'],
                    'order_id' => $orderId,
                    'snap_token' => $snapToken,
                    'expiry_time' => $expiryTime
                ]);

            return [
                'id_pembayaran' => $idPembayaran,
                'order_id' => $orderId,
                'snap_token' => $snapToken,
                'gross_amount' => $grossAmount,
                'expiry_time' => $expiryTime
            ];

        } catch (Throwable $e) {
            error_log(
                'Midtrans Snap Error: ' . $e->getMessage()
            );

            throw $e;
        }
    }

    // ==========================================
    // MEMBATALKAN TRANSAKSI MIDTRANS PENDING
    // ==========================================

    public function cancelPendingMidtransPayment(int $idTagihan): array
    {
        $this->configureMidtrans();

        if ($idTagihan <= 0) {
            throw new InvalidArgumentException(
                'ID tagihan tidak valid.'
            );
        }

        // Cari transaksi pending berdasarkan tagihan
        $transaksi =
            $this->pembayaranRepository->findActivePendingByBillId(
                $idTagihan
            );

        if (!$transaksi) {
            throw new RuntimeException(
                'Tidak ditemukan transaksi Midtrans pending yang aktif.'
            );
        }

        $orderId = (string) ($transaksi['order_id'] ?? '');

        if ($orderId === '') {
            throw new RuntimeException(
                'Order ID transaksi tidak ditemukan.'
            );
        }

        try {
            // Ambil status terbaru langsung dari Midtrans
            $status = \Midtrans\Transaction::status($orderId);

            // Catat respons asli Midtrans
            // Catat metadata minimum saja. Jangan tulis signature_key,
            // VA number, atau data transaksi lengkap ke log server.
            error_log(sprintf(
                'Midtrans status retrieved: order_id=%s status_code=%s',
                $orderId,
                (string) ($status->status_code ?? 'unknown')
            ));

            // Validasi Order ID dan status code
            // Status 200 dan 201 diterima untuk respons status transaksi
            if (
                (string) ($status->order_id ?? '') !== $orderId ||
                !in_array(
                    (string) ($status->status_code ?? ''),
                    ['200', '201'],
                    true
                )
            ) {
                throw new RuntimeException(
                    'Status transaksi dari Midtrans tidak valid.'
                );
            }

            // Verifikasi nominal transaksi
            $nominalMidtrans = $this->toCents(
                (string) ($status->gross_amount ?? '')
            );

            $nominalDatabase = $this->toCents(
                $transaksi['jumlah_bayar']
            );

            if ($nominalMidtrans !== $nominalDatabase) {
                throw new RuntimeException(
                    'Nominal transaksi Midtrans tidak cocok dengan database.'
                );
            }

            $transactionStatus = strtolower(
                (string) ($status->transaction_status ?? '')
            );

            $fraudStatus = strtolower(
                (string) ($status->fraud_status ?? '')
            );

            $paymentType = isset($status->payment_type)
                ? (string) $status->payment_type
                : null;

            $expiryTime = isset($status->expiry_time)
                ? (string) $status->expiry_time
                : null;

            $isPaid = (
                $transactionStatus === 'settlement'
            ) || (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            );

            // Jangan membatalkan transaksi yang sudah dibayar
            if ($isPaid) {
                $this->pembayaranRepository->updateMidtransPaymentStatus(
                    $orderId,
                    $transactionStatus,
                    $paymentType,
                    $expiryTime,
                    true
                );

                throw new RuntimeException(
                    'Transaksi sudah dibayar. Metode pembayaran tidak dapat diganti.'
                );
            }

            // Jika transaksi sudah berstatus final
            if ($transactionStatus !== 'pending') {
                $this->pembayaranRepository->updateMidtransPaymentStatus(
                    $orderId,
                    $transactionStatus,
                    $paymentType,
                    $expiryTime,
                    false
                );

                return [
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                    'message' => 'Transaksi sebelumnya sudah tidak pending.'
                ];
            }

            // Minta Midtrans membatalkan transaksi
            \Midtrans\Transaction::cancel($orderId);

            // Verifikasi ulang status langsung ke Midtrans
            $statusAkhir = \Midtrans\Transaction::status($orderId);

            // Catat metadata minimum tanpa membocorkan detail transaksi.
            error_log(sprintf(
                'Midtrans cancel checked: order_id=%s status_code=%s',
                $orderId,
                (string) ($statusAkhir->status_code ?? 'unknown')
            ));

            if (
                (string) ($statusAkhir->order_id ?? '') !== $orderId ||
                (string) ($statusAkhir->status_code ?? '') !== '200'
            ) {
                throw new RuntimeException(
                    'Gagal memverifikasi status pembatalan transaksi.'
                );
            }

            $statusAkhirTransaksi = strtolower(
                (string) ($statusAkhir->transaction_status ?? '')
            );

            $nominalAkhir = $this->toCents(
                (string) ($statusAkhir->gross_amount ?? '')
            );

            if ($nominalAkhir !== $nominalDatabase) {
                throw new RuntimeException(
                    'Nominal transaksi setelah pembatalan tidak cocok.'
                );
            }

            // Pastikan Midtrans benar-benar membatalkan transaksi
            if ($statusAkhirTransaksi !== 'cancel') {
                throw new RuntimeException(
                    'Midtrans belum mengonfirmasi pembatalan transaksi. Status saat ini: ' .
                    $statusAkhirTransaksi
                );
            }

            $paymentTypeAkhir = isset($statusAkhir->payment_type)
                ? (string) $statusAkhir->payment_type
                : null;

            $expiryTimeAkhir = isset($statusAkhir->expiry_time)
                ? (string) $statusAkhir->expiry_time
                : null;

            // Sinkronkan status pembatalan ke database
            $this->pembayaranRepository->updateMidtransPaymentStatus(
                $orderId,
                $statusAkhirTransaksi,
                $paymentTypeAkhir,
                $expiryTimeAkhir,
                false
            );

            return [
                'order_id' => $orderId,
                'transaction_status' => $statusAkhirTransaksi,
                'message' => 'Transaksi berhasil dibatalkan.'
            ];

        } catch (Throwable $e) {
            error_log(
                'Midtrans Cancel Error: ' . $e->getMessage()
            );

            throw $e;
        }
    }

    // ==========================================
    // MENGECEK STATUS PEMBAYARAN MIDTRANS
    // ==========================================

    public function checkMidtransPaymentStatus(int $idTagihan): array
    {
        $this->configureMidtrans();

        if ($idTagihan <= 0) {
            throw new InvalidArgumentException(
                'ID tagihan tidak valid.'
            );
        }

        // Cari transaksi pending aktif berdasarkan tagihan
        $transaksi =
            $this->pembayaranRepository->findActivePendingByBillId(
                $idTagihan
            );

        if (!$transaksi) {
            throw new RuntimeException(
                'Tidak ditemukan transaksi Midtrans yang aktif.'
            );
        }

        $orderId = (string) ($transaksi['order_id'] ?? '');

        if ($orderId === '') {
            throw new RuntimeException(
                'Order ID transaksi tidak ditemukan.'
            );
        }

        try {
            // Ambil status terbaru langsung dari Midtrans
            $status = \Midtrans\Transaction::status($orderId);

            // Jangan log respons mentah Midtrans karena dapat berisi
            // signature_key, nomor VA, dan metadata pembayaran.
            error_log(sprintf(
                'Midtrans payment status checked: order_id=%s status_code=%s',
                $orderId,
                (string) ($status->status_code ?? 'unknown')
            ));

            // Validasi identitas transaksi dan respons Midtrans
            if (
                (string) ($status->order_id ?? '') !== $orderId ||
                (string) ($status->status_code ?? '') !== '200'
            ) {
                throw new RuntimeException(
                    'Respons status transaksi Midtrans tidak valid.'
                );
            }

            // Verifikasi nominal transaksi
            $nominalMidtrans = $this->toCents(
                (string) ($status->gross_amount ?? '')
            );

            $nominalDatabase = $this->toCents(
                $transaksi['jumlah_bayar']
            );

            if ($nominalMidtrans !== $nominalDatabase) {
                throw new RuntimeException(
                    'Nominal transaksi tidak cocok dengan database.'
                );
            }

            $transactionStatus = strtolower(
                (string) ($status->transaction_status ?? '')
            );

            $fraudStatus = strtolower(
                (string) ($status->fraud_status ?? '')
            );

            $paymentType = isset($status->payment_type)
                ? (string) $status->payment_type
                : null;

            $expiryTime = isset($status->expiry_time)
                ? (string) $status->expiry_time
                : null;

            // Hanya settlement atau capture yang diterima yang dianggap lunas
            $isPaid = (
                $transactionStatus === 'settlement'
            ) || (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            );

            // Sinkronkan status transaksi dengan database
            $this->pembayaranRepository->updateMidtransPaymentStatus(
                $orderId,
                $transactionStatus,
                $paymentType,
                $expiryTime,
                $isPaid
            );

            return [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
                'is_paid' => $isPaid,
                'message' => $isPaid
                    ? 'Pembayaran berhasil diverifikasi. Tagihan sudah lunas.'
                    : 'Pembayaran belum dinyatakan lunas oleh Midtrans.'
            ];

        } catch (Throwable $e) {
            error_log(
                'Midtrans Check Status Error: ' . $e->getMessage()
            );

            throw $e;
        }
    }

    // ==========================================
    // MEMPROSES NOTIFIKASI MIDTRANS
    // ==========================================

    public function processMidtransNotification(): array
    {
        $this->configureMidtrans();

        try {
            $notification = new \Midtrans\Notification();

            $orderId = (string) $notification->order_id;

            $transactionStatus = strtolower(
                (string) $notification->transaction_status
            );

            $fraudStatus = strtolower(
                (string) ($notification->fraud_status ?? '')
            );

            $statusCode = (string) $notification->status_code;

            $grossAmount = (string) $notification->gross_amount;

            $paymentType = isset($notification->payment_type)
                ? (string) $notification->payment_type
                : null;

            $expiryTime = isset($notification->expiry_time)
                ? (string) $notification->expiry_time
                : null;

            if ($orderId === '' || $statusCode !== '200') {
                throw new RuntimeException(
                    'Notifikasi Midtrans tidak valid.'
                );
            }

            $pembayaran =
                $this->pembayaranRepository->findByOrderId($orderId);

            if (!$pembayaran) {
                throw new RuntimeException(
                    'Transaksi tidak ditemukan di database.'
                );
            }

            $nominalMidtrans = $this->toCents($grossAmount);

            $nominalDatabase = $this->toCents(
                $pembayaran['jumlah_bayar']
            );

            if ($nominalMidtrans !== $nominalDatabase) {
                throw new RuntimeException(
                    'Nominal transaksi Midtrans tidak cocok.'
                );
            }

            $isPaid = (
                $transactionStatus === 'settlement'
            ) || (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            );

            $this->pembayaranRepository->updateMidtransPaymentStatus(
                $orderId,
                $transactionStatus,
                $paymentType,
                $expiryTime,
                $isPaid
            );

            return [
                'order_id' => $orderId,
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
                'is_paid' => $isPaid
            ];

        } catch (Throwable $e) {
            error_log(
                'Midtrans Notification Error: ' . $e->getMessage()
            );

            throw $e;
        }
    }
}