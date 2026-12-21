
<?php

class PembayaranController
{
    // ==========================================
    // MENGIRIM RESPONSE JSON
    // ==========================================

    private function sendJson(
        array $data,
        int $statusCode = 200
    ): void {
        http_response_code($statusCode);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        exit;
    }

    // ==========================================
    // VALIDASI CSRF
    // ==========================================

    private function validateCsrf(): void
    {
        $sessionToken = Session::get('csrf_token');
        $submittedToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($sessionToken) ||
            !is_string($submittedToken) ||
            $sessionToken === '' ||
            !hash_equals($sessionToken, $submittedToken)
        ) {
            throw new RuntimeException(
                'Permintaan tidak valid. Silakan coba kembali.'
            );
        }
    }

    // ==========================================
    // MENGAMBIL RIWAYAT PEMBAYARAN
    // ==========================================

    public function getHistoryData(PDO $db): array
    {
        Auth::requireRole('Pengelola');

        $pembayaranRepository = new PembayaranRepository($db);

        $pembayaranService = new PembayaranService(
            $pembayaranRepository
        );

        $daftarPembayaran =
            $pembayaranService->getAllPaymentsWithDetails();

        return compact('daftarPembayaran');
    }

    // ==========================================
    // MEMBUAT TRANSAKSI MIDTRANS SNAP
    // KHUSUS PENYEWA
    // ==========================================

    public function handleCreateMidtransPayment(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJson([
                'success' => false,
                'message' => 'Metode request tidak diizinkan.'
            ], 405);
        }

        try {
            Auth::requireRole('Penyewa');

            $this->validateCsrf();

            $user = Auth::user();

            if (!$user) {
                throw new RuntimeException(
                    'Sesi pengguna tidak ditemukan.'
                );
            }

            $idTagihan = filter_var(
                $_POST['id_tagihan'] ?? '',
                FILTER_VALIDATE_INT
            );

            if ($idTagihan === false || $idTagihan <= 0) {
                throw new InvalidArgumentException(
                    'ID tagihan tidak valid.'
                );
            }

            $db = Database::getConnection();

            $penyewaRepository = new PenyewaRepository($db);

            $dataPenyewa = $penyewaRepository->findByUserId(
                (int) $user['id_pengguna']
            );

            if (!$dataPenyewa) {
                throw new RuntimeException(
                    'Data penyewa tidak ditemukan.'
                );
            }

            $tagihanRepository = new TagihanRepository($db);

            $tagihan = $tagihanRepository->findByIdAndTenantId(
                (int) $idTagihan,
                (int) $dataPenyewa['id_penyewa']
            );

            if (!$tagihan) {
                throw new RuntimeException(
                    'Tagihan tidak ditemukan atau bukan milik Anda.'
                );
            }

            if ($tagihan['status'] === 'Lunas') {
                throw new RuntimeException(
                    'Tagihan ini sudah lunas.'
                );
            }

            $pembayaranRepository = new PembayaranRepository($db);

            $pembayaranService = new PembayaranService(
                $pembayaranRepository
            );

            $transaksi = $pembayaranService->createSnapPayment(
                $tagihan,
                $user
            );

            $this->sendJson([
                'success' => true,
                'message' => 'Transaksi berhasil dibuat.',
                'data' => $transaksi
            ]);

        } catch (Throwable $e) {

            error_log(
                'Create Midtrans Payment Error: ' . $e->getMessage()
            );

            $statusCode = 400;

            if (
                $e instanceof PDOException ||
                (
                    !($e instanceof InvalidArgumentException) &&
                    !($e instanceof RuntimeException)
                )
            ) {
                $statusCode = 500;
            }

            $this->sendJson([
                'success' => false,
                'message' => $statusCode === 500
                    ? 'Terjadi kesalahan saat membuat transaksi.'
                    : $e->getMessage()
            ], $statusCode);
        }
    }

    // ==========================================
    // MEMBATALKAN TRANSAKSI MIDTRANS
    // KHUSUS PENYEWA
    // ==========================================

    public function handleCancelMidtransPayment(): void
    {
        // LOG DEBUG
        error_log('MASUK HANDLE CANCEL MIDTRANS');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJson([
                'success' => false,
                'message' => 'Metode request tidak diizinkan.'
            ], 405);
        }

        try {
            Auth::requireRole('Penyewa');

            $this->validateCsrf();

            $user = Auth::user();

            if (!$user) {
                throw new RuntimeException(
                    'Sesi pengguna tidak ditemukan.'
                );
            }

            $idTagihan = filter_var(
                $_POST['id_tagihan'] ?? '',
                FILTER_VALIDATE_INT
            );

            if ($idTagihan === false || $idTagihan <= 0) {
                throw new InvalidArgumentException(
                    'ID tagihan tidak valid.'
                );
            }

            $db = Database::getConnection();

            $penyewaRepository = new PenyewaRepository($db);

            $dataPenyewa = $penyewaRepository->findByUserId(
                (int) $user['id_pengguna']
            );

            if (!$dataPenyewa) {
                throw new RuntimeException(
                    'Data penyewa tidak ditemukan.'
                );
            }

            $tagihanRepository = new TagihanRepository($db);

            $tagihan = $tagihanRepository->findByIdAndTenantId(
                (int) $idTagihan,
                (int) $dataPenyewa['id_penyewa']
            );

            if (!$tagihan) {
                throw new RuntimeException(
                    'Tagihan tidak ditemukan atau bukan milik Anda.'
                );
            }

            if ($tagihan['status'] === 'Lunas') {
                throw new RuntimeException(
                    'Tagihan sudah lunas. Metode pembayaran tidak dapat diganti.'
                );
            }

            $pembayaranRepository = new PembayaranRepository($db);

            $pembayaranService = new PembayaranService(
                $pembayaranRepository
            );

            $hasil = $pembayaranService->cancelPendingMidtransPayment(
                (int) $idTagihan
            );

            if (
                strtolower(
                    (string) ($hasil['transaction_status'] ?? '')
                ) !== 'cancel'
            ) {
                $this->sendJson([
                    'success' => false,
                    'message' =>
                        'Transaksi tidak dapat diganti karena statusnya bukan cancel.',
                    'data' => $hasil
                ], 409);
            }

            $this->sendJson([
                'success' => true,
                'message' =>
                    'Transaksi berhasil dibatalkan. Anda dapat memilih metode pembayaran baru.',
                'data' => $hasil
            ]);

        } catch (Throwable $e) {

            error_log(
                'Cancel Midtrans Payment Error: ' . $e->getMessage()
            );

            $statusCode = 400;

            if (
                $e instanceof PDOException ||
                (
                    !($e instanceof InvalidArgumentException) &&
                    !($e instanceof RuntimeException)
                )
            ) {
                $statusCode = 500;
            }

            $this->sendJson([
                'success' => false,
                'message' => $statusCode === 500
                    ? 'Terjadi kesalahan saat membatalkan transaksi.'
                    : $e->getMessage()
            ], $statusCode);
        }
    }

    // ==========================================
    // MENGECEK STATUS PEMBAYARAN MIDTRANS
    // KHUSUS PENYEWA
    // ==========================================

    public function handleCheckMidtransPaymentStatus(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->sendJson([
                'success' => false,
                'message' => 'Metode request tidak diizinkan.'
            ], 405);
        }

        try {
            // Pastikan pengguna adalah Penyewa
            Auth::requireRole('Penyewa');

            // Validasi CSRF
            $this->validateCsrf();

            // Ambil pengguna yang sedang login
            $user = Auth::user();

            if (!$user) {
                throw new RuntimeException(
                    'Sesi pengguna tidak ditemukan.'
                );
            }

            // Validasi ID tagihan
            $idTagihan = filter_var(
                $_POST['id_tagihan'] ?? '',
                FILTER_VALIDATE_INT
            );

            if ($idTagihan === false || $idTagihan <= 0) {
                throw new InvalidArgumentException(
                    'ID tagihan tidak valid.'
                );
            }

            // Koneksi database
            $db = Database::getConnection();

            // Ambil data penyewa
            $penyewaRepository = new PenyewaRepository($db);

            $dataPenyewa = $penyewaRepository->findByUserId(
                (int) $user['id_pengguna']
            );

            if (!$dataPenyewa) {
                throw new RuntimeException(
                    'Data penyewa tidak ditemukan.'
                );
            }

            // Pastikan tagihan milik penyewa yang login
            $tagihanRepository = new TagihanRepository($db);

            $tagihan = $tagihanRepository->findByIdAndTenantId(
                (int) $idTagihan,
                (int) $dataPenyewa['id_penyewa']
            );

            if (!$tagihan) {
                throw new RuntimeException(
                    'Tagihan tidak ditemukan atau bukan milik Anda.'
                );
            }

            // Jika sudah lunas, tidak perlu mengecek ulang
            if ($tagihan['status'] === 'Lunas') {
                $this->sendJson([
                    'success' => true,
                    'is_paid' => true,
                    'message' => 'Tagihan ini sudah lunas.'
                ]);
            }

            // Inisialisasi repository dan service
            $pembayaranRepository = new PembayaranRepository($db);

            $pembayaranService = new PembayaranService(
                $pembayaranRepository
            );

            // Periksa status langsung ke Midtrans
            $hasil = $pembayaranService->checkMidtransPaymentStatus(
                (int) $idTagihan
            );

            $this->sendJson([
                'success' => true,
                'is_paid' => (bool) $hasil['is_paid'],
                'message' => $hasil['message'],
                'data' => $hasil
            ]);

        } catch (Throwable $e) {

            error_log(
                'Check Midtrans Payment Status Error: ' .
                $e->getMessage()
            );

            $statusCode = 400;

            if (
                $e instanceof PDOException ||
                (
                    !($e instanceof InvalidArgumentException) &&
                    !($e instanceof RuntimeException)
                )
            ) {
                $statusCode = 500;
            }

            $this->sendJson([
                'success' => false,
                'message' => $statusCode === 500
                    ? 'Terjadi kesalahan saat memeriksa status pembayaran.'
                    : $e->getMessage()
            ], $statusCode);
        }
    }

    // ==========================================
    // WEBHOOK NOTIFIKASI MIDTRANS
    // TIDAK MEMERLUKAN SESSION LOGIN
    // ==========================================

    public function handleMidtransNotification(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Method Not Allowed');
        }

        try {
            $db = Database::getConnection();

            $pembayaranRepository = new PembayaranRepository($db);

            $pembayaranService = new PembayaranService(
                $pembayaranRepository
            );

            $hasil = $pembayaranService->processMidtransNotification();

            error_log(
                'Midtrans Notification Processed: ' .
                $hasil['order_id']
            );

            http_response_code(200);

            header('Content-Type: text/plain; charset=utf-8');

            echo 'OK';

        } catch (Throwable $e) {

            error_log(
                'Midtrans Webhook Error: ' . $e->getMessage()
            );

            http_response_code(500);

            header('Content-Type: text/plain; charset=utf-8');

            echo 'Notification processing failed';
        }

        exit;
    }

    // ==========================================
    // PEMBAYARAN MANUAL OLEH PENGELOLA
    // ==========================================

    public function handlePost(string $requestUri): void
    {
        if (
            $requestUri !== '/pengelola/tagihan/bayar' ||
            $_SERVER['REQUEST_METHOD'] !== 'POST'
        ) {
            return;
        }

        Auth::requireRole('Pengelola');

        $redirectPembayaran =
            'Location: ' . BASE_URL . '/pengelola/tagihan';

        try {
            $this->validateCsrf();

            $user = Auth::user();

            if (!$user) {
                throw new RuntimeException(
                    'Sesi pengguna tidak ditemukan.'
                );
            }

            $db = Database::getConnection();

            $pembayaranRepository = new PembayaranRepository($db);

            $pembayaranService = new PembayaranService(
                $pembayaranRepository
            );

            $pembayaranService->recordFullPayment([
                'id_tagihan' => $_POST['id_tagihan'] ?? '',
                'id_pengguna' => (int) $user['id_pengguna'],
                'tgl_bayar' => $_POST['tgl_bayar'] ?? '',
                'jumlah_bayar' => $_POST['jumlah_bayar'] ?? '',
                'metode' => $_POST['metode'] ?? '',
                'no_referensi' => $_POST['no_referensi'] ?? ''
            ]);

            Session::set(
                'flash_success',
                'Pembayaran berhasil dicatat. Tagihan sekarang sudah lunas.'
            );

        } catch (Throwable $e) {

            error_log($e->getMessage());

            if (
                $e instanceof InvalidArgumentException ||
                $e instanceof RuntimeException
            ) {
                $pesanError = $e->getMessage();
            } else {
                $pesanError =
                    'Terjadi kesalahan saat mencatat pembayaran.';
            }

            Session::set('flash_error', $pesanError);
        }

        header($redirectPembayaran);
        exit;
    }
}
