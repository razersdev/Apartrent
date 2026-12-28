<?php

class PenggunaController
{
    public function handlePost(string $requestUri): void
    {
        if (
            $requestUri === '/pengguna'
            && $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {
        
            Auth::requireRole('Administrator');
        
            $redirectPengguna = 'Location: ' . BASE_URL . '/pengguna';
        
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
        
                    header($redirectPengguna);
                    exit;
                }
        
                // INISIALISASI SERVICE
        
                $db = Database::getConnection();
        
                $penggunaRepository = new PenggunaRepository($db);
                $penyewaRepository = new PenyewaRepository($db);
        
                $penggunaService = new PenggunaService(
                    $penggunaRepository,
                    $penyewaRepository,
                    $db
                );
        
                $action = $_POST['action'] ?? '';
        
                // TAMBAH PENGGUNA
        
                if ($action === 'create') {
        
                    $idPengguna = $penggunaService->createPengguna([
                        'nama' => $_POST['nama'] ?? '',
                        'email' => $_POST['email'] ?? '',
                        'password' => $_POST['password'] ?? '',
                        'peran' => $_POST['peran'] ?? '',
                        'no_ktp' => $_POST['no_ktp'] ?? '',
                        'no_telepon' => $_POST['no_telepon'] ?? '',
                        'alamat' => $_POST['alamat'] ?? ''
                    ]);
        
                    if ($idPengguna) {
        
                        Session::set(
                            'flash_success',
                            'Pengguna berhasil ditambahkan.'
                        );
        
                    } else {
        
                        Session::set(
                            'flash_error',
                            'Gagal menambahkan pengguna. Periksa kembali data yang dimasukkan.'
                        );
                    }
        
                }
        
                // EDIT PENGGUNA
        
                elseif ($action === 'update') {
        
                    $idPengguna = filter_var(
                        $_POST['id_pengguna'] ?? null,
                        FILTER_VALIDATE_INT
                    );
        
                    if (!$idPengguna || $idPengguna < 1) {
        
                        Session::set(
                            'flash_error',
                            'ID pengguna tidak valid.'
                        );
        
                    } else {
        
                        $berhasil = $penggunaService->updatePengguna(
                            $idPengguna,
                            [
                                'nama' => $_POST['nama'] ?? '',
                                'email' => $_POST['email'] ?? '',
                                'password' => $_POST['password'] ?? ''
                            ]
                        );
        
                        if ($berhasil) {
        
                            Session::set(
                                'flash_success',
                                'Data pengguna berhasil diperbarui.'
                            );
        
                        } else {
        
                            Session::set(
                                'flash_error',
                                'Gagal memperbarui pengguna. Periksa kembali data dan password.'
                            );
                        }
                    }
        
                }
        
                // UBAH STATUS PENGGUNA
        
                elseif ($action === 'status') {
        
                    $idPengguna = filter_var(
                        $_POST['id_pengguna'] ?? null,
                        FILTER_VALIDATE_INT
                    );
        
                    $status = filter_var(
                        $_POST['aktif'] ?? null,
                        FILTER_VALIDATE_INT
                    );
        
                    $currentUser = Auth::user();
        
                    if (
                        !$idPengguna ||
                        $idPengguna < 1 ||
                        $status === false ||
                        !$currentUser
                    ) {
        
                        Session::set(
                            'flash_error',
                            'Data perubahan status tidak valid.'
                        );
        
                    } else {
        
                        $berhasil = $penggunaService->updateStatusPengguna(
                            $idPengguna,
                            $status,
                            (int) $currentUser['id_pengguna']
                        );
        
                        if ($berhasil) {
        
                            Session::set(
                                'flash_success',
                                'Status akun pengguna berhasil diperbarui.'
                            );
        
                        } else {
        
                            Session::set(
                                'flash_error',
                                'Status akun gagal diperbarui. Akun sendiri tidak dapat dinonaktifkan.'
                            );
                        }
                    }
        
                }
        
                // ACTION TIDAK DIKENAL
        
                else {
        
                    Session::set(
                        'flash_error',
                        'Aksi yang diminta tidak dikenal.'
                    );
                }
        
            } catch (Throwable $e) {
        
                error_log($e->getMessage());
        
                Session::set(
                    'flash_error',
                    'Terjadi kesalahan saat memproses data pengguna.'
                );
            }
        
            // POST REDIRECT GET
        
            header($redirectPengguna);
            exit;
        }
        
        // ==========================================
    }
}
