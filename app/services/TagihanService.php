
<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../repositories/TagihanRepository.php';

class TagihanService extends BaseService
{
    private TagihanRepository $tagihanRepository;

    public function __construct(TagihanRepository $tagihanRepository)
    {
        $this->tagihanRepository = $tagihanRepository;
    }

    // Mengambil seluruh tagihan
    public function getAllBills(): array
    {
        return $this->tagihanRepository->findAll();
    }

    // Mengambil tagihan berdasarkan ID
    public function getBillById(int $id): array|false
    {
        return $this->tagihanRepository->findById($id);
    }

    // Mengambil tagihan berdasarkan kontrak
    public function getBillsByContractId(int $idKontrak): array
    {
        return $this->tagihanRepository->findByContractId($idKontrak);
    }

    // Mengambil tagihan berdasarkan penyewa
    public function getBillsByTenantId(int $idPenyewa): array
    {
        return $this->tagihanRepository->findByTenantId($idPenyewa);
    }
}
