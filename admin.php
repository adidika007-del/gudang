
<?php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

include "koneksi.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$nama = "Administrator";
$role = "admin";

$query = mysqli_query($koneksi, "INSERT INTO users 
(username, password, nama_lengkap, role)
VALUES ('$username', '$password', '$nama', '$role')");

if ($query) {
    echo "Akun admin berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . mysqli_error($koneksi);
}
?>
