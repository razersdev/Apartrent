
<?php

require_once __DIR__ . '/BaseRepository.php';

class UnitRepository extends BaseRepository
{
    // Mengambil seluruh data unit
    public function findAll(): array
    {
        $sql = "SELECT *
                FROM unit
                ORDER BY id_unit ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil data unit berdasarkan ID
    public function findById(int $id): array|false
    {
        $sql = "SELECT *
                FROM unit
                WHERE id_unit = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // Mengambil seluruh unit yang tersedia
    public function findAvailable(): array
    {
        $sql = "SELECT *
                FROM unit
                WHERE status = :status
                ORDER BY id_unit ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'status' => 'Tersedia'
        ]);

        return $stmt->fetchAll();
    }

    // Menghitung jumlah unit per status untuk satu tipe kamar
    public function countByType(string $tipe): array
    {
        $sql = "SELECT status, COUNT(*) AS jumlah
                FROM unit
                WHERE LOWER(tipe) = LOWER(:tipe)
                GROUP BY status";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tipe' => $tipe
        ]);

        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    // Harga sewa termurah untuk satu tipe kamar
    public function getMinPriceByType(string $tipe): ?float
    {
        $sql = "SELECT MIN(harga_sewa)
                FROM unit
                WHERE LOWER(tipe) = LOWER(:tipe)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tipe' => $tipe
        ]);

        $harga = $stmt->fetchColumn();

        return $harga === false || $harga === null ? null : (float) $harga;
    }

    // Unit termurah untuk satu tipe kamar
    public function findCheapestByType(string $tipe): array|false
    {
        $sql = "SELECT *
                FROM unit
                WHERE LOWER(tipe) = LOWER(:tipe)
                ORDER BY harga_sewa ASC, id_unit ASC
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tipe' => $tipe
        ]);

        return $stmt->fetch();
    }

    // Mengambil statistik seluruh unit
    public function getStatistics(): array
    {
        $sql = "
            SELECT
                COUNT(*) AS total_unit,
                COALESCE(SUM(status = 'Tersedia'), 0) AS unit_tersedia,
                COALESCE(SUM(status = 'Terisi'), 0) AS unit_terisi,
                COALESCE(SUM(status = 'Perawatan'), 0) AS unit_perawatan
            FROM unit
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetch();
    }

    // Memeriksa apakah nomor unit sudah digunakan
    public function existsByNoUnit(
        string $noUnit,
        ?int $excludeId = null
    ): bool {
        $sql = "SELECT COUNT(*)
                FROM unit
                WHERE id_apartemen = 1
                AND no_unit = :no_unit";

        $params = [
            'no_unit' => $noUnit
        ];

        if ($excludeId !== null) {
            $sql .= " AND id_unit != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Menambahkan unit baru
    public function create(array $data): int
    {
        $sql = "INSERT INTO unit (
                    id_apartemen,
                    no_unit,
                    lantai,
                    tipe,
                    luas,
                    harga_sewa,
                    status
                ) VALUES (
                    1,
                    :no_unit,
                    :lantai,
                    :tipe,
                    :luas,
                    :harga_sewa,
                    'Tersedia'
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'no_unit' => $data['no_unit'],
            'lantai' => $data['lantai'],
            'tipe' => $data['tipe'],
            'luas' => $data['luas'],
            'harga_sewa' => $data['harga_sewa']
        ]);

        return (int) $this->db->lastInsertId();
    }

    // Memperbarui informasi unit
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE unit
                SET
                    no_unit = :no_unit,
                    lantai = :lantai,
                    tipe = :tipe,
                    luas = :luas,
                    harga_sewa = :harga_sewa
                WHERE id_unit = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'no_unit' => $data['no_unit'],
            'lantai' => $data['lantai'],
            'tipe' => $data['tipe'],
            'luas' => $data['luas'],
            'harga_sewa' => $data['harga_sewa'],
            'id' => $id
        ]);
    }

    // Memperbarui status unit
    public function updateStatus(int $id, string $status): bool
    {
        $allowedStatuses = [
            'Tersedia',
            'Terisi',
            'Perawatan'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Status unit tidak valid.');
        }

        $sql = "UPDATE unit
                SET status = :status
                WHERE id_unit = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'status' => $status,
            'id' => $id
        ]);
    }

    // Menghapus unit yang belum memiliki riwayat kontrak
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM unit
                WHERE id_unit = :id
                AND NOT EXISTS (
                    SELECT 1
                    FROM kontrak
                    WHERE kontrak.id_unit = unit.id_unit
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->rowCount() > 0;
    }
}
