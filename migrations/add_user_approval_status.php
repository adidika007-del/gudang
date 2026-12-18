<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../koneksi.php';

$column = mysqli_query($koneksi, "SHOW COLUMNS FROM users LIKE 'status_verifikasi'");

if (!$column) {
    fwrite(STDERR, "Gagal memeriksa status verifikasi akun: " . mysqli_error($koneksi) . PHP_EOL);
    exit(1);
}

if (mysqli_num_rows($column) > 0) {
    echo "Kolom users.status_verifikasi sudah tersedia." . PHP_EOL;
    exit;
}

$migration = mysqli_query($koneksi, "
    ALTER TABLE users
        ADD COLUMN status_verifikasi VARCHAR(20) NOT NULL DEFAULT 'disetujui' AFTER role
");

if (!$migration) {
    fwrite(STDERR, "Gagal menambahkan status verifikasi akun: " . mysqli_error($koneksi) . PHP_EOL);
    exit(1);
}

echo "Kolom users.status_verifikasi berhasil ditambahkan." . PHP_EOL;
