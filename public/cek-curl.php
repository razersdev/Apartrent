<?php
echo 'PHP Version: ' . PHP_VERSION . '<br>';
echo 'Loaded php.ini: ' . php_ini_loaded_file() . '<br>';
echo 'cURL: ' . (function_exists('curl_init') ? 'AKTIF' : 'TIDAK AKTIF');