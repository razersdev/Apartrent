<?php

class AuthController
{
    public function handleAuthentication(string $requestUri): void
    {
        $isAuthPost = in_array($requestUri, ['/login', '/masuk', '/daftar', '/register'], true)
            && $_SERVER['REQUEST_METHOD'] === 'POST';

        if ($isAuthPost && !Session::verifyCsrf($_POST['csrf_token'] ?? null)) {
            Session::set('flash_error', 'Sesi formulir sudah berakhir. Silakan coba lagi.');
            $tujuan = in_array($requestUri, ['/login', '/masuk'], true) ? '/masuk' : '/daftar';
            header('Location: ' . BASE_URL . $tujuan);
            exit;
        }

        if (
            in_array($requestUri, ['/login', '/masuk'], true)
            && $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {
        
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
        
            if ($email === '' || $password === '') {
                Session::set('flash_error', 'Email dan password wajib diisi.');

                header('Location: ' . BASE_URL . '/masuk');
                exit;
            }
        
            try {
        
                $db = Database::getConnection();
        
                $penggunaRepository = new PenggunaRepository($db);
        
                $penggunaService = new PenggunaService(
                    $penggunaRepository
                );
        
                $pengguna = $penggunaService->login(
                    $email,
                    $password
                );
        
                if ($pengguna) {
        
                    switch ($pengguna['peran']) {
        
                        case 'Administrator':
                            header(
                                'Location: ' . BASE_URL . '/dashboard/admin'
                            );
                            break;
        
                        case 'Pengelola':
                            header(
                                'Location: ' . BASE_URL . '/dashboard/pengelola'
                            );
                            break;
        
                        case 'Penyewa':
                            header(
                                'Location: ' . BASE_URL . '/dashboard/penyewa'
                            );
                            break;
        
                        default:
                            Session::destroy();
        
                            header(
                                'Location: ' . BASE_URL . '/masuk'
                            );
                            break;
                    }
        
                    exit;
                }
        
                Session::set(
                    'flash_error',
                    'Email atau password salah.'
                );

                header(
                    'Location: ' . BASE_URL . '/masuk'
                );
        
                exit;
        
            } catch (Throwable $e) {
        
                error_log($e->getMessage());
        
                http_response_code(500);
        
                echo 'Terjadi kesalahan pada proses login.';
            }
        }
        
        // ==========================================
        // PROSES REGISTRASI PENYEWA
        // ==========================================
        
        if (
            in_array($requestUri, ['/daftar', '/register'], true)
            && $_SERVER['REQUEST_METHOD'] === 'POST'
        ) {
        
            try {
        
                $db = Database::getConnection();
        
                $penggunaRepository = new PenggunaRepository($db);
                $penyewaRepository = new PenyewaRepository($db);
        
                $penggunaService = new PenggunaService(
                    $penggunaRepository,
                    $penyewaRepository,
                    $db
                );
        
                $idPengguna = $penggunaService->register([
        
                    'nama' => $_POST['nama'] ?? '',
                    'email' => $_POST['email'] ?? '',
                    'password' => $_POST['password'] ?? '',
                    'no_ktp' => $_POST['no_ktp'] ?? '',
                    'no_telepon' => $_POST['no_telepon'] ?? '',
                    'alamat' => $_POST['alamat'] ?? ''
        
                ]);
        
                if ($idPengguna) {

                    Session::set(
                        'flash_success',
                        'Registrasi berhasil. Silakan masuk dengan akun Anda.'
                    );

                    header(
                        'Location: ' . BASE_URL . '/masuk'
                    );
        
                    exit;
                }
        
                Session::set(
                    'flash_error',
                    'Registrasi gagal. Nama harus berupa huruf. Email atau nomor KTP mungkin sudah digunakan.'
                );

                header(
                    'Location: ' . BASE_URL . '/daftar'
                );
        
                exit;
        
            } catch (Throwable $e) {
        
                error_log($e->getMessage());
        
                Session::set(
                    'flash_error',
                    'Terjadi kesalahan sistem. Silakan coba kembali nanti.'
                );

                header(
                    'Location: ' . BASE_URL . '/daftar'
                );
        
                exit;
            }
        }
        
        // ==========================================
    }
}
