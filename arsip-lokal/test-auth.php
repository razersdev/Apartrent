<?php

require_once __DIR__ . '/app/Core/Auth.php';

// Simulasi session Administrator
Session::set('user_id', 1);
Session::set('user_name', 'Admin Testing');
Session::set('user_email', 'admin.testing@apartment.local');
Session::set('user_role', 'Administrator');

echo '<pre>';

echo "=== AUTH CHECK ===\n";
var_dump(Auth::check());

echo "\n=== AUTH USER ===\n";
print_r(Auth::user());

echo "\n=== ROLE CHECK ===\n";
var_dump(Auth::hasRole('Administrator'));

echo "\n=== WRONG ROLE CHECK ===\n";
var_dump(Auth::hasRole('Penyewa'));

echo '</pre>';