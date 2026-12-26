
<?php

require_once __DIR__ . '/BaseRepository.php';

class KontrakRepository extends BaseRepository
{
    // Mengambil semua data kontrak
    public function findAll(): array
    {
        $sql = "SELECT * FROM kontrak ORDER BY id_kontrak DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mencari kontrak berdasarkan ID
    public function findById(int $id): array|false
    {
        $sql = "SELECT * FROM kontrak
                WHERE id_kontrak = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Mengambil kontrak berdasarkan ID penyewa
    public function findByTenantId(int $idPenyewa): array
    {
        $sql = "SELECT * FROM kontrak
                WHERE id_penyewa = :id_penyewa
                ORDER BY id_kontrak DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id_penyewa' => $idPenyewa]);

        return $stmt->fetchAll();
    }

    // Menghitung seluruh kontrak aktif
    public function countActive(): int
    {
        $sql = "SELECT COUNT(*) FROM kontrak
                WHERE status = 'Aktif'";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    // Mengambil pengajuan sewa yang masih menunggu persetujuan penyewa
    public function findPendingByTenantId(int $idPenyewa): array
    {
        $sql = "SELECT
                    k.id_kontrak,
                    k.no_kontrak,
                    k.id_unit,
                    k.tgl_mulai,
                    k.tgl_selesai,
                    k.harga_sewa,
                    k.deposit,
                    k.status,
                    u.no_unit,
                    u.tipe
                FROM kontrak k
                INNER JOIN unit u
                    ON k.id_unit = u.id_unit
                WHERE k.id_penyewa = :id_penyewa
                  AND k.status = 'Draf'
                  AND NOT EXISTS (
                      SELECT 1
                      FROM tagihan t
                      WHERE t.id_kontrak = k.id_kontrak
                  )
                ORDER BY k.id_kontrak DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id_penyewa' => $idPenyewa
        ]);

        return $stmt->fetchAll();
    }

    // Membuat kontrak baru dengan status Draf
    public function create(array $data): int
    {
        try {
            $this->db->beginTransaction();

            // Kunci dan periksa unit
            $sql = "SELECT status FROM unit
                    WHERE id_unit = :id_unit
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_unit' => $data['id_unit']
            ]);

            $unit = $stmt->fetch();

            if (!$unit || $unit['status'] !== 'Tersedia') {
                throw new RuntimeException(
                    'Unit tidak tersedia.'
                );
            }

            // Tolak pengajuan ganda (aman karena baris unit sudah dikunci)
            $stmt = $this->db->prepare(
                "SELECT COUNT(*) FROM kontrak
                 WHERE id_unit = :id_unit AND status = 'Draf'"
            );
            $stmt->execute(['id_unit' => $data['id_unit']]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Unit ini sudah memiliki pengajuan yang menunggu persetujuan.'
                );
            }

            // Pastikan penyewa tersedia
            $sql = "SELECT id_penyewa
                    FROM penyewa
                    WHERE id_penyewa = :id_penyewa";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_penyewa' => $data['id_penyewa']
            ]);

            if (!$stmt->fetch()) {
                throw new RuntimeException(
                    'Data penyewa tidak ditemukan.'
                );
            }

            // Nomor kontrak unik
            $tahun = date('Y');
            $noKontrak = 'KTR-' . $tahun . '-' .
                strtoupper(bin2hex(random_bytes(4)));

            // Simpan kontrak
            $sql = "INSERT INTO kontrak (
                        no_kontrak,
                        id_penyewa,
                        id_unit,
                        id_pengguna,
                        tgl_mulai,
                        tgl_selesai,
                        harga_sewa,
                        deposit,
                        status
                    ) VALUES (
                        :no_kontrak,
                        :id_penyewa,
                        :id_unit,
                        :id_pengguna,
                        :tgl_mulai,
                        :tgl_selesai,
                        :harga_sewa,
                        :deposit,
                        'Draf'
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'no_kontrak' => $noKontrak,
                'id_penyewa' => $data['id_penyewa'],
                'id_unit' => $data['id_unit'],
                'id_pengguna' => $data['id_pengguna'],
                'tgl_mulai' => $data['tgl_mulai'],
                'tgl_selesai' => $data['tgl_selesai'],
                'harga_sewa' => $data['harga_sewa'],
                'deposit' => $data['deposit']
            ]);

            $idKontrak = (int) $this->db->lastInsertId();

            $this->db->commit();

            return $idKontrak;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Mengaktifkan kontrak dan membuat tagihan pertama
    public function activateAndCreateFirstBill(int $idKontrak): bool
    {
        try {
            $this->db->beginTransaction();

            // Ambil kontrak
            $sql = "SELECT * FROM kontrak
                    WHERE id_kontrak = :id
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $idKontrak]);

            $kontrak = $stmt->fetch();

            if (!$kontrak) {
                throw new RuntimeException(
                    'Kontrak tidak ditemukan.'
                );
            }

            if ($kontrak['status'] !== 'Draf') {
                throw new RuntimeException(
                    'Hanya kontrak Draf yang dapat diaktifkan.'
                );
            }

            // Periksa unit
            $sql = "SELECT status FROM unit
                    WHERE id_unit = :id_unit
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_unit' => $kontrak['id_unit']
            ]);

            $unit = $stmt->fetch();

            if (!$unit || $unit['status'] !== 'Tersedia') {
                throw new RuntimeException(
                    'Unit sudah tidak tersedia.'
                );
            }

            // Pastikan belum ada tagihan
            $sql = "SELECT COUNT(*) FROM tagihan
                    WHERE id_kontrak = :id_kontrak";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_kontrak' => $idKontrak
            ]);

            if ((int) $stmt->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Kontrak ini sudah memiliki tagihan.'
                );
            }

            // Aktifkan kontrak
            $sql = "UPDATE kontrak
                    SET status = 'Aktif'
                    WHERE id_kontrak = :id";

            $stmt = $this->db->prepare($sql);
            $stmt->execute(['id' => $idKontrak]);

            // Ubah status unit
            $sql = "UPDATE unit
                    SET status = 'Terisi'
                    WHERE id_unit = :id_unit";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                'id_unit' => $kontrak['id_unit']
            ]);

            // Buat tagihan pertama
            $sql = "INSERT INTO tagihan (
                        id_kontrak,
                        periode,
                        jumlah,
                        jatuh_tempo,
                        status
                    ) VALUES (
                        :id_kontrak,
                        :periode,
                        :jumlah,
                        DATE_ADD(:jatuh_tempo, INTERVAL 7 DAY),
                        'Belum Dibayar'
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_kontrak' => $idKontrak,
                'periode' => $kontrak['tgl_mulai'],
                'jumlah' => $kontrak['harga_sewa'],
                'jatuh_tempo' => $kontrak['tgl_mulai']
            ]);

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
