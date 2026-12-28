<?php

// ==========================================
// ERROR HANDLING: tampilkan pesan umum ke pengguna,
// detail error dicatat ke log server
// ==========================================

ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// ==========================================
// SESSION
// ==========================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_PATH', dirname(__DIR__));

// ==========================================
// COMPOSER AUTOLOAD
// ==========================================

require_once BASE_PATH . '/vendor/autoload.php';

// ==========================================
// MEMUAT ENVIRONMENT (.env)
// ==========================================

$envFile = BASE_PATH . '/.env';

if (!file_exists($envFile)) {
    throw new RuntimeException('File .env tidak ditemukan.');
}

$envLines = file(
    $envFile,
    FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
);

foreach ($envLines as $line) {

    $line = trim($line);

    if ($line === '' || str_starts_with($line, '#')) {
        continue;
    }

    if (!str_contains($line, '=')) {
        continue;
    }

    [$key, $value] = explode('=', $line, 2);

    $key = trim($key);
    $value = trim($value);
    $value = trim($value, "\"'");

    if ($key !== '') {
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;

        // putenv() dinonaktifkan pada sebagian hosting.
        // Konfigurasi tetap tersedia melalui $_ENV dan $_SERVER.

    }
}

// ==========================================
// URL DASAR PROJECT
// ==========================================

$scriptDirectory = str_replace(
    '\\',
    '/',
    dirname($_SERVER['SCRIPT_NAME'])
);

$baseUrl = dirname($scriptDirectory);

if ($baseUrl === '/' || $baseUrl === '.') {
    $baseUrl = '';
}

define('BASE_URL', rtrim($baseUrl, '/'));

// ==========================================
// REQUEST URI
// ==========================================

$requestUri = parse_url(
    $_SERVER['REQUEST_URI'],
    PHP_URL_PATH
);

if (
    BASE_URL !== ''
    && strpos($requestUri, BASE_URL) === 0
) {
    $requestUri = substr(
        $requestUri,
        strlen(BASE_URL)
    );
}

$requestUri = '/' . trim($requestUri, '/');

// ==========================================
// URL BERSIH: ID TAGIHAN SEBAGAI PATH, BUKAN QUERY STRING
// ==========================================

if (preg_match('#^/pembayaran-saya/(\d+)$#', $requestUri, $idMatch)) {
    $_GET['id_tagihan'] = (int) $idMatch[1];
    $requestUri = '/pembayaran-saya';
} elseif (preg_match('#^/invoice-saya/(\d+)$#', $requestUri, $idMatch)) {
    $_GET['id_tagihan'] = (int) $idMatch[1];
    $requestUri = '/invoice-saya';
} elseif (preg_match('#^/pengelola/tagihan/bayar/(\d+)$#', $requestUri, $idMatch)) {
    $_GET['id'] = (int) $idMatch[1];
    $requestUri = '/pengelola/tagihan/bayar';
}

// ==========================================
// LOGOUT - DIPROSES SEBELUM KONEKSI DATABASE
// ==========================================

if (in_array($requestUri, ['/logout', '/keluar'], true)) {

    require_once BASE_PATH . '/app/Core/Session.php';

    Session::destroy();

    header('Location: ' . BASE_URL . '/');
    exit;
}

// ==========================================
// MEMUAT CORE
// ==========================================

require_once BASE_PATH . '/app/Core/Database.php';
require_once BASE_PATH . '/app/Core/Session.php';
require_once BASE_PATH . '/app/Core/Auth.php';

// ==========================================
// MEMUAT REPOSITORY
// ==========================================

require_once BASE_PATH . '/app/repositories/BaseRepository.php';
require_once BASE_PATH . '/app/repositories/PenggunaRepository.php';
require_once BASE_PATH . '/app/repositories/UnitRepository.php';
require_once BASE_PATH . '/app/repositories/PenyewaRepository.php';
require_once BASE_PATH . '/app/repositories/KontrakRepository.php';
require_once BASE_PATH . '/app/repositories/TagihanRepository.php';
require_once BASE_PATH . '/app/repositories/PembayaranRepository.php';
require_once BASE_PATH . '/app/repositories/PerawatanRepository.php';
require_once BASE_PATH . '/app/repositories/LaporanRepository.php';

// ==========================================
// MEMUAT SERVICE
// ==========================================

