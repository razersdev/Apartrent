
<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../repositories/PenggunaRepository.php';
require_once __DIR__ . '/../repositories/PenyewaRepository.php';
require_once __DIR__ . '/../Core/Session.php';

class PenggunaService extends BaseService
{
    private PenggunaRepository $penggunaRepository;
    private ?PenyewaRepository $penyewaRepository;
    private ?PDO $db;

    public function __construct(
        PenggunaRepository $penggunaRepository,
        ?PenyewaRepository $penyewaRepository = null,
        ?PDO $db = null
    ) {
        $this->penggunaRepository = $penggunaRepository;
        $this->penyewaRepository = $penyewaRepository;
        $this->db = $db;
    }

    // ==========================================
    // MENCARI PENGGUNA BERDASARKAN EMAIL
    // ==========================================

    public function getByEmail(string $email): array|false
    {
        return $this->penggunaRepository->findByEmail($email);
    }

    // ==========================================
    // MENGHITUNG TOTAL PENGGUNA
    // ==========================================

    public function getTotalPengguna(): int
    {
        return $this->penggunaRepository->countAll();
    }

    // ==========================================
    // MENGAMBIL SELURUH DATA PENGGUNA
    // ==========================================

    public function getAllPengguna(): array
    {
        return $this->penggunaRepository->findAll();
    }

    // ==========================================
    // PROSES LOGIN
    // ==========================================

    public function login(string $email, string $password): array|false
    {
        $email = strtolower(trim($email));

        $pengguna = $this->penggunaRepository->findByEmail($email);

        // Pemeriksaan akun
        if (!$pengguna) {
            return false;
        }

        // Pemeriksaan status akun
        if (!(bool) $pengguna['aktif']) {
            return false;
        }

        // Pemeriksaan password
        $passwordCocok = password_verify(
            $password,
            $pengguna['kata_sandi_hash']
        );

        if (!$passwordCocok) {
            return false;
        }

        // Hapus hash password dari data session
        unset($pengguna['kata_sandi_hash']);

        // Regenerasi session
        Session::regenerate();

        // Simpan informasi pengguna
        Session::set('user_id', $pengguna['id_pengguna']);
        Session::set('user_name', $pengguna['nama']);
        Session::set('user_email', $pengguna['email']);
        Session::set('user_role', $pengguna['peran']);

        return $pengguna;
    }

    // ==========================================
    // PROSES REGISTRASI PENYEWA
    // ==========================================

