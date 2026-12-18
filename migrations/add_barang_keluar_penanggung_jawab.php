<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../koneksi.php';

$column = mysqli_query($koneksi, "SHOW COLUMNS FROM barang_keluar LIKE 'penanggung_jawab'");

if (!$column) {
    fwrite(STDERR, "Gagal memeriksa penanggung jawab barang keluar: " . mysqli_error($koneksi) . PHP_EOL);
    exit(1);
}

if (mysqli_num_rows($column) > 0) {
    echo "Kolom barang_keluar.penanggung_jawab sudah tersedia." . PHP_EOL;
    exit;
}

$migration = mysqli_query($koneksi, "
    ALTER TABLE barang_keluar
        ADD COLUMN penanggung_jawab VARCHAR(100) NOT NULL DEFAULT '' AFTER tanggal
");

if (!$migration) {
    fwrite(STDERR, "Gagal menambahkan penanggung jawab barang keluar: " . mysqli_error($koneksi) . PHP_EOL);
    exit(1);
}

echo "Kolom barang_keluar.penanggung_jawab berhasil ditambahkan." . PHP_EOL;
