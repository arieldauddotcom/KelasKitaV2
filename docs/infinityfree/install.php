<?php

/**
 * Pemasang sekali pakai untuk KelasKita di InfinityFree.
 *
 * 1. Buka https://DOMAIN-ANDA/install.php?token=TOKEN
 * 2. Tambahkan &seed=1 kalau ingin mengisi data demo.
 * 3. Hapus berkas ini setelah selesai.
 *
 * TOKEN ada di BUILD-INFO.txt di dalam paket.
 */

$token = '__TOKEN__';

if (! hash_equals($token, (string) ($_GET['token'] ?? ''))) {
    http_response_code(403);
    exit('Token salah. Pakai ?token=... sesuai BUILD-INFO.txt.');
}

$core = __DIR__.'/core';

require $core.'/vendor/autoload.php';

/** @var \Illuminate\Foundation\Application $app */
$app = require_once $core.'/bootstrap/app.php';
$app->usePublicPath(__DIR__);

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

header('Content-Type: text/plain; charset=utf-8');

echo "PHP ".PHP_VERSION."\n";
echo "Lingkungan: ".config('app.env')."\n";
echo "Database: ".config('database.default')." @ ".config('database.connections.'.config('database.default').'.host')."\n\n";

try {
    Illuminate\Support\Facades\DB::connection()->getPdo();
    echo "[ok] koneksi database\n";
} catch (Throwable $e) {
    echo "[gagal] koneksi database: ".$e->getMessage()."\n";
    echo "\nPeriksa DB_HOST, DB_DATABASE, DB_USERNAME, dan DB_PASSWORD di core/.env.\n";
    exit(1);
}

$commands = [['migrate', ['--force' => true]]];

if (($_GET['seed'] ?? '') === '1') {
    $commands[] = ['db:seed', ['--force' => true]];
}

foreach ($commands as [$command, $options]) {
    echo "\n> artisan $command\n";
    $status = $kernel->call($command, $options);
    echo $kernel->output();
    echo $status === 0 ? "[ok]\n" : "[gagal] kode $status\n";
}

echo "\nSelesai. Hapus install.php sekarang.\n";
