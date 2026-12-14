<?php

/**
 * Titik masuk aplikasi di InfinityFree.
 *
 * Isi folder htdocs:
 *   index.php   berkas ini
 *   .htaccess   aturan rewrite Laravel
 *   build/      hasil `npm run build` (CSS & JS)
 *   core/       kode aplikasi, vendor/, dan storage/
 *
 * Folder core/ tidak boleh dibuka dari browser; aturannya ada di core/.htaccess.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$core = __DIR__.'/core';

if (file_exists($maintenance = $core.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $core.'/vendor/autoload.php';

/** @var Application $app */
$app = require_once $core.'/bootstrap/app.php';

// Folder publik aplikasi adalah htdocs, tempat berkas ini berada.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