require_once BASE_PATH . '/app/services/BaseService.php';
require_once BASE_PATH . '/app/services/PenggunaService.php';
require_once BASE_PATH . '/app/services/UnitService.php';
require_once BASE_PATH . '/app/services/PenyewaService.php';
require_once BASE_PATH . '/app/services/KontrakService.php';
require_once BASE_PATH . '/app/services/TagihanService.php';
require_once BASE_PATH . '/app/services/PembayaranService.php';
require_once BASE_PATH . '/app/services/PerawatanService.php';
require_once BASE_PATH . '/app/services/LaporanService.php';

// ==========================================
// MEMUAT CONTROLLER PENYEWA
// ==========================================

require_once BASE_PATH . '/app/controllers/PenyewaController.php';
require_once BASE_PATH . '/app/controllers/ProfilController.php';

// ==========================================
// CONTROLLER PEMBAYARAN
// ==========================================

require_once BASE_PATH . '/app/controllers/PembayaranController.php';

$pembayaranController = new PembayaranController();

// ==========================================
// ENDPOINT WEBHOOK MIDTRANS
// ==========================================

if ($requestUri === '/midtrans/notification') {

    $pembayaranController->handleMidtransNotification();
}

// ==========================================
// ENDPOINT MEMBUAT TRANSAKSI SNAP
// ==========================================

if ($requestUri === '/pembayaran/midtrans/create') {

    $pembayaranController->handleCreateMidtransPayment();
}

// ==========================================
// ENDPOINT MEMBATALKAN TRANSAKSI MIDTRANS
// ==========================================

if ($requestUri === '/pembayaran/midtrans/cancel') {

    $pembayaranController->handleCancelMidtransPayment();
}

// ==========================================
// ENDPOINT CEK STATUS PEMBAYARAN MIDTRANS
// ==========================================

if ($requestUri === '/pembayaran/midtrans/check') {

    $pembayaranController->handleCheckMidtransPaymentStatus();
}

// ==========================================
// AUTHENTICATION
// ==========================================

require_once BASE_PATH . '/app/controllers/AuthController.php';

(new AuthController())->handleAuthentication($requestUri);

// ==========================================
// CONTROLLER PROFIL PENYEWA - POST
// ==========================================

if (
    in_array($requestUri, [
        '/penyewa/profil',
        '/penyewa/profil/password'
    ], true)
    && $_SERVER['REQUEST_METHOD'] === 'POST'
) {
    $db = Database::getConnection();

    $profilController = new ProfilController($db);

    $profilController->handlePost($requestUri);
    $profilController->handlePasswordPost($requestUri);
}

if (
    $requestUri === '/admin/apartemen'
    && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
) {
    require_once BASE_PATH . '/app/controllers/AdminController.php';
    $adminApartmentController = new AdminController();
    $adminApartmentController->handleApartmentProfilePost(
        Database::getConnection(),
        $requestUri
    );
}

// ==========================================
// CONTROLLER PENGGUNA
// ==========================================

require_once BASE_PATH . '/app/controllers/PenggunaController.php';

(new PenggunaController())->handlePost($requestUri);

// ==========================================
// CONTROLLER UNIT
// ==========================================

require_once BASE_PATH . '/app/controllers/UnitController.php';

(new UnitController())->handlePost($requestUri);

// ==========================================
// PEMBAYARAN MANUAL PENGELOLA
// ==========================================

$pembayaranController->handlePost($requestUri);

// ==========================================
// CONTROLLER PERAWATAN
// ==========================================

require_once BASE_PATH . '/app/controllers/PerawatanController.php';

(new PerawatanController())->handlePost($requestUri);

// ==========================================
// CONTROLLER ADMIN DAN PENGELOLA
// ==========================================

require_once BASE_PATH . '/app/controllers/AdminController.php';
require_once BASE_PATH . '/app/controllers/PengelolaController.php';
require_once BASE_PATH . '/app/controllers/TagihanController.php';
require_once BASE_PATH . '/app/controllers/KontrakController.php';
require_once BASE_PATH . '/app/controllers/PageAccessController.php';

$kontrakController = new KontrakController();

$kontrakController->handlePost($requestUri);

// ==========================================
// CONTROLLER LAPORAN PDF
// ==========================================

require_once BASE_PATH . '/app/controllers/LaporanController.php';

// ==========================================
// GENERATE LAPORAN PDF
// ==========================================

if (
    $requestUri === '/admin/laporan/pdf'
    || $requestUri === '/pengelola/laporan/pdf'
) {
    try {

        (new PageAccessController())->authorize($requestUri);

        $db = Database::getConnection();

        $role = $requestUri === '/admin/laporan/pdf'
            ? 'Administrator'
            : 'Pengelola';

        (new LaporanController())->generatePdf($db, $role);

    } catch (Throwable $e) {

        error_log($e->getMessage());

        http_response_code(500);

        echo 'Gagal membuat laporan PDF: '
            . htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );
    }

    exit;
}

