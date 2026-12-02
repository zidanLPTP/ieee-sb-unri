<?php

/**
 * Contoh berkas public/index.php untuk shared hosting cPanel (Zero-SSH).
 *
 * Salin isi folder public/ proyek ini ke direktori root domain (misal: /home/USER/ieeesb.unri.ac.id)
 * dan letakkan inti aplikasi Laravel di luar public_html (misal: /home/USER/ieeesb_app).
 * Sesuaikan nama folder "USER" dan "ieeesb_app" sesuai struktur akun cPanel Anda.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$jalurInti = dirname(__DIR__) . '/ieeesb_app';

if (file_exists($maintenance = $jalurInti . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $jalurInti . '/vendor/autoload.php';

/** @var Application $app */
$app = require_once $jalurInti . '/bootstrap/app.php';

$app->handleRequest(Request::capture());
