<?php

class PengelolaController
{
    public function authorizeDashboard(): void
    {
        Auth::requireRole('Pengelola');
    }

    public function getDashboardData(PDO $db): array
    {
        Auth::requireRole('Pengelola');

        $unitRepository = new UnitRepository($db);

        $jumlahUnitTersedia = count($unitRepository->findAvailable());

        $jumlahPenyewa = (int) $db->query(
            "SELECT COUNT(*) FROM penyewa"
        )->fetchColumn();

        $kontrakDrafList = $db->query(
            "SELECT k.id_kontrak, k.no_kontrak, k.tgl_mulai,
                    u.no_unit, u.tipe,
                    pg.nama AS nama_penyewa
             FROM kontrak k
             JOIN unit u ON u.id_unit = k.id_unit
             JOIN penyewa py ON py.id_penyewa = k.id_penyewa
             LEFT JOIN pengguna pg ON pg.id_pengguna = py.id_pengguna
             WHERE k.status = 'Draf'
             ORDER BY k.id_kontrak DESC
             LIMIT 3"
        )->fetchAll(PDO::FETCH_ASSOC);

        $jumlahKontrakDraf = (int) $db->query(
            "SELECT COUNT(*) FROM kontrak WHERE status = 'Draf'"
        )->fetchColumn();

        $tagihanTerlambat = (int) $db->query(
            "SELECT COUNT(*) FROM tagihan
             WHERE status <> 'Lunas' AND jatuh_tempo < CURDATE()"
        )->fetchColumn();

        $tagihanBelumLunas = (int) $db->query(
            "SELECT COUNT(*) FROM tagihan WHERE status <> 'Lunas'"
        )->fetchColumn();

        $tagihanTerdekat = $db->query(
            "SELECT id_tagihan, jumlah, jatuh_tempo
             FROM tagihan
             WHERE status <> 'Lunas' AND jatuh_tempo >= CURDATE()
             ORDER BY jatuh_tempo ASC
             LIMIT 1"
        )->fetch(PDO::FETCH_ASSOC) ?: null;

        $perawatanBaru = (int) $db->query(
            "SELECT COUNT(*) FROM perawatan WHERE status = 'Baru'"
        )->fetchColumn();

        return compact(
            'jumlahUnitTersedia',
            'jumlahPenyewa',
            'kontrakDrafList',
            'jumlahKontrakDraf',
            'tagihanTerlambat',
            'tagihanBelumLunas',
            'tagihanTerdekat',
            'perawatanBaru'
        );
    }

    public function getUnitsData(PDO $db): array
    {
        Auth::requireRole('Pengelola');
        $unitRepository = new UnitRepository($db);
        $unitService = new UnitService($unitRepository);
        $daftarUnit = $unitService->getAllUnits();
        return compact('daftarUnit');
    }

    public function getTenantsData(PDO $db): array
    {
        Auth::requireRole('Pengelola');
        $penyewaRepository = new PenyewaRepository($db);
        $penyewaService = new PenyewaService($penyewaRepository);
        $daftarPenyewa = $penyewaService->getAllTenants();
        $totalPenyewa = $penyewaService->getTotalPenyewa();
        return compact('daftarPenyewa', 'totalPenyewa');
    }

    public function getReportData(PDO $db): array
    {
        Auth::requireRole('Pengelola');
        $laporanRepository = new LaporanRepository($db);
        $laporanService = new LaporanService($laporanRepository);

        $tanggalMulai = trim($_GET['tanggal_mulai'] ?? '');
        $tanggalSelesai = trim($_GET['tanggal_selesai'] ?? '');
        $tanggalMulai = $tanggalMulai !== '' ? $tanggalMulai : null;
        $tanggalSelesai = $tanggalSelesai !== '' ? $tanggalSelesai : null;

        $dataLaporan = $laporanService->getLaporan($tanggalMulai, $tanggalSelesai);
        $statistikLaporan = $dataLaporan['statistik'];
        $detailLaporan = $dataLaporan['detail'];
        return compact('tanggalMulai', 'tanggalSelesai', 'dataLaporan', 'statistikLaporan', 'detailLaporan');
    }
}
