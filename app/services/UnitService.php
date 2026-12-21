
<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../repositories/UnitRepository.php';

class UnitService extends BaseService
{
    private UnitRepository $unitRepository;

    public function __construct(UnitRepository $unitRepository)
    {
        $this->unitRepository = $unitRepository;
    }

    // Mengambil seluruh data unit
    public function getAllUnits(): array
    {
        return $this->unitRepository->findAll();
    }

    // Mengambil data unit berdasarkan ID
    public function getUnitById(int $id): array|false
    {
        return $this->unitRepository->findById($id);
    }

    // Mengambil statistik unit untuk dashboard
    public function getUnitStatistics(): array
    {
        return $this->unitRepository->getStatistics();
    }

    // Validasi data unit
    private function validateUnitData(array $data, ?int $excludeId = null): array
    {
        $noUnit = trim($data['no_unit'] ?? '');
        $tipe = trim($data['tipe'] ?? '');

        $lantai = filter_var(
            $data['lantai'] ?? null,
            FILTER_VALIDATE_INT
        );

        $luas = $data['luas'] ?? null;
        $hargaSewa = $data['harga_sewa'] ?? null;

        if ($noUnit === '' || strlen($noUnit) > 10) {
            throw new InvalidArgumentException(
                'Nomor unit wajib diisi dan maksimal 10 karakter.'
            );
        }

        if ($tipe === '' || strlen($tipe) > 30) {
            throw new InvalidArgumentException(
                'Tipe unit wajib diisi dan maksimal 30 karakter.'
            );
        }

        // TINYINT tanpa UNSIGNED: -128 sampai 127.
        if ($lantai === false || $lantai < -128 || $lantai > 127) {
            throw new InvalidArgumentException(
                'Lantai harus berupa angka antara -128 sampai 127.'
            );
        }

        if (
            !is_numeric($luas) ||
            !is_finite((float) $luas) ||
            (float) $luas <= 0 ||
            strlen((string) (explode('.', (string) $luas)[1] ?? '')) > 2 ||
            (float) $luas >= 10000
        ) {
            throw new InvalidArgumentException(
                'Luas harus lebih dari 0 dan maksimal 4 digit sebelum koma serta 2 digit desimal.'
            );
        }

        if (
            !is_numeric($hargaSewa) ||
            !is_finite((float) $hargaSewa) ||
            (float) $hargaSewa < 0 ||
            strlen((string) (explode('.', (string) $hargaSewa)[1] ?? '')) > 2 ||
            (float) $hargaSewa >= 10000000000
        ) {
            throw new InvalidArgumentException(
                'Harga sewa tidak valid.'
            );
        }

        if ($this->unitRepository->existsByNoUnit($noUnit, $excludeId)) {
            throw new InvalidArgumentException(
                'Nomor unit sudah digunakan.'
            );
        }

        return [
            'no_unit' => $noUnit,
            'lantai' => $lantai,
            'tipe' => $tipe,
            'luas' => $luas,
            'harga_sewa' => $hargaSewa
        ];
    }

    // Menambahkan unit baru
    public function createUnit(array $data): int
    {
        $validatedData = $this->validateUnitData($data);

        return $this->unitRepository->create($validatedData);
    }

    // Mengedit informasi unit
    public function updateUnit(int $id, array $data): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID unit tidak valid.');
        }

        if (!$this->unitRepository->findById($id)) {
            throw new RuntimeException('Unit tidak ditemukan.');
        }

        $validatedData = $this->validateUnitData($data, $id);

        return $this->unitRepository->update($id, $validatedData);
    }

    // Mengubah status unit
    public function updateUnitStatus(int $id, string $status): bool
    {
        $allowedStatuses = [
            'Tersedia',
            'Terisi',
            'Perawatan'
        ];

        if ($id <= 0) {
            throw new InvalidArgumentException('ID unit tidak valid.');
        }

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException('Status unit tidak valid.');
        }

        $unit = $this->unitRepository->findById($id);

        if (!$unit) {
            throw new RuntimeException('Unit tidak ditemukan.');
        }

        // Status Terisi dikelola melalui proses aktivasi kontrak.
        if ($status === 'Terisi') {
            throw new RuntimeException(
                'Status Terisi hanya dapat ditetapkan melalui aktivasi kontrak.'
            );
        }

        // Unit dengan kontrak aktif tidak boleh diubah statusnya.
        if (
            $unit['status'] === 'Terisi' &&
            $status !== 'Terisi'
        ) {
            throw new RuntimeException(
                'Unit masih berstatus Terisi. Selesaikan proses kontraknya terlebih dahulu.'
            );
        }

        return $this->unitRepository->updateStatus($id, $status);
    }

    // Menghapus unit
    public function deleteUnit(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID unit tidak valid.');
        }

        $unit = $this->unitRepository->findById($id);

        if (!$unit) {
            throw new RuntimeException('Unit tidak ditemukan.');
        }

        if ($unit['status'] === 'Terisi') {
            throw new RuntimeException(
                'Unit yang sedang terisi tidak dapat dihapus.'
            );
        }

        $deleted = $this->unitRepository->delete($id);

        if (!$deleted) {
            throw new RuntimeException(
                'Unit tidak dapat dihapus karena memiliki riwayat kontrak.'
            );
        }

        return true;
    }
}
