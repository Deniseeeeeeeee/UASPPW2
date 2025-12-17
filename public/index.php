<?php

use Illuminate\Foundation\Application;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Maintenance Mode
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Autoload Composer
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';

/** 
 * ✅ Baris ini
 * Membuat instance HTTP Kernel Laravel
 */
$kernel = $app->make(Kernel::class);

// Tangkap request HTTP
$request = Request::capture();

// Jalankan request melalui kernel Laravel
$response = $kernel->handle($request);

// Kirim response ke browser
$response->send();

// Terminasi kernel
$kernel->terminate($request, $response);
