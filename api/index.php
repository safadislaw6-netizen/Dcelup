<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// 1. Buat folder cache view sementara di /tmp
if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

// 2. Siapkan database SQLite di /tmp
$sourceDb = __DIR__ . '/../database/database.sqlite';
$tmpDb = '/tmp/database.sqlite';

if (!file_exists($tmpDb)) {
    if (file_exists($sourceDb) && filesize($sourceDb) > 0) {
        copy($sourceDb, $tmpDb);
    } else {
        touch($tmpDb);
    }
    chmod($tmpDb, 0666);
}

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

// 3. Jalankan migrate & seed otomatis sekali saat server mulai
if (!file_exists('/tmp/.db_migrated')) {
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->call('migrate', ['--force' => true]);
    try {
        $kernel->call('db:seed', ['--force' => true]);
    } catch (\Throwable $e) {
        // Lewati jika tidak ada seeder atau data sudah terisi
    }
    touch('/tmp/.db_migrated');
}

$app->handleRequest(Request::capture());
