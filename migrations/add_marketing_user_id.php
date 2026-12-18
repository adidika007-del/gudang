<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once __DIR__ . '/../koneksi.php';

$column = mysqli_query($koneksi, "SHOW COLUMNS FROM marketing LIKE 'user_id'");

if (!$column) {
    fwrite(STDERR, "Gagal memeriksa kolom pemilik marketing: " . mysqli_error($koneksi) . PHP_EOL);
    exit(1);
}

if (mysqli_num_rows($column) > 0) {
    echo "Kolom marketing.user_id sudah tersedia." . PHP_EOL;
    exit;
}

$migration = mysqli_query($koneksi, "
    ALTER TABLE marketing
        ADD COLUMN user_id INT(11) NULL DEFAULT NULL AFTER id_marketing,
        ADD INDEX idx_marketing_user_id (user_id),
        ADD CONSTRAINT fk_marketing_user
            FOREIGN KEY (user_id) REFERENCES users (id)
            ON DELETE SET NULL
            ON UPDATE CASCADE
");

if (!$migration) {
    fwrite(STDERR, "Gagal menambahkan pemilik marketing: " . mysqli_error($koneksi) . PHP_EOL);
    exit(1);
}

echo "Kolom pemilik marketing berhasil ditambahkan." . PHP_EOL;
