
<?php

require_once __DIR__ . '/BaseRepository.php';

class PenggunaRepository extends BaseRepository
{
    // ==========================================
    // MENCARI PENGGUNA BERDASARKAN EMAIL
    // ==========================================

    public function findByEmail(string $email): array|false
    {
        $sql = "SELECT * FROM pengguna WHERE email = :email";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);

        return $stmt->fetch();
    }

    // ==========================================
    // MENCARI PENGGUNA BERDASARKAN ID
    // ==========================================

    public function findById(int $id): array|false
    {
        $sql = "SELECT * FROM pengguna WHERE id_pengguna = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // ==========================================
    // MENGAMBIL SELURUH PENGGUNA
    // ==========================================

    public function findAll(): array
    {
        $sql = "
            SELECT
                id_pengguna,
                nama,
                email,
                peran,
                aktif
            FROM pengguna
            ORDER BY id_pengguna DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ==========================================
    // MENGHITUNG SELURUH PENGGUNA
    // ==========================================

    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM pengguna";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    // ==========================================
    // MEMBUAT PENGGUNA BARU
    // ==========================================

    public function create(array $data): int
    {
        $sql = "
            INSERT INTO pengguna
                (nama, email, kata_sandi_hash, peran, aktif)
            VALUES
                (:nama, :email, :kata_sandi_hash, :peran, :aktif)
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'kata_sandi_hash' => $data['kata_sandi_hash'],
            'peran' => $data['peran'],
            'aktif' => $data['aktif'] ?? 1
        ]);

        return (int) $this->db->lastInsertId();
    }

    // ==========================================
    // MEMPERBARUI DATA PENGGUNA
    // ==========================================

    public function update(int $id, array $data): bool
    {
        $sql = "
            UPDATE pengguna
            SET
                nama = :nama,
                email = :email,
                peran = :peran
            WHERE id_pengguna = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nama' => $data['nama'],
            'email' => $data['email'],
            'peran' => $data['peran'],
            'id' => $id
        ]);
    }

    // ==========================================
    // MEMPERBARUI PASSWORD PENGGUNA
    // ==========================================

    public function updatePassword(int $id, string $passwordHash): bool
    {
        $sql = "
            UPDATE pengguna
            SET kata_sandi_hash = :password
            WHERE id_pengguna = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'password' => $passwordHash,
            'id' => $id
        ]);
    }

    // ==========================================
    // MENGUBAH STATUS PENGGUNA
    // ==========================================

    public function updateStatus(int $id, int $status): bool
    {
        $sql = "
            UPDATE pengguna
            SET aktif = :aktif
            WHERE id_pengguna = :id
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'aktif' => $status,
            'id' => $id
        ]);
    }

    // ==========================================
    // MEMERIKSA EMAIL SUDAH DIGUNAKAN
    // ==========================================

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        $sql = "
            SELECT COUNT(*)
            FROM pengguna
            WHERE email = :email
        ";

        $params = ['email' => $email];

        if ($excludeId !== null) {
            $sql .= " AND id_pengguna != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }
}
