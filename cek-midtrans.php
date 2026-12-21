
<?php

require_once __DIR__ . '/vendor/autoload.php';

// Baca file .env
$envFile = __DIR__ . '/.env';

if (!file_exists($envFile)) {
    die('File .env tidak ditemukan.');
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
    $value = trim($value, " \t\n\r\0\x0B\"'");

    $_ENV[$key] = $value;
    $_SERVER[$key] = $value;
    putenv("$key=$value");
}

try {
    \Midtrans\Config::$serverKey =
        $_ENV['MIDTRANS_SERVER_KEY'] ?? '';

    \Midtrans\Config::$isProduction = false;
    \Midtrans\Config::$isSanitized = true;
    \Midtrans\Config::$is3ds = true;

    if (empty(\Midtrans\Config::$serverKey)) {
        throw new Exception('Server Key belum terbaca.');
    }

    echo "Midtrans SDK berhasil dimuat.<br>";
    echo "Server Key terbaca.<br>";
    echo "Mode: Sandbox";

} catch (Throwable $e) {
    echo "Error: " . htmlspecialchars($e->getMessage());
}
