
<?php

require_once __DIR__ . '/../repositories/LaporanRepository.php';

class LaporanService
{
    private LaporanRepository $laporanRepository;

    public function __construct(LaporanRepository $laporanRepository)
    {
        $this->laporanRepository = $laporanRepository;
    }

    /**
     * Memvalidasi rentang tanggal laporan.
     */
    private function validasiTanggal(
        ?string $tanggalMulai,
        ?string $tanggalSelesai
    ): void {
        if ($tanggalMulai !== null && !$this->tanggalValid($tanggalMulai)) {
            throw new InvalidArgumentException('Tanggal mulai tidak valid.');
        }

        if ($tanggalSelesai !== null && !$this->tanggalValid($tanggalSelesai)) {
            throw new InvalidArgumentException('Tanggal selesai tidak valid.');
        }

        if (
            $tanggalMulai !== null &&
            $tanggalSelesai !== null &&
            $tanggalMulai > $tanggalSelesai
        ) {
            throw new InvalidArgumentException(
                'Tanggal mulai tidak boleh melebihi tanggal selesai.'
            );
        }
    }

    /**
     * Memastikan format tanggal YYYY-MM-DD benar.
     */
    private function tanggalValid(string $tanggal): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $tanggal);

        return $date !== false && $date->format('Y-m-d') === $tanggal;
    }

    /**
     * Mengambil seluruh statistik laporan.
     */
    public function getStatistik(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $this->validasiTanggal($tanggalMulai, $tanggalSelesai);

        return [
            'kontrak' => $this->laporanRepository->getContractStatistics(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'tagihan' => $this->laporanRepository->getBillingStatistics(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'pembayaran' => $this->laporanRepository->getPaymentStatistics(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'perawatan' => $this->laporanRepository->getMaintenanceStatistics(
                $tanggalMulai,
                $tanggalSelesai
            ),
        ];
    }

    /**
     * Mengambil detail seluruh kategori laporan.
     */
    public function getDetailLaporan(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        $this->validasiTanggal($tanggalMulai, $tanggalSelesai);

        return [
            'kontrak' => $this->laporanRepository->getContractReport(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'tagihan' => $this->laporanRepository->getBillingReport(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'pembayaran' => $this->laporanRepository->getPaymentReport(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'perawatan' => $this->laporanRepository->getMaintenanceReport(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'aktivitas' => $this->laporanRepository->getActivityReport(
                $tanggalMulai,
                $tanggalSelesai
            ),
        ];
    }

    /**
     * Mengambil data lengkap untuk halaman laporan.
     */
    public function getLaporan(
        ?string $tanggalMulai = null,
        ?string $tanggalSelesai = null
    ): array {
        return [
            'statistik' => $this->getStatistik(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'detail' => $this->getDetailLaporan(
                $tanggalMulai,
                $tanggalSelesai
            ),

            'filter' => [
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
            ],
        ];
    }
}
