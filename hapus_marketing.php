
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: marketing.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = mysqli_prepare(
    $koneksi,
    "SELECT foto FROM marketing WHERE id_marketing = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: marketing.php");
    exit;
}

$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM marketing WHERE id_marketing = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {

    $foto = basename($data['foto']);
    $lokasi_foto = __DIR__ . "/uploads/marketing/" . $foto;

    if (is_file($lokasi_foto)) {
        unlink($lokasi_foto);
    }

    mysqli_stmt_close($stmt);
    header("Location: marketing.php");
    exit;

} else {
    mysqli_stmt_close($stmt);
    die("Gagal menghapus data marketing.");
}
?>
