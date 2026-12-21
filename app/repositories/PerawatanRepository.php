
<?php

require_once __DIR__ . '/BaseRepository.php';

class PerawatanRepository extends BaseRepository
{
    /**
     * Mengambil seluruh data perawatan.
     */
    public function findAll(): array
    {
        $sql = "SELECT *
                FROM perawatan
                ORDER BY id_perawatan DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil seluruh data perawatan beserta detailnya.
     */
    public function findAllWithDetails(): array
    {
        $sql = "SELECT
                    pr.id_perawatan,
                    pr.id_unit,
                    pr.id_penyewa,
                    pr.judul,
                    pr.deskripsi,
                    pr.status,
                    pr.tgl_lapor,
                    pr.tgl_selesai,
                    p.nama AS nama_penyewa,
                    u.no_unit,
                    a.nama AS nama_apartemen
                FROM perawatan pr
                INNER JOIN penyewa s
                    ON pr.id_penyewa = s.id_penyewa
                INNER JOIN pengguna p
                    ON s.id_pengguna = p.id_pengguna
                INNER JOIN unit u
                    ON pr.id_unit = u.id_unit
                INNER JOIN apartemen a
                    ON u.id_apartemen = a.id_apartemen
                ORDER BY pr.id_perawatan DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Mengambil satu data perawatan berdasarkan ID.
     */
    public function findById(int $id): array|false
    {
        $sql = "SELECT *
                FROM perawatan
                WHERE id_perawatan = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    /**
     * Mengambil data perawatan berdasarkan penyewa.
     */
    public function findByTenantId(int $idPenyewa): array
    {
        $sql = "SELECT *
                FROM perawatan
                WHERE id_penyewa = :id_penyewa
                ORDER BY id_perawatan DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_penyewa' => $idPenyewa
        ]);

        return $stmt->fetchAll();
    }

    /**
     * Mengambil daftar kontrak yang masih aktif.
     */
    public function findActiveContracts(): array
    {
        $sql = "SELECT
                    k.id_kontrak,
                    k.no_kontrak,
                    k.id_penyewa,
                    k.id_unit,
                    p.nama AS nama_penyewa,
                    u.no_unit,
                    a.nama AS nama_apartemen
                FROM kontrak k
                INNER JOIN penyewa s
                    ON k.id_penyewa = s.id_penyewa
                INNER JOIN pengguna p
                    ON s.id_pengguna = p.id_pengguna
                INNER JOIN unit u
                    ON k.id_unit = u.id_unit
                INNER JOIN apartemen a
                    ON u.id_apartemen = a.id_apartemen
                WHERE k.status = 'Aktif'
                ORDER BY k.id_kontrak DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Membuat laporan perawatan berdasarkan kontrak aktif.
     * ID penyewa dan unit diambil langsung dari tabel kontrak.
     */
    public function createFromContract(
        int $idKontrak,
        string $judul,
        string $deskripsi
    ): int {
        $sql = "INSERT INTO perawatan (
                    id_unit,
                    id_penyewa,
                    judul,
                    deskripsi,
                    status,
                    tgl_lapor,
                    tgl_selesai
                )
                SELECT
                    id_unit,
                    id_penyewa,
                    :judul,
                    :deskripsi,
                    'Baru',
                    NOW(),
                    NULL
                FROM kontrak
                WHERE id_kontrak = :id_kontrak
                  AND status = 'Aktif'";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'judul' => $judul,
            'deskripsi' => $deskripsi,
            'id_kontrak' => $idKontrak
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                'Kontrak tidak ditemukan atau sudah tidak aktif.'
            );
        }

        return (int) $this->db->lastInsertId();
    }

    /**
     * Mengubah status perawatan.
     * Tanggal selesai otomatis dicatat ketika status menjadi Selesai.
     */
    public function updateStatus(int $id, string $status): bool
    {
        $sql = "UPDATE perawatan
                SET
                    status = :status,
                    tgl_selesai = CASE
                        WHEN :status_selesai = 'Selesai'
                        THEN NOW()
                        ELSE NULL
                    END
                WHERE id_perawatan = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'status' => $status,
            'status_selesai' => $status,
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}
