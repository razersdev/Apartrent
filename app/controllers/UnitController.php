<?php

class UnitController
{
    public function handlePost(string $requestUri): void
    {
        if (
            $requestUri === '/admin/unit'
            && $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {
        
            Auth::requireRole('Administrator');
        
            $redirectUnit = 'Location: ' . BASE_URL . '/admin/unit';
        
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
        
                    Session::set(
                        'flash_error',
                        'Permintaan tidak valid. Silakan coba kembali.'
                    );
        
                    header($redirectUnit);
                    exit;
                }
        
                // INISIALISASI SERVICE
        
                $db = Database::getConnection();
        
                $unitRepository = new UnitRepository($db);
                $unitService = new UnitService($unitRepository);
        
                $action = $_POST['action'] ?? '';
        
                // TAMBAH UNIT
        
                if ($action === 'create') {
        
                    $unitService->createUnit([
                        'no_unit' => $_POST['no_unit'] ?? '',
                        'lantai' => $_POST['lantai'] ?? '',
                        'tipe' => $_POST['tipe'] ?? '',
                        'luas' => $_POST['luas'] ?? '',
                        'harga_sewa' => $_POST['harga_sewa'] ?? ''
                    ]);
        
                    Session::set(
                        'flash_success',
                        'Unit berhasil ditambahkan.'
                    );
        
                }
        
                // EDIT UNIT
        
                elseif ($action === 'update') {
        
                    $idUnit = filter_var(
                        $_POST['id_unit'] ?? null,
                        FILTER_VALIDATE_INT
                    );
        
                    if (!$idUnit || $idUnit < 1) {
                        throw new InvalidArgumentException('ID unit tidak valid.');
                    }
        
                    $unitService->updateUnit($idUnit, [
                        'no_unit' => $_POST['no_unit'] ?? '',
                        'lantai' => $_POST['lantai'] ?? '',
                        'tipe' => $_POST['tipe'] ?? '',
                        'luas' => $_POST['luas'] ?? '',
                        'harga_sewa' => $_POST['harga_sewa'] ?? ''
                    ]);
        
                    Session::set(
                        'flash_success',
                        'Data unit berhasil diperbarui.'
                    );
        
                }
        
                // UBAH STATUS UNIT
        
                elseif ($action === 'status') {
        
                    $idUnit = filter_var(
                        $_POST['id_unit'] ?? null,
                        FILTER_VALIDATE_INT
                    );
        
                    if (!$idUnit || $idUnit < 1) {
                        throw new InvalidArgumentException('ID unit tidak valid.');
                    }
        
                    $unitService->updateUnitStatus(
                        $idUnit,
                        $_POST['status'] ?? ''
                    );
        
                    Session::set(
                        'flash_success',
                        'Status unit berhasil diperbarui.'
                    );
        
                }
        
                // HAPUS UNIT
        
                elseif ($action === 'delete') {
        
                    $idUnit = filter_var(
                        $_POST['id_unit'] ?? null,
                        FILTER_VALIDATE_INT
                    );
        
                    if (!$idUnit || $idUnit < 1) {
                        throw new InvalidArgumentException('ID unit tidak valid.');
                    }
        
                    $unitService->deleteUnit($idUnit);
        
                    Session::set(
                        'flash_success',
                        'Unit berhasil dihapus.'
                    );
        
                }
        
                // ACTION TIDAK DIKENAL
        
                else {
        
                    throw new InvalidArgumentException(
                        'Aksi manajemen unit tidak dikenal.'
                    );
                }
        
            } catch (Throwable $e) {
        
                error_log($e->getMessage());
        
                if ($e instanceof PDOException) {
        
                    $pesanError = 'Terjadi kesalahan database saat memproses unit.';
        
                } elseif (
                    $e instanceof InvalidArgumentException ||
                    $e instanceof RuntimeException
                ) {
        
                    $pesanError = $e->getMessage();
        
                } else {
        
                    $pesanError = 'Terjadi kesalahan saat memproses data unit.';
                }
        
                Session::set('flash_error', $pesanError);
            }
        
            // POST REDIRECT GET
        
            header($redirectUnit);
            exit;
        }
        
        // ==========================================
    }
}
