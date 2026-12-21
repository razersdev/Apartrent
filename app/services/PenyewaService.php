
<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../Core/Database.php';
require_once __DIR__ . '/../repositories/PenyewaRepository.php';
require_once __DIR__ . '/../repositories/PenggunaRepository.php';

class PenyewaService extends BaseService
{
    private PenyewaRepository $penyewaRepository;
    private PenggunaRepository $penggunaRepository;
    private PDO $db;

    public function __construct(
        PenyewaRepository $penyewaRepository,
        ?PenggunaRepository $penggunaRepository = null
    ) {
        $this->db = Database::getConnection();

        $this->penyewaRepository = $penyewaRepository;

        $this->penggunaRepository = $penggunaRepository
            ?? new PenggunaRepository($this->db);
    }

    // Mengambil seluruh data penyewa
    public function getAllTenants(): array
    {
        return $this->penyewaRepository->findAll();
    }

    // Mengambil data penyewa berdasarkan ID
    public function getTenantById(int $id): array|false
    {
        return $this->penyewaRepository->findById($id);
    }

    // Mengambil data penyewa berdasarkan akun pengguna
    public function getTenantByUserId(int $idPengguna): array|false
    {
        return $this->penyewaRepository->findByUserId($idPengguna);
    }

    // Menghitung total penyewa
    public function getTotalPenyewa(): int
    {
        return $this->penyewaRepository->countAll();
    }

    // Membuat akun dan menghubungkannya dengan data penyewa
    public function createTenantAccount(
        int $idPenyewa,
        string $nama,
        string $email,
        string $password
    ): int {
        $nama = trim($nama);
        $email = trim($email);

        if (
            $idPenyewa <= 0 ||
            $nama === '' ||
            $email === '' ||
            $password === ''
        ) {
            throw new InvalidArgumentException(
                'Data akun tidak lengkap.'
            );
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                'Format email tidak valid.'
            );
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException(
                'Password minimal 8 karakter.'
            );
        }

        $tenant = $this->penyewaRepository->findById($idPenyewa);

        if (!$tenant) {
            throw new RuntimeException(
                'Data penyewa tidak ditemukan.'
            );
        }

        if ($tenant['id_pengguna'] !== null) {
            throw new RuntimeException(
                'Data penyewa sudah memiliki akun.'
            );
        }

        if ($this->penggunaRepository->findByEmail($email)) {
            throw new RuntimeException(
                'Email sudah terdaftar.'
            );
        }

        $this->db->beginTransaction();

        try {
            $idPengguna = $this->penggunaRepository->create([
                'nama' => $nama,
                'email' => $email,
                'kata_sandi_hash' => password_hash(
                    $password,
                    PASSWORD_DEFAULT
                ),
                'peran' => 'Penyewa'
            ]);

            $linked = $this->penyewaRepository->linkUser(
                $idPenyewa,
                $idPengguna
            );

            if (!$linked) {
                throw new RuntimeException(
                    'Gagal menghubungkan akun penyewa.'
                );
            }

            $this->db->commit();

            return $idPengguna;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
