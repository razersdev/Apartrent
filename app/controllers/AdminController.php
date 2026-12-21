<?php

class AdminController
{
    public function getApartmentProfileData(PDO $db): array
    {
        Auth::requireRole('Administrator');

        require_once BASE_PATH . '/app/repositories/ApartemenRepository.php';

        $apartemen = (new ApartemenRepository($db))->findProfile();
        $unitStatistics = (new UnitService(new UnitRepository($db)))
            ->getUnitStatistics();

        return compact('apartemen', 'unitStatistics');
    }

    public function handleApartmentProfilePost(PDO $db, string $requestUri): void
    {
        if (
            $requestUri !== '/admin/apartemen'
            || ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST'
        ) {
            return;
        }

        Auth::requireRole('Administrator');

        $sessionToken = Session::get('csrf_token');
        $submittedToken = $_POST['csrf_token'] ?? '';
        if (
            !is_string($sessionToken)
            || !is_string($submittedToken)
            || $sessionToken === ''
            || !hash_equals($sessionToken, $submittedToken)
        ) {
            Session::set('flash_error', 'Permintaan tidak valid. Silakan coba lagi.');
            header('Location: ' . BASE_URL . '/admin/apartemen');
            exit;
        }

        $id = filter_var($_POST['id_apartemen'] ?? null, FILTER_VALIDATE_INT);
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));

        if (!$id || $id < 1 || $nama === '' || mb_strlen($nama) > 150 || $alamat === '' || mb_strlen($alamat) > 5000) {
            Session::set('flash_error', 'Nama apartemen dan alamat wajib diisi dengan format yang valid.');
            header('Location: ' . BASE_URL . '/admin/apartemen');
            exit;
        }

        try {
            require_once BASE_PATH . '/app/repositories/ApartemenRepository.php';
            $repository = new ApartemenRepository($db);
            if (!$repository->updateProfile($id, $nama, $alamat)) {
                throw new RuntimeException('Profil apartemen tidak ditemukan.');
            }

            Session::set('flash_success', 'Profil apartemen berhasil diperbarui.');
        } catch (Throwable $e) {
            error_log('AdminController apartment profile update error: ' . $e->getMessage());
            Session::set('flash_error', 'Profil apartemen gagal diperbarui. Silakan coba lagi.');
        }

        header('Location: ' . BASE_URL . '/admin/apartemen');
        exit;
    }

    public function getDashboardData(PDO $db): array
    {
        Auth::requireRole('Administrator');

        $unitRepository = new UnitRepository($db);
        $penggunaRepository = new PenggunaRepository($db);
        $penyewaRepository = new PenyewaRepository($db);
        $kontrakRepository = new KontrakRepository($db);

        $unitService = new UnitService($unitRepository);
        $penggunaService = new PenggunaService($penggunaRepository);
        $penyewaService = new PenyewaService($penyewaRepository);
        $kontrakService = new KontrakService($kontrakRepository);

        $unitStatistics = $unitService->getUnitStatistics();
        $totalPengguna = $penggunaService->getTotalPengguna();
        $totalPenyewa = $penyewaService->getTotalPenyewa();
        $totalKontrakAktif = $kontrakService->getTotalKontrakAktif();

        return compact('unitStatistics', 'totalPengguna', 'totalPenyewa', 'totalKontrakAktif');
    }

    public function getUsersData(PDO $db): array
    {
        Auth::requireRole('Administrator');
        $penggunaRepository = new PenggunaRepository($db);
        $penyewaRepository = new PenyewaRepository($db);
        $penggunaService = new PenggunaService($penggunaRepository, $penyewaRepository, $db);
        $daftarPengguna = $penggunaService->getAllPengguna();
        $totalPengguna = $penggunaService->getTotalPengguna();
        return compact('daftarPengguna', 'totalPengguna');
    }

    public function authorizeApartments(): void
    {
        Auth::requireRole('Administrator');
    }

    public function getUnitsData(PDO $db): array
    {
        Auth::requireRole('Administrator');
        $unitRepository = new UnitRepository($db);
        $unitService = new UnitService($unitRepository);
        $daftarUnit = $unitService->getAllUnits();
        $statistikUnit = $unitService->getUnitStatistics();
        return compact('daftarUnit', 'statistikUnit');
    }

    public function getReportData(PDO $db): array
    {
        Auth::requireRole('Administrator');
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
