<?php

$_ENV['VERCEL'] = '1';
$_SERVER['VERCEL'] = '1';

// Buat direktori sementara di /tmp untuk penyimpanan cache, sessions, views, logs, uploads
$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
    '/tmp/storage/fonts',
    '/tmp/storage/app/public',
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Setup SQLite database di /tmp agar bisa dibaca dan ditulis (writable)
$sourceDb = __DIR__ . '/../database/database.sqlite';
$targetDb = '/tmp/database.sqlite';
$markerFile = '/tmp/database.sqlite.source_hash';

if (file_exists($sourceDb)) {
    $sourceHash = md5_file($sourceDb);
    $currentHash = file_exists($markerFile) ? trim((string) file_get_contents($markerFile)) : '';

    if (!file_exists($targetDb) || filesize($targetDb) < 10000 || $currentHash !== $sourceHash) {
        copy($sourceDb, $targetDb);
        file_put_contents($markerFile, $sourceHash);
    }
} elseif (!file_exists($targetDb)) {
    touch($targetDb);
}

$_ENV['DB_DATABASE'] = $targetDb;
$_SERVER['DB_DATABASE'] = $targetDb;
putenv("DB_DATABASE={$targetDb}");

// Teruskan penanganan request ke public/index.php Laravel
require __DIR__ . '/../public/index.php';
