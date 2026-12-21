
<?php

define('BASE_PATH', __DIR__);

require_once BASE_PATH . '/app/Core/Database.php';

try {

    $db = Database::getConnection();

    $email = 'testing.apart@local.test';
    $newPassword = 'Testing123!';

    $newHash = password_hash(
        $newPassword,
        PASSWORD_DEFAULT
    );

    $sql = "UPDATE pengguna
            SET kata_sandi_hash = :hash
            WHERE email = :email";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        'hash' => $newHash,
        'email' => $email
    ]);

    if ($stmt->rowCount() > 0) {

        echo "Password berhasil direset.";

    } else {

        echo "Tidak ada perubahan atau akun tidak ditemukan.";

    }

} catch (Throwable $e) {

    http_response_code(500);

    echo "Terjadi kesalahan: ";
    echo htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES,
        'UTF-8'
    );
}
