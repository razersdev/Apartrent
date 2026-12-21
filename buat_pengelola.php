
<?php

require_once __DIR__ . '/app/Core/Database.php';

try {

    $db = Database::getConnection();

    // Data akun Pengelola testing
    $nama = 'Pengelola Testing';
    $email = 'pengelola.testing@apart.local';
    $password = 'Pengelola123!';

    // Periksa apakah email sudah digunakan
    $sql = "SELECT id_pengguna
            FROM pengguna
            WHERE email = :email";

    $stmt = $db->prepare($sql);
    $stmt->execute(['email' => $email]);

    if ($stmt->fetch()) {
        exit("Email Pengelola sudah terdaftar.\n");
    }

    // Hash password
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Simpan akun Pengelola
    $sql = "INSERT INTO pengguna (
                nama,
                email,
                kata_sandi_hash,
                peran,
                aktif
            ) VALUES (
                :nama,
                :email,
                :password,
                'Pengelola',
                1
            )";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        'nama' => $nama,
        'email' => $email,
        'password' => $passwordHash
    ]);

    echo "Akun Pengelola berhasil dibuat!\n";
    echo "ID: " . $db->lastInsertId() . "\n";
    echo "Nama: " . $nama . "\n";
    echo "Email: " . $email . "\n";

} catch (Throwable $e) {

    echo "Gagal membuat akun: " . $e->getMessage() . "\n";

}
