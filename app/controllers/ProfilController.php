
<?php

require_once __DIR__ . '/../repositories/PenggunaRepository.php';
require_once __DIR__ . '/../repositories/PenyewaRepository.php';
require_once __DIR__ . '/../Core/Auth.php';
require_once __DIR__ . '/../Core/Session.php';

class ProfilController
{
    private PDO $db;
    private PenggunaRepository $penggunaRepository;
    private PenyewaRepository $penyewaRepository;

    public function __construct(PDO $db)
    {
        $this->db = $db;

        $this->penggunaRepository = new PenggunaRepository($db);
        $this->penyewaRepository = new PenyewaRepository($db);
    }

    /**
     * Mengambil data profil penyewa.
     */
    public function getProfileData(): array
    {
        Auth::requireRole('Penyewa');

        $user = Auth::user();

        if (!$user) {
            throw new RuntimeException('Sesi pengguna tidak ditemukan.');
        }

        $idPengguna = (int) $user['id_pengguna'];

        $pengguna = $this->penggunaRepository->findById($idPengguna);
        $penyewa = $this->penyewaRepository->findByUserId($idPengguna);

        if (!$pengguna || !$penyewa) {
            throw new RuntimeException('Data profil penyewa tidak ditemukan.');
        }

        // Jangan pernah mengirim hash password ke halaman profil.
        unset($pengguna['kata_sandi_hash']);

        return array_merge($pengguna, $penyewa);
    }

