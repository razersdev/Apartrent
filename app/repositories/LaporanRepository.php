
<?php

require_once __DIR__ . '/BaseRepository.php';

class LaporanRepository extends BaseRepository
{
    // Mengambil ringkasan statistik kontrak
    public function getContractStatistics(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    COUNT(*) AS total_kontrak,
                    COALESCE(SUM(status = 'Draf'), 0) AS kontrak_draf,
                    COALESCE(SUM(status = 'Aktif'), 0) AS kontrak_aktif,
                    COALESCE(SUM(status = 'Selesai'), 0) AS kontrak_selesai,
                    COALESCE(SUM(status = 'Dibatalkan'), 0) AS kontrak_dibatalkan
                FROM kontrak
                WHERE (:tanggal_mulai_null IS NULL
                       OR tgl_mulai >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR tgl_mulai <= :tanggal_selesai_filter)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetch() ?: [];
    }

    // Mengambil ringkasan statistik tagihan
    public function getBillingStatistics(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    COUNT(*) AS total_tagihan,
                    COALESCE(SUM(jumlah), 0) AS total_nilai_tagihan,
                    COALESCE(SUM(status = 'Lunas'), 0) AS tagihan_lunas,
                    COALESCE(SUM(status = 'Belum Dibayar'), 0) AS tagihan_belum_dibayar,
                    COALESCE(SUM(status = 'Terlambat'), 0) AS tagihan_terlambat
                FROM tagihan
                WHERE (:tanggal_mulai_null IS NULL
                       OR periode >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR periode <= :tanggal_selesai_filter)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetch() ?: [];
    }

    // Mengambil ringkasan statistik pembayaran
    public function getPaymentStatistics(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    COUNT(*) AS total_transaksi,
                    COALESCE(SUM(jumlah_bayar), 0) AS total_pemasukan,
                    COALESCE(SUM(
                        CASE WHEN metode = 'Tunai'
                        THEN jumlah_bayar ELSE 0 END
                    ), 0) AS pembayaran_tunai,
                    COALESCE(SUM(
                        CASE WHEN metode = 'Transfer'
                        THEN jumlah_bayar ELSE 0 END
                    ), 0) AS pembayaran_transfer
                FROM pembayaran
                WHERE (:tanggal_mulai_null IS NULL
                       OR tgl_bayar >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR tgl_bayar <= :tanggal_selesai_filter)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetch() ?: [];
    }

    // Mengambil ringkasan statistik perawatan
    public function getMaintenanceStatistics(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    COUNT(*) AS total_perawatan,
                    COALESCE(SUM(status = 'Baru'), 0) AS perawatan_baru,
                    COALESCE(SUM(status = 'Diproses'), 0) AS perawatan_diproses,
                    COALESCE(SUM(status = 'Selesai'), 0) AS perawatan_selesai
                FROM perawatan
                WHERE (:tanggal_mulai_null IS NULL
                       OR DATE(tgl_lapor) >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR DATE(tgl_lapor) <= :tanggal_selesai_filter)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetch() ?: [];
    }

    // Mengambil laporan detail kontrak
    public function getContractReport(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    k.id_kontrak,
                    k.no_kontrak,
                    p.nama AS nama_penyewa,
                    u.no_unit,
                    k.tgl_mulai,
                    k.tgl_selesai,
                    k.harga_sewa,
                    k.deposit,
                    k.status
                FROM kontrak k
                INNER JOIN penyewa py
                    ON py.id_penyewa = k.id_penyewa
                LEFT JOIN pengguna p
                    ON p.id_pengguna = py.id_pengguna
                INNER JOIN unit u
                    ON u.id_unit = k.id_unit
                WHERE (:tanggal_mulai_null IS NULL
                       OR k.tgl_mulai >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR k.tgl_mulai <= :tanggal_selesai_filter)
                ORDER BY k.id_kontrak DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetchAll();
    }

