
<?php

require_once __DIR__ . '/BaseRepository.php';

class PembayaranRepository extends BaseRepository
{
    // ==========================================
    // MENGAMBIL SELURUH PEMBAYARAN
    // ==========================================

    public function findAll(): array
    {
        $sql = "SELECT *
                FROM pembayaran
                ORDER BY id_pembayaran DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ==========================================
    // MENGAMBIL SELURUH PEMBAYARAN
    // BESERTA DETAIL PENYEWA DAN UNIT
    // ==========================================

    public function findAllWithDetails(): array
    {
        $sql = "SELECT
                    p.id_pembayaran,
                    p.id_tagihan,
                    p.id_pengguna,
                    p.tgl_bayar,
                    p.jumlah_bayar,
                    p.metode,
                    p.no_referensi,

                    t.periode,
                    t.jatuh_tempo,

                    k.no_kontrak,

                    penyewa.id_penyewa,
                    penyewaUser.nama AS nama_penyewa,

                    u.no_unit,
                    apart.nama AS nama_apartemen

                FROM pembayaran p

                INNER JOIN tagihan t
                    ON p.id_tagihan = t.id_tagihan

                INNER JOIN kontrak k
                    ON t.id_kontrak = k.id_kontrak

                INNER JOIN penyewa
                    ON k.id_penyewa = penyewa.id_penyewa

                INNER JOIN pengguna penyewaUser
                    ON penyewa.id_pengguna = penyewaUser.id_pengguna

                INNER JOIN unit u
                    ON k.id_unit = u.id_unit

                INNER JOIN apartemen apart
                    ON u.id_apartemen = apart.id_apartemen

                ORDER BY p.id_pembayaran DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ==========================================
    // MENGAMBIL PEMBAYARAN BERDASARKAN ID
    // ==========================================

    public function findById(int $id): array|false
    {
        $sql = "SELECT *
                FROM pembayaran
                WHERE id_pembayaran = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // ==========================================
    // MENGAMBIL PEMBAYARAN BERDASARKAN ID TAGIHAN
    // ==========================================

    public function findByBillId(int $idTagihan): array
    {
        $sql = "SELECT *
                FROM pembayaran
                WHERE id_tagihan = :id_tagihan
                ORDER BY id_pembayaran DESC";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_tagihan' => $idTagihan
        ]);

        return $stmt->fetchAll();
    }

    // ==========================================
    // MENGAMBIL TRANSAKSI PENDING AKTIF
    // BERDASARKAN ID TAGIHAN
    // ==========================================

    public function findActivePendingByBillId(int $idTagihan): array|false
    {
        $sql = "SELECT *
                FROM pembayaran
                WHERE id_tagihan = :id_tagihan
                AND LOWER(transaction_status) = 'pending'
                AND (
                    expiry_time IS NULL
                    OR expiry_time > NOW()
                )
                ORDER BY id_pembayaran DESC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_tagihan' => $idTagihan
        ]);

