
<?php

require_once __DIR__ . '/BaseRepository.php';

class PenyewaRepository extends BaseRepository
{
    // ==========================================
    // MENGAMBIL SELURUH DATA PENYEWA
    // BESERTA AKUN PENGGUNA
    // ==========================================

    public function findAll(): array
    {
        $sql = "
            SELECT
                p.id_penyewa,
                p.id_pengguna,
                p.no_ktp,
                p.no_telepon,
                p.alamat,
                u.nama,
                u.email,
                u.aktif
            FROM penyewa p
            LEFT JOIN pengguna u
                ON p.id_pengguna = u.id_pengguna
            ORDER BY p.id_penyewa ASC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ==========================================
    // MENCARI DATA PENYEWA BERDASARKAN ID
    // ==========================================

    public function findById(int $id): array|false
    {
        $sql = "
            SELECT *
            FROM penyewa
            WHERE id_penyewa = :id
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // ==========================================
    // MENCARI DATA PENYEWA BERDASARKAN ID PENGGUNA
    // ==========================================

    public function findByUserId(int $idPengguna): array|false
    {
        $sql = "
            SELECT *
            FROM penyewa
            WHERE id_pengguna = :id_pengguna
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_pengguna' => $idPengguna
        ]);

        return $stmt->fetch();
    }

    // ==========================================
    // MENGHUBUNGKAN AKUN PENGGUNA
    // DENGAN DATA PENYEWA
    // ==========================================

    public function linkUser(int $idPenyewa, int $idPengguna): bool
    {
        $sql = "
            UPDATE penyewa
            SET id_pengguna = :id_pengguna
            WHERE id_penyewa = :id_penyewa
            AND id_pengguna IS NULL
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_pengguna' => $idPengguna,
            'id_penyewa' => $idPenyewa
        ]);

        return $stmt->rowCount() === 1;
    }

    // ==========================================
    // MEMBUAT DATA PENYEWA BARU
    // ==========================================

    public function create(array $data): int
    {
        $sql = "
            INSERT INTO penyewa
            (
                id_pengguna,
                no_ktp,
                no_telepon,
                alamat
            )
            VALUES
            (
                :id_pengguna,
                :no_ktp,
                :no_telepon,
                :alamat
            )
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id_pengguna' => $data['id_pengguna'],
            'no_ktp' => $data['no_ktp'],
            'no_telepon' => $data['no_telepon'],
            'alamat' => $data['alamat']
        ]);

        return (int) $this->db->lastInsertId();
    }

    // ==========================================
    // MEMPERBARUI PROFIL PENYEWA
    // ==========================================

    public function updateProfile(int $idPenyewa, array $data): bool
    {
        $sql = "
            UPDATE penyewa
            SET
                no_telepon = :no_telepon,
                alamat = :alamat
            WHERE id_penyewa = :id_penyewa
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'no_telepon' => $data['no_telepon'],
            'alamat' => $data['alamat'],
            'id_penyewa' => $idPenyewa
        ]);
    }

    // ==========================================
    // MENGHITUNG TOTAL PENYEWA
    // ==========================================

    public function countAll(): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM penyewa
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}
