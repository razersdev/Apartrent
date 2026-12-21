
<?php

class KontrakController
{
    public function handlePost(string $requestUri): void
    {
        if (
            $requestUri !== '/pengelola/kontrak' ||
            ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST'
        ) {
            return;
        }

        Auth::requireRole('Pengelola');

        $redirectUrl = BASE_URL . '/pengelola/kontrak';

        try {
            $sessionToken = Session::get('csrf_token');
            $submittedToken = $_POST['csrf_token'] ?? '';

            if (
                !is_string($sessionToken) ||
                !is_string($submittedToken) ||
                $sessionToken === '' ||
                !hash_equals($sessionToken, $submittedToken)
            ) {
                throw new RuntimeException(
                    'Permintaan tidak valid. Silakan muat ulang halaman.'
                );
            }

            $user = Auth::user();

            if (!$user) {
                throw new RuntimeException(
                    'Sesi pengguna tidak ditemukan.'
                );
            }

            $db = Database::getConnection();

            $repository = new KontrakRepository($db);
            $service = new KontrakService($repository);

            $aksi = $_POST['aksi'] ?? 'buat';

            // MEMBUAT KONTRAK
            if ($aksi === 'buat') {
                $service->createContract([
                    'id_penyewa' => $_POST['id_penyewa'] ?? 0,
                    'id_unit' => $_POST['id_unit'] ?? 0,
                    'id_pengguna' => (int) $user['id_pengguna'],
                    'tgl_mulai' => $_POST['tgl_mulai'] ?? '',
                    'tgl_selesai' => $_POST['tgl_selesai'] ?? '',
                    'harga_sewa' => $_POST['harga_sewa'] ?? 0,
                    'deposit' => $_POST['deposit'] ?? 0,
                ]);

                Session::set(
                    'flash_success',
                    'Kontrak berhasil dibuat dengan status Draf.'
                );

                header('Location: ' . $redirectUrl);
                exit;
            }

            // MENGAKTIFKAN KONTRAK
            if ($aksi === 'aktifkan') {
                $idKontrak = filter_var(
                    $_POST['id_kontrak'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (!$idKontrak || $idKontrak < 1) {
                    throw new InvalidArgumentException(
                        'ID kontrak tidak valid.'
                    );
                }

                if (!$service->activateContract((int) $idKontrak)) {
                    throw new RuntimeException(
                        'Kontrak gagal diaktifkan.'
                    );
                }

                Session::set(
                    'flash_success',
                    'Kontrak berhasil diaktifkan. Unit telah diperbarui dan tagihan pertama berhasil diproses.'
                );

                header('Location: ' . $redirectUrl);
                exit;
            }

            throw new InvalidArgumentException(
                'Aksi kontrak tidak dikenali.'
            );

        } catch (Throwable $e) {

            error_log('Manajemen Kontrak: ' . $e->getMessage());

            $message = (
                $e instanceof InvalidArgumentException ||
                $e instanceof RuntimeException
            )
                ? $e->getMessage()
                : 'Terjadi kesalahan saat memproses kontrak.';

            Session::set('flash_error', $message);

            header('Location: ' . $redirectUrl);
            exit;
        }
    }

    // ==========================================
    // DATA HALAMAN MANAJEMEN KONTRAK PENGELOLA
    // ==========================================

    public function getPageData(PDO $db): array
    {
        Auth::requireRole('Pengelola');

        $repository = new KontrakRepository($db);
        $service = new KontrakService($repository);

        $penyewaRepository = new PenyewaRepository($db);
        $unitRepository = new UnitRepository($db);

        $daftarPenyewa = $penyewaRepository->findAll();
        $daftarUnit = $unitRepository->findAvailable();
        $daftarKontrak = $service->getAllContracts();

        $csrfToken = Session::get('csrf_token');

        if (!is_string($csrfToken) || $csrfToken === '') {
            $csrfToken = bin2hex(random_bytes(32));
            Session::set('csrf_token', $csrfToken);
        }

        return compact(
            'daftarPenyewa',
            'daftarUnit',
            'daftarKontrak',
            'csrfToken'
        );
    }

    // ==========================================
    // DATA HALAMAN KONTRAK SAYA - PENYEWA
    // ==========================================

    public function getTenantContractsData(PDO $db): array
    {
        Auth::requireRole('Penyewa');

        // Mengambil akun yang sedang login
        $user = Auth::user();

        if (!$user) {
            throw new RuntimeException(
                'Sesi pengguna tidak ditemukan.'
            );
        }

        $idPengguna = (int) $user['id_pengguna'];

        // Mencari identitas penyewa berdasarkan akun pengguna
        $penyewaRepository = new PenyewaRepository($db);

        $dataPenyewa = $penyewaRepository->findByUserId(
            $idPengguna
        );

        if (!$dataPenyewa) {
            throw new RuntimeException(
                'Data penyewa belum terhubung dengan akun ini.'
            );
        }

        // Mengambil kontrak berdasarkan ID penyewa
        $repository = new KontrakRepository($db);
        $service = new KontrakService($repository);

        $idPenyewa = (int) $dataPenyewa['id_penyewa'];

        $daftarKontrak = $service->getContractsByTenantId(
            $idPenyewa
        );

        return compact(
            'dataPenyewa',
            'daftarKontrak'
        );
    }
}