    // Mengambil laporan detail tagihan
    public function getBillingReport(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    t.id_tagihan,
                    k.no_kontrak,
                    p.nama AS nama_penyewa,
                    u.no_unit,
                    t.periode,
                    t.jumlah,
                    t.jatuh_tempo,
                    t.status
                FROM tagihan t
                INNER JOIN kontrak k
                    ON k.id_kontrak = t.id_kontrak
                INNER JOIN penyewa py
                    ON py.id_penyewa = k.id_penyewa
                LEFT JOIN pengguna p
                    ON p.id_pengguna = py.id_pengguna
                INNER JOIN unit u
                    ON u.id_unit = k.id_unit
                WHERE (:tanggal_mulai_null IS NULL
                       OR t.periode >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR t.periode <= :tanggal_selesai_filter)
                ORDER BY t.periode DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetchAll();
    }

    // Mengambil laporan detail pembayaran
    public function getPaymentReport(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    pb.id_pembayaran,
                    k.no_kontrak,
                    p.nama AS nama_penyewa,
                    u.no_unit,
                    pb.tgl_bayar,
                    pb.jumlah_bayar,
                    pb.metode,
                    pb.no_referensi,
                    petugas.nama AS nama_petugas
                FROM pembayaran pb
                INNER JOIN tagihan t
                    ON t.id_tagihan = pb.id_tagihan
                INNER JOIN kontrak k
                    ON k.id_kontrak = t.id_kontrak
                INNER JOIN penyewa py
                    ON py.id_penyewa = k.id_penyewa
                LEFT JOIN pengguna p
                    ON p.id_pengguna = py.id_pengguna
                INNER JOIN unit u
                    ON u.id_unit = k.id_unit
                INNER JOIN pengguna petugas
                    ON petugas.id_pengguna = pb.id_pengguna
                WHERE (:tanggal_mulai_null IS NULL
                       OR pb.tgl_bayar >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR pb.tgl_bayar <= :tanggal_selesai_filter)
                ORDER BY pb.tgl_bayar DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetchAll();
    }

    // Mengambil laporan detail perawatan
    public function getMaintenanceReport(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    pr.id_perawatan,
                    u.no_unit,
                    p.nama AS nama_penyewa,
                    pr.judul,
                    pr.deskripsi,
                    pr.status,
                    pr.tgl_lapor,
                    pr.tgl_selesai
                FROM perawatan pr
                INNER JOIN unit u
                    ON u.id_unit = pr.id_unit
                INNER JOIN penyewa py
                    ON py.id_penyewa = pr.id_penyewa
                LEFT JOIN pengguna p
                    ON p.id_pengguna = py.id_pengguna
                WHERE (:tanggal_mulai_null IS NULL
                       OR DATE(pr.tgl_lapor) >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR DATE(pr.tgl_lapor) <= :tanggal_selesai_filter)
                ORDER BY pr.tgl_lapor DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_filter' => $tanggalSelesai
        ]);

        return $stmt->fetchAll();
    }

    // Mengambil laporan aktivitas
    public function getActivityReport(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $sql = "SELECT
                    l.id_log,
                    p.nama AS nama_pengguna,
                    p.peran,
                    l.aksi,
                    l.nama_tabel,
                    l.id_data,
                    l.waktu
                FROM log_aktivitas l
                INNER JOIN pengguna p
                    ON p.id_pengguna = l.id_pengguna
                WHERE (:tanggal_mulai_null IS NULL
                       OR l.waktu >= :tanggal_mulai_filter)
                  AND (:tanggal_selesai_null IS NULL
                       OR l.waktu < DATE_ADD(
                           :tanggal_selesai_null_filter,
                           INTERVAL 1 DAY
                       ))
                ORDER BY l.waktu DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'tanggal_mulai_null' => $tanggalMulai,
            'tanggal_mulai_filter' => $tanggalMulai,
            'tanggal_selesai_null' => $tanggalSelesai,
            'tanggal_selesai_null_filter' => $tanggalSelesai
        ]);

        return $stmt->fetchAll();
    }
}
