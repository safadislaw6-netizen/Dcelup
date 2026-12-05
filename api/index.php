<?php

// Buat folder cache view sementara di /tmp
if (!is_dir('/tmp/views')) {
    mkdir('/tmp/views', 0755, true);
}

// Salin database SQLite ke /tmp agar bisa dibaca & ditulis di Vercel
$sourceDb = __DIR__ . '/../database/database.sqlite';
$tmpDb = '/tmp/database.sqlite';

if (!file_exists($tmpDb) && file_exists($sourceDb)) {
    copy($sourceDb, $tmpDb);
    chmod($tmpDb, 0666);
}

require __DIR__ . '/../public/index.php';