// ==========================================
// DAFTAR ROUTE
// ==========================================

$routes = [

    // LANDING PAGE
    '/' => 'landing/index.php',
    '/tentang' => 'pages/tentang.php',

    // AUTHENTICATION
    '/login' => 'auth/login.php',
    '/masuk' => 'auth/login.php',
    '/daftar' => 'auth/register.php',
    '/register' => 'auth/register.php',
    '/logout' => 'auth/logout.php',
    '/keluar' => 'auth/logout.php',

    // DASHBOARD ADMINISTRATOR
    '/dashboard/admin' => 'dashboard/admin.php',

    // MANAJEMEN PENGGUNA ADMINISTRATOR
    '/pengguna' => 'pages/pengguna.php',

    // MANAJEMEN APARTEMEN ADMINISTRATOR
    '/admin/apartemen' => 'pages/apartemen-admin.php',

    // MANAJEMEN UNIT ADMINISTRATOR
    '/admin/unit' => 'pages/unit-admin.php',

    // LAPORAN ADMINISTRATOR
    '/admin/laporan' => 'pages/laporan.php',

    // DASHBOARD PENGELOLA
    '/dashboard/pengelola' => 'dashboard/pengelola.php',

    // PENGELOLA - UNIT
    '/pengelola/unit' => 'pages/unit-pengelola.php',

    // PENGELOLA - PENYEWA
    '/pengelola/penyewa' => 'pages/penyewa-pengelola.php',

    // PENGELOLA - KONTRAK
    '/pengelola/kontrak' => 'pages/kontrak.php',

    // PENGELOLA - TAGIHAN
    '/pengelola/tagihan' => 'pages/tagihan.php',
    '/pengelola/tagihan/bayar' => 'pages/pembayaran.php',

    // PENGELOLA - RIWAYAT PEMBAYARAN
    '/pengelola/pembayaran' => 'pages/pembayaran-list.php',

    // PENGELOLA - MANAJEMEN PERAWATAN
    '/pengelola/perawatan' => 'pages/perawatan.php',

    // PENGELOLA - LAPORAN
    '/pengelola/laporan' => 'pages/laporan-pengelola.php',

    // DASHBOARD PENYEWA
    '/dashboard/penyewa' => 'dashboard/penyewa.php',

    // DASHBOARD PENYEWA - KONTRAK
    '/penyewa/kontrak' => 'pages/kontrak-saya.php',

    // DASHBOARD PENYEWA - PROFIL
    '/penyewa/profil' => 'pages/profil-saya.php',

    // DASHBOARD PENYEWA - UNIT
    '/penyewa/unit' => 'dashboard/jelajahi-unit.php',
    '/penyewa/unit/reguler' => 'pages/unit/detail.php',
    '/penyewa/unit/vip' => 'pages/unit/detail.php',

    // DASHBOARD PENYEWA - PENYEWAAN
    '/penyewa/penyewaan' => 'pages/penyewaan.php',
    '/penyewa/pengajuan-berhasil' => 'pages/pengajuan-berhasil.php',

    // UNIT PUBLIK
    '/unit' => 'pages/unit.php',
    '/apartemen' => 'pages/unit.php',
    '/unit/reguler' => 'pages/unit/detail.php',
    '/unit/vip' => 'pages/unit/detail.php',

    // PENYEWAAN PUBLIK
    '/penyewaan' => 'pages/penyewaan.php',
    '/pengajuan-berhasil' => 'pages/pengajuan-berhasil.php',

    // TAGIHAN
    '/tagihan' => 'pages/tagihan.php',
    '/tagihan-saya' => 'pages/tagihan-saya.php',
    '/invoice-saya' => 'pages/invoice-saya.php',
    '/pembayaran-saya' => 'pages/pembayaran-saya.php',

];

// ==========================================
// PEMERIKSAAN ROUTE
// ==========================================