        return $stmt->fetch();
    }

    // ==========================================
    // MENGAMBIL PEMBAYARAN BERDASARKAN ORDER ID
    // MIDTRANS
    // ==========================================

    public function findByOrderId(string $orderId): array|false
    {
        $sql = "SELECT *
                FROM pembayaran
                WHERE order_id = :order_id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'order_id' => $orderId
        ]);

        return $stmt->fetch();
    }

    // ==========================================
    // MENGUBAH NOMINAL MENJADI SATUAN SEN
    // TANPA FLOAT
    // ==========================================

    private function toCents(string|int|float $amount): int
    {
        $amount = trim((string) $amount);

        if (!preg_match('/^\d{1,10}(\.\d{1,2})?$/', $amount)) {
            throw new InvalidArgumentException(
                'Format nominal pembayaran tidak valid.'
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
    // MENCATAT PEMBAYARAN PENUH
    // DAN MELUNASI TAGIHAN
    // PEMBAYARAN MANUAL OLEH PENGELOLA
    // ==========================================

    public function createFullPayment(array $data): int
    {
        try {
            $this->db->beginTransaction();

            $sql = "SELECT jumlah, status
                    FROM tagihan
                    WHERE id_tagihan = :id_tagihan
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_tagihan' => $data['id_tagihan']
            ]);

            $tagihan = $stmt->fetch();

            if (!$tagihan) {
                throw new RuntimeException(
                    'Tagihan tidak ditemukan.'
                );
            }

            if ($tagihan['status'] === 'Lunas') {
                throw new RuntimeException(
                    'Tagihan sudah lunas.'
                );
            }

            $jumlahBayar = $this->toCents(
                $data['jumlah_bayar']
            );

            $jumlahTagihan = $this->toCents(
                $tagihan['jumlah']
            );

            if ($jumlahBayar !== $jumlahTagihan) {
                throw new RuntimeException(
                    'Nominal pembayaran harus sesuai jumlah tagihan.'
                );
            }

            $metodeDiizinkan = ['Tunai', 'Transfer'];

            if (!in_array($data['metode'], $metodeDiizinkan, true)) {
                throw new InvalidArgumentException(
                    'Metode pembayaran tidak valid.'
                );
            }

            $noReferensi = trim($data['no_referensi'] ?? '');

            if ($data['metode'] === 'Tunai') {
                $noReferensi = '-';
            } elseif ($noReferensi === '') {
                throw new InvalidArgumentException(
                    'Nomor referensi transfer wajib diisi.'
                );
            }

            $sql = "INSERT INTO pembayaran (
                        id_tagihan,
                        id_pengguna,
                        tgl_bayar,
                        jumlah_bayar,
                        metode,
                        no_referensi
                    ) VALUES (
                        :id_tagihan,
                        :id_pengguna,
                        :tgl_bayar,
                        :jumlah_bayar,
                        :metode,
                        :no_referensi
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_tagihan' => $data['id_tagihan'],
                'id_pengguna' => $data['id_pengguna'],
                'tgl_bayar' => $data['tgl_bayar'],
                'jumlah_bayar' => $tagihan['jumlah'],
                'metode' => $data['metode'],
                'no_referensi' => $noReferensi
            ]);

            $idPembayaran = (int) $this->db->lastInsertId();

            $sql = "UPDATE tagihan
                    SET status = 'Lunas'
                    WHERE id_tagihan = :id_tagihan";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_tagihan' => $data['id_tagihan']
            ]);

            $this->db->commit();

            return $idPembayaran;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // ==========================================
    // MEMBUAT PEMBAYARAN PENDING MIDTRANS
    // TIDAK MELUNASI TAGIHAN
    // ==========================================

    public function createPendingMidtransPayment(array $data): int
    {
        $requiredFields = [
            'id_tagihan',
            'id_pengguna',
            'jumlah_bayar',
            'order_id',
            'snap_token'
        ];

        foreach ($requiredFields as $field) {
            if (
                !isset($data[$field]) ||
                trim((string) $data[$field]) === ''
            ) {
                throw new InvalidArgumentException(
                    "Data {$field} wajib diisi."
                );
            }
        }

        $orderId = trim((string) $data['order_id']);
        $snapToken = trim((string) $data['snap_token']);

        if (strlen($orderId) > 100) {
            throw new InvalidArgumentException(
                'Order ID terlalu panjang.'
            );
        }

        if (strlen($snapToken) > 255) {
            throw new InvalidArgumentException(
                'Snap token terlalu panjang.'
            );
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
                'ID pengguna tidak valid.'
            );
        }

        $jumlahBayar = $this->toCents(
            $data['jumlah_bayar']
        );

        if ($jumlahBayar <= 0) {
            throw new InvalidArgumentException(
                'Nominal pembayaran harus lebih dari nol.'
            );
        }

        try {
            $this->db->beginTransaction();

            $sql = "SELECT jumlah, status
                    FROM tagihan
                    WHERE id_tagihan = :id_tagihan
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_tagihan' => $data['id_tagihan']
            ]);

            $tagihan = $stmt->fetch();

            if (!$tagihan) {
                throw new RuntimeException(
                    'Tagihan tidak ditemukan.'
                );
            }

            if ($tagihan['status'] === 'Lunas') {
                throw new RuntimeException(
                    'Tagihan sudah lunas.'
                );
            }

            if (
                $jumlahBayar !== $this->toCents($tagihan['jumlah'])
            ) {
                throw new RuntimeException(
                    'Nominal transaksi tidak sesuai jumlah tagihan.'
                );
            }

            $sql = "SELECT id_pembayaran
                    FROM pembayaran
                    WHERE id_tagihan = :id_tagihan
                    AND LOWER(transaction_status) = 'pending'
                    AND (
                        expiry_time IS NULL
                        OR expiry_time > NOW()
                    )
                    LIMIT 1
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_tagihan' => $data['id_tagihan']
            ]);

            if ($stmt->fetch()) {
                throw new RuntimeException(
                    'Masih ada transaksi pembayaran yang menunggu penyelesaian.'
                );
            }

            $sql = "INSERT INTO pembayaran (
                        id_tagihan,
                        id_pengguna,
                        tgl_bayar,
                        jumlah_bayar,
                        metode,
                        no_referensi,
                        order_id,
                        snap_token,
                        transaction_status,
                        payment_type,
                        expiry_time
                    ) VALUES (
                        :id_tagihan,
                        :id_pengguna,
                        NULL,
                        :jumlah_bayar,
                        'Transfer',
                        :no_referensi,
                        :order_id,
                        :snap_token,
                        'pending',
                        NULL,
                        :expiry_time
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_tagihan' => $data['id_tagihan'],
                'id_pengguna' => $data['id_pengguna'],
                'jumlah_bayar' => $tagihan['jumlah'],
                'no_referensi' => $orderId,
                'order_id' => $orderId,
                'snap_token' => $snapToken,
                'expiry_time' => $data['expiry_time'] ?? null
            ]);

            $idPembayaran = (int) $this->db->lastInsertId();

            $this->db->commit();

            return $idPembayaran;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // ==========================================
    // MEMPERBARUI STATUS PEMBAYARAN MIDTRANS
    // DIPANGGIL SETELAH VERIFIKASI SERVER
    // ==========================================

    public function updateMidtransPaymentStatus(
        string $orderId,
        string $transactionStatus,
        ?string $paymentType = null,
        ?string $expiryTime = null,
        bool $isPaid = false
    ): bool {
        $orderId = trim($orderId);
        $transactionStatus = strtolower(trim($transactionStatus));

        if ($orderId === '' || strlen($orderId) > 100) {
            throw new InvalidArgumentException(
                'Order ID tidak valid.'
            );
        }

        $allowedStatuses = [
            'pending',
            'capture',
            'settlement',
            'deny',
            'cancel',
            'expire',
            'failure',
            'refund',
            'partial_refund',
            'authorize'
        ];

        if (!in_array($transactionStatus, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                'Status transaksi Midtrans tidak valid.'
            );
        }

        if ($paymentType !== null && strlen($paymentType) > 50) {
            throw new InvalidArgumentException(
                'Tipe pembayaran terlalu panjang.'
            );
        }

        try {
            $this->db->beginTransaction();

            // Kunci transaksi pembayaran
            $sql = "SELECT *
                    FROM pembayaran
                    WHERE order_id = :order_id
                    LIMIT 1
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'order_id' => $orderId
            ]);

            $pembayaran = $stmt->fetch();

            if (!$pembayaran) {
                throw new RuntimeException(
                    'Transaksi pembayaran tidak ditemukan.'
                );
            }

            // Pastikan transaksi memang berasal dari Midtrans
            if (
                $pembayaran['metode'] !== 'Transfer' ||
                empty($pembayaran['snap_token'])
            ) {
                throw new RuntimeException(
                    'Transaksi bukan pembayaran Midtrans.'
                );
            }

            $sql = "SELECT status
                    FROM tagihan
                    WHERE id_tagihan = :id_tagihan
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_tagihan' => $pembayaran['id_tagihan']
            ]);

            $tagihan = $stmt->fetch();

            if (!$tagihan) {
                throw new RuntimeException(
                    'Tagihan terkait tidak ditemukan.'
                );
            }

            // ==========================================
            // MELINDUNGI STATUS TRANSAKSI FINAL
            // DARI NOTIFIKASI PENDING LAMA
            // ==========================================

            $currentStatus = strtolower(
                trim((string) ($pembayaran['transaction_status'] ?? ''))
            );

            $protectedStatuses = [
                'settlement',
                'cancel',
                'expire',
                'deny',
                'failure'
            ];

            // Status final tidak boleh kembali menjadi pending
            if (
                in_array($currentStatus, $protectedStatuses, true) &&
                $transactionStatus === 'pending'
            ) {
                $this->db->commit();

                return true;
            }

            // Transaksi yang sudah settlement tidak boleh
            // diturunkan menjadi status non-pembayaran.
            if (
                $currentStatus === 'settlement' &&
                !$isPaid
            ) {
                $this->db->commit();

                return true;
            }

            // ==========================================
            // UPDATE STATUS PEMBAYARAN
            // ==========================================

            $sql = "UPDATE pembayaran
                    SET
                        transaction_status = :transaction_status,
                        payment_type = :payment_type,
                        expiry_time = COALESCE(
                            :expiry_time,
                            expiry_time
                        ),
                        tgl_bayar = CASE
                            WHEN :is_paid = 1
                            THEN COALESCE(tgl_bayar, CURDATE())
                            ELSE tgl_bayar
                        END
                    WHERE order_id = :order_id";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'transaction_status' => $transactionStatus,
                'payment_type' => $paymentType,
                'expiry_time' => $expiryTime,
                'is_paid' => $isPaid ? 1 : 0,
                'order_id' => $orderId
            ]);

            // ==========================================
            // MELUNASI TAGIHAN JIKA PEMBAYARAN BERHASIL
            // ==========================================

            if ($isPaid && $tagihan['status'] !== 'Lunas') {
                $sql = "UPDATE tagihan
                        SET status = 'Lunas'
                        WHERE id_tagihan = :id_tagihan";

                $stmt = $this->db->prepare($sql);

                $stmt->execute([
                    'id_tagihan' => $pembayaran['id_tagihan']
                ]);
            }

            $this->db->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
