<?php

require_once __DIR__ . '/app/Core/Auth.php';

// Pastikan tidak ada session login
Session::destroy();

// Pengunjung mencoba mengakses halaman terlindungi
Auth::requireLogin();

echo "AKSES DIIZINKAN";