    /**
     * Menangani perubahan data profil.
     */
    public function handlePost(string $requestUri): void
    {
        if (
            $requestUri !== '/penyewa/profil' ||
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        ) {
            return;
        }

        Auth::requireRole('Penyewa');

        $user = Auth::user();

        if (!$user) {
            $this->redirectWithError('Sesi pengguna tidak ditemukan.');
        }

        $idPengguna = (int) $user['id_pengguna'];

        // Validasi CSRF.
        if (!$this->validateCsrf()) {
            $this->redirectWithError(
                'Permintaan tidak valid. Silakan coba kembali.'
            );
        }

        // Ambil input.
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $noTelepon = trim((string) ($_POST['no_telepon'] ?? ''));
        $alamat = trim((string) ($_POST['alamat'] ?? ''));

        // Validasi nama.
        if (
            $nama === '' ||
            mb_strlen($nama) > 100 ||
            !preg_match("/^[\\p{L}]+(?:[ '-][\\p{L}]+)*$/u", $nama)
        ) {
            $this->redirectWithError(
                'Nama harus berisi 1–100 karakter berupa huruf, spasi, tanda hubung, atau apostrof.'
            );
        }

        // Validasi email.
        if ($email === '') {
            $this->redirectWithError('Email wajib diisi.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->redirectWithError('Format email tidak valid.');
        }

        // Validasi nomor telepon.
        if ($noTelepon === '') {
            $this->redirectWithError('Nomor telepon wajib diisi.');
        }

        if (
            !preg_match('/^[0-9+\-\s]{8,20}$/', $noTelepon) ||
            strlen(preg_replace('/\D/', '', $noTelepon)) < 8
        ) {
            $this->redirectWithError(
                'Nomor telepon harus berisi minimal 8 digit dan hanya menggunakan angka, spasi, tanda plus, atau tanda hubung.'
            );
        }

        // Validasi alamat.
        if ($alamat === '') {
            $this->redirectWithError('Alamat wajib diisi.');
        }

        try {
            // Pastikan email belum digunakan pengguna lain.
            if ($this->penggunaRepository->emailExists($email, $idPengguna)) {
                $this->redirectWithError(
                    'Email sudah digunakan oleh pengguna lain.'
                );
            }

            // Pastikan data penyewa tersedia.
            $penyewa = $this->penyewaRepository->findByUserId($idPengguna);

            if (!$penyewa) {
                throw new RuntimeException(
                    'Data penyewa tidak ditemukan.'
                );
            }

            // Mulai transaksi database.
            $this->db->beginTransaction();

            // Update tabel pengguna.
            $penggunaBerhasil = $this->penggunaRepository->update(
                $idPengguna,
                [
                    'nama' => $nama,
                    'email' => $email,
                    'peran' => 'Penyewa'
                ]
            );

            if (!$penggunaBerhasil) {
                throw new RuntimeException(
                    'Gagal memperbarui data pengguna.'
                );
            }

            // Update tabel penyewa.
            $penyewaBerhasil = $this->penyewaRepository->updateProfile(
                (int) $penyewa['id_penyewa'],
                [
                    'no_telepon' => $noTelepon,
                    'alamat' => $alamat
                ]
            );

            if (!$penyewaBerhasil) {
                throw new RuntimeException(
                    'Gagal memperbarui data penyewa.'
                );
            }

            // Simpan seluruh perubahan.
            $this->db->commit();

            // Perbarui informasi pengguna di session.
            Session::set('user_name', $nama);
            Session::set('user_email', $email);

            Session::set(
                'flash_success',
                'Profil berhasil diperbarui.'
            );

            $this->redirectToProfile();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            error_log(
                'ProfilController update profile error: ' . $e->getMessage()
            );

            $this->redirectWithError(
                'Terjadi kesalahan saat memperbarui profil.'
            );
        }
    }

    /**
     * Menangani perubahan password.
     */
    public function handlePasswordPost(string $requestUri): void
    {
        if (
            $requestUri !== '/penyewa/profil/password' ||
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'
        ) {
            return;
        }

        Auth::requireRole('Penyewa');

        $user = Auth::user();

        if (!$user) {
            $this->redirectWithError('Sesi pengguna tidak ditemukan.');
        }

        $idPengguna = (int) $user['id_pengguna'];

        // Validasi CSRF.
        if (!$this->validateCsrf()) {
            $this->redirectWithError(
                'Permintaan tidak valid. Silakan coba kembali.'
            );
        }

        // Ambil input password.
        $passwordLama = $_POST['password_lama'] ?? '';
        $passwordBaru = $_POST['password_baru'] ?? '';
        $konfirmasiPassword = $_POST['konfirmasi_password'] ?? '';

        if (
            !is_string($passwordLama) ||
            !is_string($passwordBaru) ||
            !is_string($konfirmasiPassword)
        ) {
            $this->redirectWithError('Input password tidak valid.');
        }

        if (
            $passwordLama === '' ||
            $passwordBaru === '' ||
            $konfirmasiPassword === ''
        ) {
            $this->redirectWithError(
                'Semua kolom password wajib diisi.'
            );
        }

        if (strlen($passwordBaru) < 8) {
            $this->redirectWithError(
                'Password baru minimal 8 karakter.'
            );
        }

        if ($passwordBaru !== $konfirmasiPassword) {
            $this->redirectWithError(
                'Konfirmasi password baru tidak cocok.'
            );
        }

        try {
            // Ambil data pengguna dari database.
            $pengguna = $this->penggunaRepository->findById($idPengguna);

            if (!$pengguna) {
                throw new RuntimeException(
                    'Data pengguna tidak ditemukan.'
                );
            }

            // Verifikasi password lama.
            if (
                !password_verify(
                    $passwordLama,
                    $pengguna['kata_sandi_hash']
                )
            ) {
                $this->redirectWithError(
                    'Password lama yang kamu masukkan salah.'
                );
            }

            // Hash password baru.
            $passwordHash = password_hash(
                $passwordBaru,
                PASSWORD_DEFAULT
            );

            if ($passwordHash === false) {
                throw new RuntimeException(
                    'Gagal mengenkripsi password baru.'
                );
            }

            // Simpan password baru.
            $berhasil = $this->penggunaRepository->updatePassword(
                $idPengguna,
                $passwordHash
            );

            if (!$berhasil) {
                throw new RuntimeException(
                    'Gagal memperbarui password.'
                );
            }

            Session::set(
                'flash_success',
                'Password berhasil diperbarui.'
            );

            $this->redirectToProfile();

        } catch (Throwable $e) {
            error_log(
                'ProfilController update password error: ' . $e->getMessage()
            );

            $this->redirectWithError(
                'Terjadi kesalahan saat memperbarui password.'
            );
        }
    }

    /**
     * Validasi token CSRF menggunakan token utama ApartRent.
     */
    private function validateCsrf(): bool
    {
        $sessionToken = Session::get('csrf_token');
        $submittedToken = $_POST['csrf_token'] ?? '';

        if (
            !is_string($sessionToken) ||
            !is_string($submittedToken) ||
            $sessionToken === '' ||
            $submittedToken === ''
        ) {
            return false;
        }

        return hash_equals($sessionToken, $submittedToken);
    }

    /**
     * Redirect setelah berhasil.
     */
    private function redirectToProfile(): void
    {
        header('Location: ' . BASE_URL . '/penyewa/profil');
        exit;
    }

    /**
     * Redirect dengan pesan error.
     */
    private function redirectWithError(string $message): void
    {
        Session::set('flash_error', $message);

        header('Location: ' . BASE_URL . '/penyewa/profil');
        exit;
    }
}
