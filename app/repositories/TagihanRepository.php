
<?php

require_once __DIR__ . '/BaseRepository.php';

class TagihanRepository extends BaseRepository
{
    // Mengambil seluruh data tagihan beserta informasi kontrak,
    // penyewa, dan unit
    public function findAll(): array
    {
        $sql = "SELECT
                    t.*,
                    k.no_kontrak,
                    p.id_penyewa,
                    pg.nama AS nama_penyewa,
                    u.no_unit
                FROM tagihan t
                INNER JOIN kontrak k
                    ON t.id_kontrak = k.id_kontrak
                INNER JOIN penyewa p
                    ON k.id_penyewa = p.id_penyewa
                LEFT JOIN pengguna pg
                    ON p.id_pengguna = pg.id_pengguna
                INNER JOIN unit u
                    ON k.id_unit = u.id_unit
                ORDER BY t.id_tagihan DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil tagihan berdasarkan ID
    public function findById(int $id): array|false
    {
        $sql = "SELECT * FROM tagihan
                WHERE id_tagihan = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // Mengambil satu tagihan yang benar-benar dimiliki penyewa
    public function findByIdAndTenantId(int $idTagihan, int $idPenyewa): array|false
    {
        $sql = "SELECT
                    t.*,
                    u.no_unit
                FROM tagihan t
                INNER JOIN kontrak k
                    ON t.id_kontrak = k.id_kontrak
                INNER JOIN unit u
                    ON k.id_unit = u.id_unit
                WHERE t.id_tagihan = :id_tagihan
                  AND k.id_penyewa = :id_penyewa
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_tagihan' => $idTagihan,
            'id_penyewa' => $idPenyewa
        ]);

        return $stmt->fetch();
    }

    public function findInvoiceByIdAndTenantId(int $idTagihan, int $idPenyewa): array|false
    {
        $sql = "SELECT
                    t.id_tagihan, t.periode, t.jumlah, t.jatuh_tempo, t.status,
                    k.no_kontrak,
                    penyewa.no_ktp, penyewa.no_telepon,
                    penyewa.alamat AS alamat_penyewa,
                    penyewaUser.nama AS nama_penyewa,
                    penyewaUser.email AS email_penyewa,
                    u.no_unit, u.tipe AS tipe_unit,
                    apart.nama AS nama_apartemen,
                    apart.alamat AS alamat_apartemen,
                    bayar.tgl_bayar, bayar.jumlah_bayar,
                    bayar.metode, bayar.no_referensi
                FROM tagihan t
                INNER JOIN kontrak k ON t.id_kontrak = k.id_kontrak
                INNER JOIN penyewa ON k.id_penyewa = penyewa.id_penyewa
                INNER JOIN pengguna penyewaUser ON penyewa.id_pengguna = penyewaUser.id_pengguna
                INNER JOIN unit u ON k.id_unit = u.id_unit
                INNER JOIN apartemen apart ON u.id_apartemen = apart.id_apartemen
                LEFT JOIN (
                    SELECT p1.*
                    FROM pembayaran p1
                    INNER JOIN (
                        SELECT id_tagihan, MAX(id_pembayaran) AS id_pembayaran
                        FROM pembayaran
                        GROUP BY id_tagihan
                    ) p2 ON p1.id_pembayaran = p2.id_pembayaran
                ) bayar ON bayar.id_tagihan = t.id_tagihan
                WHERE t.id_tagihan = :id_tagihan
                  AND k.id_penyewa = :id_penyewa
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_tagihan' => $idTagihan,
            'id_penyewa' => $idPenyewa,
        ]);

        return $stmt->fetch();
    }

    // Mengambil tagihan berdasarkan ID kontrak
    public function findByContractId(int $idKontrak): array
    {
        $sql = "SELECT
                    t.*,
                    u.no_unit
                FROM tagihan t
                INNER JOIN kontrak k
                    ON t.id_kontrak = k.id_kontrak
                INNER JOIN unit u
                    ON k.id_unit = u.id_unit
                WHERE t.id_kontrak = :id_kontrak
                ORDER BY t.periode DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_kontrak' => $idKontrak
        ]);

        return $stmt->fetchAll();
    }

    // Mengambil tagihan berdasarkan ID penyewa
    public function findByTenantId(int $idPenyewa): array
    {
        $sql = "SELECT
                    t.*,
                    u.no_unit
                FROM tagihan t
                INNER JOIN kontrak k
                    ON t.id_kontrak = k.id_kontrak
                INNER JOIN unit u
                    ON k.id_unit = u.id_unit
                WHERE k.id_penyewa = :id_penyewa
                ORDER BY t.periode DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_penyewa' => $idPenyewa
        ]);

        return $stmt->fetchAll();
    }
}
