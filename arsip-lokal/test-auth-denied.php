<?php

require_once __DIR__ . '/app/Core/Auth.php';

// Simulasi login Administrator
Session::set('user_id', 1);
Session::set('user_name', 'Admin Testing');
Session::set('user_email', 'admin.testing@apartment.local');
Session::set('user_role', 'Administrator');

// Administrator mencoba mengakses halaman Penyewa
Auth::requireRole('Penyewa');

echo "AKSES DIIZINKAN";