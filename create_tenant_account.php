
<?php

require_once __DIR__ . '/app/Core/Database.php';

require_once __DIR__ . '/app/repositories/BaseRepository.php';
require_once __DIR__ . '/app/repositories/PenggunaRepository.php';
require_once __DIR__ . '/app/repositories/PenyewaRepository.php';

require_once __DIR__ . '/app/services/BaseService.php';
require_once __DIR__ . '/app/services/PenyewaService.php';

try {
    $db = Database::getConnection();

    $penggunaRepository = new PenggunaRepository($db);
    $penyewaRepository = new PenyewaRepository($db);

    $penyewaService = new PenyewaService(
        $penyewaRepository,
        $penggunaRepository
    );

    $idPenyewa = 1;
    $nama = 'Penyewa Testing';
    $email = 'penyewa.testing@apartment.local';

    $password = 'Penyewa123!';

    $idPengguna = $penyewaService->createTenantAccount(
        $idPenyewa,
        $nama,
        $email,
        $password
    );

    echo "AKUN PENYEWA BERHASIL DIBUAT!\n";
    echo "ID Pengguna: " . $idPengguna . "\n";
    echo "ID Penyewa: " . $idPenyewa . "\n";
    echo "Email: " . $email . "\n";

} catch (Throwable $e) {
    echo "GAGAL: " . $e->getMessage() . "\n";
}