    public function register(array $data): int|false
    {
        if (!$this->penyewaRepository || !$this->db) {
            throw new RuntimeException(
                'Repository penyewa atau koneksi database belum diberikan.'
            );
        }

        $nama = trim($data['nama'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $noKtp = preg_replace('/\D/', '', $data['no_ktp'] ?? '');
        $noTelepon = preg_replace('/\D/', '', $data['no_telepon'] ?? '');
        $alamat = trim($data['alamat'] ?? '');

        // Validasi data wajib
        if (
            $nama === '' ||
            $email === '' ||
            $password === '' ||
            $noKtp === '' ||
            $noTelepon === '' ||
            $alamat === ''
        ) {
            return false;
        }

        // Validasi panjang nama
        if (strlen($nama) > 100) {
            return false;
        }

        // Validasi nama harus berupa huruf/teks
        if (!preg_match("/^[\p{L}\p{M}][\p{L}\p{M}' .-]*$/u", $nama)) {
            return false;
        }

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Validasi password
        if (strlen($password) < 8) {
            return false;
        }

        // Validasi KTP 16 digit
        if (!preg_match('/^\d{16}$/', $noKtp)) {
            return false;
        }

        // Validasi nomor telepon 10-15 digit
        if (!preg_match('/^\d{10,15}$/', $noTelepon)) {
            return false;
        }

        // Cek email sudah terdaftar
        if ($this->penggunaRepository->findByEmail($email)) {
            return false;
        }

        $this->db->beginTransaction();

        try {

            // 1. Membuat akun pengguna
            $idPengguna = $this->penggunaRepository->create([
                'nama' => $nama,
                'email' => $email,
                'kata_sandi_hash' => password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),
                'peran' => 'Penyewa'
            ]);

            // 2. Membuat data penyewa
            $this->penyewaRepository->create([
                'id_pengguna' => $idPengguna,
                'no_ktp' => $noKtp,
                'no_telepon' => $noTelepon,
                'alamat' => $alamat
            ]);

            // 3. Commit transaksi
            $this->db->commit();

            return $idPengguna;

        } catch (PDOException $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            if ($e->getCode() === '23000') {
                return false;
            }

            throw $e;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // ==========================================
    // MEMBUAT AKUN MELALUI ADMINISTRATOR
    // ==========================================

    public function createPengguna(array $data): int|false
    {
        $nama = trim($data['nama'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';
        $peran = $data['peran'] ?? '';

        // Validasi data wajib
        if (
            $nama === '' ||
            $email === '' ||
            $password === '' ||
            $peran === ''
        ) {
            return false;
        }

        // Validasi nama
        if (strlen($nama) > 100) {
            return false;
        }

        // Validasi email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        // Validasi password
        if (strlen($password) < 8) {
            return false;
        }

        // Validasi role
        $peranValid = [
            'Administrator',
            'Pengelola',
            'Penyewa'
        ];

        if (!in_array($peran, $peranValid, true)) {
            return false;
        }

        // Cek email duplikat
        if ($this->penggunaRepository->emailExists($email)) {
            return false;
        }

        // Data tambahan khusus Penyewa
        $noKtp = '';
        $noTelepon = '';
        $alamat = '';

        if ($peran === 'Penyewa') {

            $noKtp = preg_replace(
                '/\D/',
                '',
                $data['no_ktp'] ?? ''
            );

            $noTelepon = preg_replace(
                '/\D/',
                '',
                $data['no_telepon'] ?? ''
            );

            $alamat = trim($data['alamat'] ?? '');

            if (
                !preg_match('/^\d{16}$/', $noKtp) ||
                !preg_match('/^\d{10,15}$/', $noTelepon) ||
                $alamat === ''
            ) {
                return false;
            }

            if (!$this->penyewaRepository || !$this->db) {
                throw new RuntimeException(
                    'Repository penyewa atau koneksi database belum diberikan.'
                );
            }
        }

        try {

            // Transaksi khusus akun Penyewa
            if ($peran === 'Penyewa') {
                $this->db->beginTransaction();
            }

            // 1. Membuat akun pengguna
            $idPengguna = $this->penggunaRepository->create([
                'nama' => $nama,
                'email' => $email,
                'kata_sandi_hash' => password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),
                'peran' => $peran
            ]);

            // 2. Membuat profil Penyewa
            if ($peran === 'Penyewa') {

                $this->penyewaRepository->create([
                    'id_pengguna' => $idPengguna,
                    'no_ktp' => $noKtp,
                    'no_telepon' => $noTelepon,
                    'alamat' => $alamat
                ]);

                // 3. Commit transaksi
                $this->db->commit();
            }

            return $idPengguna;

        } catch (Throwable $e) {

            if (
                $this->db &&
                $this->db->inTransaction()
            ) {
                $this->db->rollBack();
            }

            if (
                $e instanceof PDOException &&
                $e->getCode() === '23000'
            ) {
                return false;
            }

            throw $e;
        }
    }

    // ==========================================
    // MEMPERBARUI DATA PENGGUNA
    // ==========================================

    public function updatePengguna(int $id, array $data): bool
    {
        $pengguna = $this->penggunaRepository->findById($id);

        if (!$pengguna) {
            return false;
        }

        $nama = trim($data['nama'] ?? '');
        $email = strtolower(trim($data['email'] ?? ''));
        $password = $data['password'] ?? '';

        // Validasi nama dan email
        if (
            $nama === '' ||
            strlen($nama) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return false;
        }

        // Validasi password opsional sebelum update
        if (
            $password !== '' &&
            strlen($password) < 8
        ) {
            return false;
        }

        // Cek email duplikat
        if ($this->penggunaRepository->emailExists($email, $id)) {
            return false;
        }

        // Memperbarui data dasar
        $berhasil = $this->penggunaRepository->update($id, [
            'nama' => $nama,
            'email' => $email,
            'peran' => $pengguna['peran']
        ]);

        if (!$berhasil) {
            return false;
        }

        // Password opsional
        if ($password !== '') {

            return $this->penggunaRepository->updatePassword(
                $id,
                password_hash($password, PASSWORD_DEFAULT)
            );
        }

        return true;
    }

    // ==========================================
    // MENGUBAH STATUS AKUN PENGGUNA
    // ==========================================

    public function updateStatusPengguna(
        int $id,
        int $status,
        int $currentUserId
    ): bool {

        // Status hanya boleh 0 atau 1
        if (!in_array($status, [0, 1], true)) {
            return false;
        }

        // Tidak boleh menonaktifkan akun sendiri
        if ($id === $currentUserId && $status === 0) {
            return false;
        }

        // Periksa keberadaan pengguna
        $pengguna = $this->penggunaRepository->findById($id);

        if (!$pengguna) {
            return false;
        }

        return $this->penggunaRepository->updateStatus(
            $id,
            $status
        );
    }
}
