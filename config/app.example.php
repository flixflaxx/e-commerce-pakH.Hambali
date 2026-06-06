<?php

define('BASE_URL', $_ENV['BASE_URL'] ?? 'http://localhost/ecommerce');
define('APP_NAME', 'Toko Seragam Sekolah Pak H. Hambali');
define('UPLOAD_DIR', __DIR__ . '/../assets/images/products/');
define('MAX_FILE_SIZE', 2 * 1024 * 1024); // 2MB

// Info rekening untuk transfer manual
define('BANK_NAME',    'BCA');
define('BANK_ACCOUNT', '1234567890');
define('BANK_HOLDER',  'Pak H. Hambali');

// RajaOngkir
define('RAJAONGKIR_API_KEY',  'YOUR_RAJAONGKIR_API_KEY_HERE');
define('RAJAONGKIR_BASE_URL', 'https://api.rajaongkir.com/starter');
define('ORIGIN_CITY_ID',      116);  // Bogor
define('ORIGIN_CITY_NAME',    'Bogor');

// Duitku Payment Gateway
define('DUITKU_API_KEY',       'YOUR_DUITKU_API_KEY_HERE');
define('DUITKU_MERCHANT_CODE', $_ENV['DUITKU_MERCHANT_CODE'] ?? 'YOUR_MERCHANT_CODE_HERE');
define('DUITKU_SANDBOX',       true);
