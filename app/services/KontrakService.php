
<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../repositories/KontrakRepository.php';

class KontrakService extends BaseService
{
    private KontrakRepository $kontrakRepository;

    public function __construct(KontrakRepository $kontrakRepository)
    {
        $this->kontrakRepository = $kontrakRepository;
    }

    public function getAllContracts(): array
    {
        return $this->kontrakRepository->findAll();
    }

    public function getContractById(int $id): array|false
    {
        return $this->kontrakRepository->findById($id);
    }

    public function getContractsByTenantId(int $idPenyewa): array
    {
        return $this->kontrakRepository->findByTenantId($idPenyewa);
    }

    public function getTotalKontrakAktif(): int
    {
        return $this->kontrakRepository->countActive();
    }

    // Membuat kontrak Draf
    public function createContract(array $data): int
    {
        $idPenyewa = (int) ($data['id_penyewa'] ?? 0);
        $idUnit = (int) ($data['id_unit'] ?? 0);
        $idPengguna = (int) ($data['id_pengguna'] ?? 0);

        $hargaSewa = (float) ($data['harga_sewa'] ?? 0);
        $deposit = (float) ($data['deposit'] ?? 0);

        $tglMulai = $data['tgl_mulai'] ?? '';
        $tglSelesai = $data['tgl_selesai'] ?? '';

        if ($idPenyewa <= 0 || $idUnit <= 0 || $idPengguna <= 0) {
            throw new InvalidArgumentException(
                'Penyewa, unit, dan pengelola wajib dipilih.'
            );
        }

        if ($hargaSewa <= 0 || $deposit < 0) {
            throw new InvalidArgumentException(
                'Harga sewa atau deposit tidak valid.'
            );
        }

        $mulai = DateTime::createFromFormat('!Y-m-d', $tglMulai);
        $selesai = DateTime::createFromFormat('!Y-m-d', $tglSelesai);

        if (
            !$mulai ||
            !$selesai ||
            $mulai->format('Y-m-d') !== $tglMulai ||
            $selesai->format('Y-m-d') !== $tglSelesai ||
            $selesai <= $mulai
        ) {
            throw new InvalidArgumentException(
                'Tanggal kontrak tidak valid.'
            );
        }

        return $this->kontrakRepository->create([
            'id_penyewa' => $idPenyewa,
            'id_unit' => $idUnit,
            'id_pengguna' => $idPengguna,
            'tgl_mulai' => $tglMulai,
            'tgl_selesai' => $tglSelesai,
            'harga_sewa' => $hargaSewa,
            'deposit' => $deposit
        ]);
    }

    // Mengaktifkan kontrak dan membuat tagihan pertama
    public function activateContract(int $idKontrak): bool
    {
        if ($idKontrak <= 0) {
            throw new InvalidArgumentException(
                'ID kontrak tidak valid.'
            );
        }

        return $this->kontrakRepository
            ->activateAndCreateFirstBill($idKontrak);
    }
}
