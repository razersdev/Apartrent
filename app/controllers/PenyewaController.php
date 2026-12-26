<?php

class PenyewaController
{
    public function getDashboardData(PDO $db): array
    {
        Auth::requireRole('Penyewa');

        $user = Auth::user();

        $penyewaRepository = new PenyewaRepository($db);
        $kontrakRepository = new KontrakRepository($db);
        $tagihanRepository = new TagihanRepository($db);
        $perawatanRepository = new PerawatanRepository($db);
        $unitRepository = new UnitRepository($db);

        $penyewaService = new PenyewaService($penyewaRepository);
        $kontrakService = new KontrakService($kontrakRepository);
        $tagihanService = new TagihanService($tagihanRepository);
        $perawatanService = new PerawatanService($perawatanRepository);
        $unitService = new UnitService($unitRepository);

        $penyewa = $penyewaService->getTenantByUserId(
            (int) $user['id_pengguna']
        );

        if (!$penyewa) {
            http_response_code(404);
            exit('Data penyewa tidak ditemukan.');
        }

        $idPenyewa = (int) $penyewa['id_penyewa'];

        $kontrakList = $kontrakService->getContractsByTenantId($idPenyewa);
        $kontrakAktif = array_values(array_filter(
            $kontrakList,
            fn($kontrak) => $kontrak['status'] === 'Aktif'
        ));
        $totalKontrakAktif = count($kontrakAktif);

        $unitAktif = null;
        if (!empty($kontrakAktif)) {
            $unitAktif = $unitService->getUnitById(
                (int) $kontrakAktif[0]['id_unit']
            );
        }

        $tagihanList = $tagihanService->getBillsByTenantId($idPenyewa);
        $totalTagihanBelumLunas = count(array_filter(
            $tagihanList,
            fn($tagihan) => $tagihan['status'] !== 'Lunas'
        ));

        $perawatanList = $perawatanService->getMaintenanceByTenantId($idPenyewa);
        $totalPerawatan = count($perawatanList);

        $pengajuan = $_SESSION['pengajuan_sementara'] ?? null;
        if (
            $pengajuan &&
            (int) ($pengajuan['id_penyewa'] ?? 0) !== $idPenyewa
        ) {
            $pengajuan = null;
        }

        $pageTitle = 'Dashboard Penyewa - ApartRent';
        $namaPenyewa = htmlspecialchars(
            $user['nama'] ?? 'Penyewa',
            ENT_QUOTES,
            'UTF-8'
        );

        $formatRupiah = function ($jumlah) {
            return 'Rp ' . number_format((float) $jumlah, 0, ',', '.');
        };

        $formatTanggal = function ($tanggal) {
            if (empty($tanggal)) {
                return '-';
            }
            return date('d-m-Y', strtotime($tanggal));
        };

        return compact(
            'user',
            'penyewa',
            'idPenyewa',
            'kontrakList',
            'kontrakAktif',
            'totalKontrakAktif',
            'unitAktif',
            'tagihanList',
            'totalTagihanBelumLunas',
            'perawatanList',
            'totalPerawatan',
            'pengajuan',
            'pageTitle',
            'namaPenyewa',
            'formatRupiah',
            'formatTanggal'
        );
    }

