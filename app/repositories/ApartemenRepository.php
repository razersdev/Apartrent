<?php

require_once __DIR__ . '/BaseRepository.php';

class ApartemenRepository extends BaseRepository
{
    public function findProfile(): array|false
    {
        $stmt = $this->db->query(
            "SELECT
                a.id_apartemen,
                a.nama,
                a.alamat,
                COUNT(u.id_unit) AS total_unit,
                COALESCE(SUM(u.status = 'Tersedia'), 0) AS unit_tersedia,
                COALESCE(SUM(u.status = 'Terisi'), 0) AS unit_terisi,
                COALESCE(SUM(u.status = 'Perawatan'), 0) AS unit_perawatan
             FROM apartemen a
             LEFT JOIN unit u ON u.id_apartemen = a.id_apartemen
             GROUP BY a.id_apartemen, a.nama, a.alamat
             ORDER BY a.id_apartemen ASC
             LIMIT 1"
        );

        return $stmt->fetch();
    }

    public function updateProfile(int $id, string $nama, string $alamat): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE apartemen SET nama = :nama, alamat = :alamat
             WHERE id_apartemen = :id'
        );

        $stmt->execute([
            'id' => $id,
            'nama' => $nama,
            'alamat' => $alamat,
        ]);

        return $stmt->rowCount() > 0 || $this->findById($id) !== false;
    }

    private function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT id_apartemen FROM apartemen WHERE id_apartemen = :id'
        );
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }
}
