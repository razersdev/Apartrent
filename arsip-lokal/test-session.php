<?php

require_once __DIR__ . '/app/Core/Session.php';

Session::start();

echo '<pre>';

// Test menyimpan session
Session::set('user_id', 1);
Session::set('user_role', 'Administrator');

echo "=== SESSION DATA ===\n";
echo "User ID: ";
var_dump(Session::get('user_id'));

echo "User Role: ";
var_dump(Session::get('user_role'));

// Test regenerate
echo "\n=== SESSION REGENERATE ===\n";
Session::regenerate();

echo "Session berhasil diregenerasi.\n";

// Test menghapus session
Session::destroy();

echo "\n=== SESSION DESTROY ===\n";
var_dump(Session::get('user_id'));

echo '</pre>';