<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/repositories/PenggunaRepository.php';
require_once __DIR__ . '/app/services/PenggunaService.php';
require_once __DIR__ . '/app/Core/Session.php';

$repository = new PenggunaRepository($pdo);
$service = new PenggunaService($repository);

$result = $service->login(
    'admin.testing@apartment.local',
    'Admin123!'
);

echo '<pre>';

if ($result) {
    echo "LOGIN BERHASIL\n";

    echo "\n=== USER DATA ===\n";
    print_r($result);

    echo "\n=== SESSION DATA ===\n";
    echo "User ID: ";
    var_dump(Session::get('user_id'));

    echo "User Name: ";
    var_dump(Session::get('user_name'));

    echo "User Role: ";
    var_dump(Session::get('user_role'));

} else {
    echo "LOGIN GAGAL\n";
}

echo '</pre>';