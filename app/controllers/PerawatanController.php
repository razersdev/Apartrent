<?php

class PerawatanController
{
    public function getPageData(PDO $db): array
    {
        Auth::requireRole('Pengelola');
        $perawatanRepository = new PerawatanRepository($db);
        $perawatanService = new PerawatanService($perawatanRepository);
        $daftarPerawatan = $perawatanService->getAllMaintenanceWithDetails();
        $daftarKontrakAktif = $perawatanService->getActiveContracts();

        if (!Session::get('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }

        return compact('daftarPerawatan', 'daftarKontrakAktif');
    }

    public function handlePost(string $requestUri): void
    {
        if (
            $requestUri === '/pengelola/perawatan'
            && $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {
        
            Auth::requireRole('Pengelola');
        
            $redirectPerawatan = 'Location: ' . BASE_URL . '/pengelola/perawatan';
        
            try {
        
                // VALIDASI CSRF TOKEN
        
                $sessionToken = Session::get('csrf_token');
                $submittedToken = $_POST['csrf_token'] ?? '';
        
                if (
                    !is_string($sessionToken) ||
                    !is_string($submittedToken) ||
                    $sessionToken === '' ||
                    !hash_equals($sessionToken, $submittedToken)
                ) {
                    throw new RuntimeException(
                        'Permintaan tidak valid. Silakan coba kembali.'
                    );
                }
        
                // INISIALISASI REPOSITORY DAN SERVICE
        
                $db = Database::getConnection();
        
                $perawatanRepository = new PerawatanRepository($db);
                $perawatanService = new PerawatanService($perawatanRepository);
        
                $action = $_POST['action'] ?? '';
        
                // TAMBAH LAPORAN PERAWATAN
        
                if ($action === 'create') {
        
                    $perawatanService->createMaintenance([
                        'id_kontrak' => $_POST['id_kontrak'] ?? '',
                        'judul' => $_POST['judul'] ?? '',
                        'deskripsi' => $_POST['deskripsi'] ?? ''
                    ]);
        
                    Session::set(
                        'flash_success',
                        'Laporan perawatan berhasil ditambahkan.'
                    );
        
                }
        
                // PERBARUI STATUS PERAWATAN
        
                elseif ($action === 'update_status') {
        
                    $idPerawatan = filter_var(
                        $_POST['id_perawatan'] ?? null,
                        FILTER_VALIDATE_INT
                    );
        
                    if (!$idPerawatan || $idPerawatan < 1) {
                        throw new InvalidArgumentException(
                            'ID perawatan tidak valid.'
                        );
                    }
        
                    $perawatanService->updateMaintenanceStatus(
                        $idPerawatan,
                        $_POST['status'] ?? ''
                    );
        
                    Session::set(
                        'flash_success',
                        'Status perawatan berhasil diperbarui.'
                    );
        
                }
        
                // ACTION TIDAK DIKENAL
        
                else {
                    throw new InvalidArgumentException(
                        'Aksi manajemen perawatan tidak dikenal.'
                    );
                }
        
            } catch (Throwable $e) {
        
                error_log($e->getMessage());
        
                if (
                    $e instanceof InvalidArgumentException ||
                    $e instanceof RuntimeException
                ) {
                    $pesanError = $e->getMessage();
                } else {
                    $pesanError = 'Terjadi kesalahan saat memproses data perawatan.';
                }
        
                Session::set('flash_error', $pesanError);
            }
        
            // POST REDIRECT GET
        
            header($redirectPerawatan);
            exit;
        }
        
        // ==========================================
    }
}
