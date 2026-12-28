
<?php

class TagihanController
{
    public function getManagerBillsData(PDO $db): array
    {
        Auth::requireRole('Pengelola');

        $tagihanRepository = new TagihanRepository($db);
        $tagihanService = new TagihanService($tagihanRepository);

        $tagihan = $tagihanService->getAllBills();

        return compact('tagihan');
    }

    public function getPaymentFormData(PDO $db): array
    {
        Auth::requireRole('Pengelola');

        $idTagihan = filter_var(
            $_GET['id'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idTagihan || $idTagihan < 1) {
            http_response_code(400);
            exit('ID tagihan tidak valid.');
        }

        $tagihanRepository = new TagihanRepository($db);
        $dataTagihan = $tagihanRepository->findById($idTagihan);

        if (!$dataTagihan) {
            http_response_code(404);
            exit('Tagihan tidak ditemukan.');
        }

        if ($dataTagihan['status'] === 'Lunas') {
            Session::set('flash_error', 'Tagihan ini sudah lunas.');

            header('Location: ' . BASE_URL . '/pengelola/tagihan');
            exit;
        }

        if (!Session::get('csrf_token')) {
            Session::set('csrf_token', bin2hex(random_bytes(32)));
        }

        return compact('idTagihan', 'dataTagihan');
    }

    public function getTenantPaymentSelectionData(PDO $db): array
    {
        Auth::requireRole('Penyewa');

        $user = Auth::user();

        // Mengambil ID tagihan dari parameter id_tagihan
        $idTagihan = filter_var(
            $_GET['id_tagihan'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idTagihan || $idTagihan < 1) {
            http_response_code(400);
            exit('ID tagihan tidak valid.');
        }

        $penyewaRepository = new PenyewaRepository($db);

        $dataPenyewa = $penyewaRepository->findByUserId(
            (int) $user['id_pengguna']
        );

        if (!$dataPenyewa) {
            http_response_code(404);
            exit('Data penyewa tidak ditemukan.');
        }

        $tagihanRepository = new TagihanRepository($db);

        $tagihan = $tagihanRepository->findByIdAndTenantId(
            (int) $idTagihan,
            (int) $dataPenyewa['id_penyewa']
        );

        if (!$tagihan) {
            http_response_code(404);
            exit('Tagihan tidak ditemukan atau bukan milik akun Anda.');
        }

        if ($tagihan['status'] === 'Lunas') {
            Session::set('flash_error', 'Tagihan ini sudah lunas.');

            header('Location: ' . BASE_URL . '/tagihan-saya');
            exit;
        }

        return compact('user', 'dataPenyewa', 'tagihan');
    }

    public function getTenantBillsData(PDO $db): array
    {
        Auth::requireRole('Penyewa');

        $user = Auth::user();

        $penyewaRepository = new PenyewaRepository($db);

        $dataPenyewa = $penyewaRepository->findByUserId(
            (int) $user['id_pengguna']
        );

        $tagihanRepository = new TagihanRepository($db);
        $tagihanService = new TagihanService($tagihanRepository);

        $tagihan = [];
        $pengajuan = [];

        if ($dataPenyewa) {
            $idPenyewa = (int) $dataPenyewa['id_penyewa'];

            $tagihan = $tagihanService->getBillsByTenantId($idPenyewa);

            $kontrakRepository = new KontrakRepository($db);

            $pengajuan = $kontrakRepository->findPendingByTenantId(
                $idPenyewa
            );
        }

        return compact(
            'user',
            'dataPenyewa',
            'tagihan',
            'pengajuan'
        );
    }

    public function getTenantInvoiceData(PDO $db): array
    {
        Auth::requireRole('Penyewa');

        $idTagihan = filter_var(
            $_GET['id_tagihan'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (!$idTagihan || $idTagihan < 1) {
            http_response_code(400);
            exit('ID invoice tidak valid.');
        }

        $user = Auth::user();
        $penyewa = (new PenyewaRepository($db))->findByUserId(
            (int) $user['id_pengguna']
        );

        if (!$penyewa) {
            http_response_code(404);
            exit('Data penyewa tidak ditemukan.');
        }

        $invoice = (new TagihanRepository($db))->findInvoiceByIdAndTenantId(
            (int) $idTagihan,
            (int) $penyewa['id_penyewa']
        );

        if (!$invoice) {
            http_response_code(404);
            exit('Invoice tidak ditemukan atau bukan milik akun Anda.');
        }

        return compact('invoice');
    }
}
