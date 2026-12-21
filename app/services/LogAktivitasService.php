<?php

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../repositories/LogAktivitasRepository.php';

class LogAktivitasService extends BaseService
{
    private LogAktivitasRepository $logAktivitasRepository;

    public function __construct(LogAktivitasRepository $logAktivitasRepository)
    {
        $this->logAktivitasRepository = $logAktivitasRepository;
    }

    public function getAllLogs(): array
    {
        return $this->logAktivitasRepository->findAll();
    }

    public function getLogById(int $id): array|false
    {
        return $this->logAktivitasRepository->findById($id);
    }

    public function getLogsByUserId(int $idPengguna): array
    {
        return $this->logAktivitasRepository->findByUserId($idPengguna);
    }
}