    public function getRentalFormData(PDO $db, string $requestUri): array
    {
        $isTenantView = ($requestUri === '/penyewa/penyewaan');
        Auth::requireRole('Penyewa');

        $penyewaRepository = new PenyewaRepository($db);
        $unitRepository = new UnitRepository($db);

        $user = Auth::user();
        $profilPenyewa = $penyewaRepository->findByUserId(
            (int) $user['id_pengguna']
        );

        $pageTitle = 'Form Penyewaan - ApartRent';
        $error = '';
        $backUrl = $isTenantView
            ? BASE_URL . '/penyewa/unit'
            : BASE_URL . '/unit';
        $loadRentalCss = true;
        $unitTersedia = $unitRepository->findAvailable();

        $nama = $user['nama'];
        $email = $user['email'];
        $ktp = $profilPenyewa['no_ktp'] ?? '';
        $telepon = $profilPenyewa['no_telepon'] ?? '';
        $alamat = $profilPenyewa['alamat'] ?? '';

        if (!$profilPenyewa) {
            $error = 'Profil penyewa belum ditemukan. Silakan hubungi pengelola.';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $user['nama'];
            $email = $user['email'];
            $ktp = $profilPenyewa['no_ktp'] ?? '';
            $telepon = $profilPenyewa['no_telepon'] ?? '';
            $alamat = $profilPenyewa['alamat'] ?? '';

            $unitId = filter_input(INPUT_POST, 'unit', FILTER_VALIDATE_INT);
            $tipe = trim($_POST['tipe'] ?? '');
            $tanggalMulai = trim($_POST['tanggal_mulai'] ?? '');
            $tanggalSelesai = trim($_POST['tanggal_selesai'] ?? '');
            $depositInput = trim($_POST['deposit'] ?? '');
            $deposit = str_replace('.', '', $depositInput);

            $unitTerpilih = $unitId
                ? $unitRepository->findById((int) $unitId)
                : false;

            if (!Session::verifyCsrf($_POST['csrf_token'] ?? null)) {
                $error = 'Sesi formulir sudah berakhir. Silakan kirim ulang.';
            } elseif (!$profilPenyewa) {
                $error = 'Profil penyewa belum ditemukan. Silakan hubungi pengelola.';
            } elseif ($ktp === '' || $telepon === '' || $alamat === '') {
                $error = 'Data identitas penyewa belum lengkap. Silakan lengkapi profil Anda.';
            } elseif (
                !$unitId ||
                !$unitTerpilih ||
                $unitTerpilih['status'] !== 'Tersedia'
            ) {
                $error = 'Unit tidak tersedia atau sudah dipilih penyewa lain. Silakan pilih unit lain.';
            } elseif ($tipe !== $unitTerpilih['tipe']) {
                $error = 'Tipe kamar tidak sesuai dengan unit yang dipilih.';
            } elseif ($tanggalMulai === '' || $tanggalSelesai === '' || $depositInput === '') {
                $error = 'Semua kolom detail penyewaan wajib diisi.';
            } elseif (
                strtotime($tanggalMulai) === false ||
                strtotime($tanggalSelesai) === false ||
                strtotime($tanggalSelesai) <= strtotime($tanggalMulai)
            ) {
                $error = 'Tanggal selesai harus setelah tanggal mulai.';
            } elseif (!preg_match('/^[0-9]+$/', $deposit)) {
                $error = 'Format deposit tidak valid.';
            } elseif (!is_numeric($deposit) || !is_finite((float) $deposit)) {
                $error = 'Nominal deposit tidak valid.';
            } elseif ((float) $deposit < 500000) {
                $error = 'Minimal deposit adalah Rp500.000.';
            } elseif ((float) $deposit > 999999999999999) {
                $error = 'Nominal deposit terlalu besar.';
            } else {
                // Simpan pengajuan secara permanen sebagai kontrak Draf.
                // id_pengguna diisi dengan akun Penyewa yang mengirim pengajuan.
                // Kontrak belum aktif dan belum membuat tagihan sampai disetujui Pengelola.
                $db = Database::getConnection();
                $kontrakRepository = new KontrakRepository($db);
                $kontrakService = new KontrakService($kontrakRepository);

                try {
                    $idKontrak = $kontrakService->createContract([
                        'id_penyewa' => (int) $profilPenyewa['id_penyewa'],
                        'id_unit' => (int) $unitTerpilih['id_unit'],
                        'id_pengguna' => (int) $user['id_pengguna'],
                        'tgl_mulai' => $tanggalMulai,
                        'tgl_selesai' => $tanggalSelesai,
                        'harga_sewa' => (float) $unitTerpilih['harga_sewa'],
                        'deposit' => (float) $deposit,
                    ]);
                } catch (PDOException $e) {
                    throw $e;
                } catch (RuntimeException $e) {
                    $error = $e->getMessage();
                    $idKontrak = 0;
                }

                if ($idKontrak > 0) {
                    $kontrakTersimpan = $kontrakService->getContractById($idKontrak);
                    if (!$kontrakTersimpan) {
                        throw new RuntimeException('Pengajuan berhasil disimpan tetapi datanya gagal dibaca kembali.');
                    }

                    // Pertahankan data session agar halaman konfirmasi yang sudah ada tetap berfungsi.
                    $_SESSION['pengajuan_sementara'] = [
                        'nomor' => $kontrakTersimpan['no_kontrak'],
                        'id_kontrak' => $idKontrak,
                        'id_pengguna' => (int) $user['id_pengguna'],
                        'id_penyewa' => (int) $profilPenyewa['id_penyewa'],
                        'nama' => $nama,
                        'ktp' => $ktp,
                        'email' => $email,
                        'telepon' => $telepon,
                        'alamat' => $alamat,
                        'id_unit' => (int) $unitTerpilih['id_unit'],
                        'unit' => $unitTerpilih['no_unit'],
                        'tipe' => $unitTerpilih['tipe'],
                        'tanggal_mulai' => $tanggalMulai,
                        'tanggal_selesai' => $tanggalSelesai,
                        'deposit' => $deposit,
                        'tanggal_pengajuan' => date('d-m-Y'),
                        'status' => 'Menunggu Persetujuan'
                    ];

                    $successUrl = $isTenantView
                        ? BASE_URL . '/penyewa/pengajuan-berhasil'
                        : BASE_URL . '/pengajuan-berhasil';

                    header('Location: ' . $successUrl, true, 303);
                    exit;
                }
            }
        }

        $daftarTipe = [];
        foreach ($unitTersedia as $unit) {
            if (!in_array($unit['tipe'], $daftarTipe, true)) {
                $daftarTipe[] = $unit['tipe'];
            }
        }

        return compact(
            'isTenantView',
            'user',
            'profilPenyewa',
            'pageTitle',
            'error',
            'backUrl',
            'loadRentalCss',
            'unitTersedia',
            'nama',
            'email',
            'ktp',
            'telepon',
            'alamat',
            'daftarTipe'
        );
    }
}
