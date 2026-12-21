
<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../repositories/PerawatanRepository.php';

class PerawatanService extends BaseService
{
    private PerawatanRepository $perawatanRepository;

    public function __construct(PerawatanRepository $perawatanRepository)
    {
        $this->perawatanRepository = $perawatanRepository;
    }

    /**
     * Mengambil seluruh data perawatan.
     */
    public function getAllMaintenance(): array
    {
        return $this->perawatanRepository->findAll();
    }

    /**
     * Mengambil seluruh data perawatan beserta detail.
     */
    public function getAllMaintenanceWithDetails(): array
    {
        return $this->perawatanRepository->findAllWithDetails();
    }

    /**
     * Mengambil daftar kontrak aktif untuk form perawatan.
     */
    public function getActiveContracts(): array
    {
        return $this->perawatanRepository->findActiveContracts();
    }

    /**
     * Mengambil perawatan berdasarkan ID.
     */
    public function getMaintenanceById(int $id): array|false
    {
        if ($id < 1) {
            throw new InvalidArgumentException(
                'ID perawatan tidak valid.'
            );
        }

        return $this->perawatanRepository->findById($id);
    }

    /**
     * Mengambil perawatan berdasarkan penyewa.
     */
    public function getMaintenanceByTenantId(int $idPenyewa): array
    {
        if ($idPenyewa < 1) {
            throw new InvalidArgumentException(
                'ID penyewa tidak valid.'
            );
        }

        return $this->perawatanRepository->findByTenantId($idPenyewa);
    }

    /**
     * Membuat laporan perawatan berdasarkan kontrak aktif.
     */
    public function createMaintenance(array $data): int
    {
        $idKontrak = filter_var(
            $data['id_kontrak'] ?? null,
            FILTER_VALIDATE_INT
        );

        $judul = trim($data['judul'] ?? '');
        $deskripsi = trim($data['deskripsi'] ?? '');

        if (!$idKontrak || $idKontrak < 1) {
            throw new InvalidArgumentException(
                'Kontrak harus dipilih.'
            );
        }

        if ($judul === '' || strlen($judul) > 150) {
            throw new InvalidArgumentException(
                'Judul wajib diisi dan maksimal 150 karakter.'
            );
        }

        if ($deskripsi === '') {
            throw new InvalidArgumentException(
                'Deskripsi perawatan wajib diisi.'
            );
        }

        return $this->perawatanRepository->createFromContract(
            $idKontrak,
            $judul,
            $deskripsi
        );
    }

    /**
     * Mengubah status perawatan.
     */
    public function updateMaintenanceStatus(
        int $id,
        string $status
    ): bool {
        if ($id < 1) {
            throw new InvalidArgumentException(
                'ID perawatan tidak valid.'
            );
        }

        $statusDiizinkan = [
            'Baru',
            'Diproses',
            'Selesai'
        ];

        if (!in_array($status, $statusDiizinkan, true)) {
            throw new InvalidArgumentException(
                'Status perawatan tidak valid.'
            );
        }

        $perawatan = $this->perawatanRepository->findById($id);

        if (!$perawatan) {
            throw new RuntimeException(
                'Data perawatan tidak ditemukan.'
            );
        }

        return $this->perawatanRepository->updateStatus(
            $id,
            $status
        );
    }
}