if (isset($routes[$requestUri])) {

    $viewPath = BASE_PATH . '/app/views/' . $routes[$requestUri];

    if (file_exists($viewPath)) {

        try {

            // ==========================================
            // OTORISASI HALAMAN
            // ==========================================

            (new PageAccessController())->authorize($requestUri);

            // ==========================================
            // KONEKSI DATABASE
            // ==========================================

            $halamanAuthGet = in_array(
                $requestUri,
                ['/login', '/masuk', '/daftar', '/register'],
                true
            ) && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET';

            if (!$halamanAuthGet) {
                $db = Database::getConnection();
            }

            // ==========================================
            // DATA HALAMAN ADMINISTRATOR
            // ==========================================

            $adminController = new AdminController();

            if ($requestUri === '/dashboard/admin') {
                extract(
                    $adminController->getDashboardData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/pengguna') {
                extract(
                    $adminController->getUsersData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/admin/apartemen') {
                extract(
                    $adminController->getApartmentProfileData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/admin/unit') {
                extract(
                    $adminController->getUnitsData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/admin/laporan') {
                extract(
                    $adminController->getReportData($db),
                    EXTR_SKIP
                );
            }

            // ==========================================
            // DATA HALAMAN PENGELOLA
            // ==========================================

            $pengelolaController = new PengelolaController();

            if ($requestUri === '/dashboard/pengelola') {
                extract(
                    $pengelolaController->getDashboardData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/pengelola/unit') {
                extract(
                    $pengelolaController->getUnitsData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/pengelola/penyewa') {
                extract(
                    $pengelolaController->getTenantsData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/pengelola/kontrak') {
                extract(
                    $kontrakController->getPageData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/pengelola/laporan') {
                extract(
                    $pengelolaController->getReportData($db),
                    EXTR_SKIP
                );
            }

            // ==========================================
            // DATA KONTRAK SAYA - PENYEWA
            // ==========================================

            if ($requestUri === '/penyewa/kontrak') {
                extract(
                    $kontrakController->getTenantContractsData($db),
                    EXTR_SKIP
                );
            }

            // ==========================================
            // DATA PROFIL PENYEWA
            // ==========================================

            if ($requestUri === '/penyewa/profil') {

                $profilController = new ProfilController($db);

                $profil = $profilController->getProfileData();
            }

            // ==========================================
            // DATA HALAMAN TAGIHAN DAN PEMBAYARAN
            // ==========================================

            $tagihanController = new TagihanController();

            if ($requestUri === '/pengelola/tagihan') {
                extract(
                    $tagihanController->getManagerBillsData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/pengelola/tagihan/bayar') {
                extract(
                    $tagihanController->getPaymentFormData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/tagihan-saya') {
                extract(
                    $tagihanController->getTenantBillsData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/invoice-saya') {
                extract(
                    $tagihanController->getTenantInvoiceData($db),
                    EXTR_SKIP
                );
            }

            if ($requestUri === '/pembayaran-saya') {
                extract(
                    $tagihanController->getTenantPaymentSelectionData($db),
                    EXTR_SKIP
                );
            }

            // ==========================================
            // RIWAYAT PEMBAYARAN PENGELOLA
            // ==========================================

            if ($requestUri === '/pengelola/pembayaran') {
                extract(
                    $pembayaranController->getHistoryData($db),
                    EXTR_SKIP
                );
            }

            // ==========================================
            // MANAJEMEN PERAWATAN PENGELOLA
            // ==========================================

            if ($requestUri === '/pengelola/perawatan') {
                extract(
                    (new PerawatanController())->getPageData($db),
                    EXTR_SKIP
                );
            }

            // ==========================================
            // DATA DASHBOARD DAN FORM PENYEWA
            // ==========================================

            if ($requestUri === '/dashboard/penyewa') {

                $penyewaController = new PenyewaController();

                extract(
                    $penyewaController->getDashboardData($db),
                    EXTR_SKIP
                );
            }

            if (
                $requestUri === '/penyewaan'
                || $requestUri === '/penyewa/penyewaan'
            ) {

                $penyewaController = new PenyewaController();

                extract(
                    $penyewaController->getRentalFormData(
                        $db,
                        $requestUri
                    ),
                    EXTR_SKIP
                );
            }

            // ==========================================
            // MEMUAT HALAMAN
            // ==========================================

            require $viewPath;

        } catch (Throwable $e) {

            error_log($e->getMessage());

            http_response_code(500);

            echo '<h2>Terjadi Kesalahan</h2>';
            echo '<p>Terjadi kesalahan pada sistem. Silakan coba lagi nanti.</p>';
        }

    } else {

        http_response_code(500);

        echo 'File halaman tidak ditemukan: '
            . htmlspecialchars(
                $routes[$requestUri],
                ENT_QUOTES,
                'UTF-8'
            );
    }

} else {

    http_response_code(404);

    echo '404 - Halaman tidak ditemukan.';
}