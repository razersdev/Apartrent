
<?php

require_once __DIR__ . '/BaseRepository.php';

class LogAktivitasRepository extends BaseRepository
{
    public function findAll(): array
    {
        $sql = "SELECT * FROM log_aktivitas
                ORDER BY id_log DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $sql = "SELECT * FROM log_aktivitas
                WHERE id_log = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    public function findByUserId(int $idPengguna): array
    {
        $sql = "SELECT * FROM log_aktivitas
                WHERE id_pengguna = :id_pengguna
                ORDER BY id_log DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_pengguna' => $idPengguna
        ]);

        return $stmt->fetchAll();
    }
}
