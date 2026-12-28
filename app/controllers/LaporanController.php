<?php

use Dompdf\Dompdf;
use Dompdf\Options;

class LaporanController
{
    public function generatePdf(PDO $db, string $role): void
    {
        // Validasi hak akses berdasarkan role
        if (!in_array($role, ['Administrator', 'Pengelola'], true)) {
            http_response_code(403);
            exit('Akses ditolak.');
        }

        Auth::requireRole($role);

        // Mengambil filter tanggal
        $tanggalMulai = trim($_GET['tanggal_mulai'] ?? '');
        $tanggalSelesai = trim($_GET['tanggal_selesai'] ?? '');

        $tanggalMulai = $tanggalMulai !== ''
            ? $tanggalMulai
            : null;

        $tanggalSelesai = $tanggalSelesai !== ''
            ? $tanggalSelesai
            : null;

        // Menggunakan service laporan yang sudah tersedia
        $laporanRepository = new LaporanRepository($db);
        $laporanService = new LaporanService($laporanRepository);

        $dataLaporan = $laporanService->getLaporan(
            $tanggalMulai,
            $tanggalSelesai
        );

        $statistikLaporan = $dataLaporan['statistik'];
        $detailLaporan = $dataLaporan['detail'];

        // Konfigurasi Dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        // Folder sementara milik aplikasi: di sebagian hosting, /tmp tidak bisa diakses
        $folderTmp = BASE_PATH . '/storage/dompdf';

        if (!is_dir($folderTmp) && !mkdir($folderTmp, 0750, true) && !is_dir($folderTmp)) {
            throw new RuntimeException('Folder storage/dompdf tidak bisa dibuat.');
        }

        $options->set('tempDir', $folderTmp);
        $options->set('fontCache', $folderTmp);

        $dompdf = new Dompdf($options);

        // Menyiapkan template PDF
        $viewPath = BASE_PATH . '/app/views/pages/laporan-pdf.php';

        if (!file_exists($viewPath)) {
            throw new RuntimeException(
                'Template laporan PDF tidak ditemukan.'
            );
        }

        ob_start();
        require $viewPath;
        $html = ob_get_clean();

        // Membuat dokumen PDF
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        // Membersihkan output buffer sebelum mengirim PDF
        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        $namaFile = 'Laporan-ApartRent-' . date('Y-m-d') . '.pdf';

        $dompdf->stream($namaFile, [
            'Attachment' => true
        ]);

        exit;
    }
}