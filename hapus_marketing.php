
<?php
require_once "auth.php";
requirePageAccess();

include "koneksi.php";

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header("Location: marketing.php");
    exit;
}

$id = (int) $_GET['id'];
$isAdmin = ($_SESSION['role'] ?? '') === 'admin';

if ($isAdmin) {
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT foto FROM marketing WHERE id_marketing = ?"
    );
} else {
    $user_id = (int) $_SESSION['user_id'];
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT foto FROM marketing WHERE id_marketing = ? AND user_id = ?"
    );
}

if (!$stmt) {
    die("Gagal menyiapkan pencarian data marketing: " . mysqli_error($koneksi));
}

if ($isAdmin) {
    mysqli_stmt_bind_param($stmt, "i", $id);
} else {
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
}

if (!mysqli_stmt_execute($stmt)) {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal mencari data marketing: " . $error);
}

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$data) {
    header("Location: marketing.php");
    exit;
}

if ($isAdmin) {
    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM marketing WHERE id_marketing = ?"
    );
} else {
    $user_id = (int) $_SESSION['user_id'];
    $stmt = mysqli_prepare(
        $koneksi,
        "DELETE FROM marketing WHERE id_marketing = ? AND user_id = ?"
    );
}

if (!$stmt) {
    die("Gagal menyiapkan penghapusan data marketing: " . mysqli_error($koneksi));
}

if ($isAdmin) {
    mysqli_stmt_bind_param($stmt, "i", $id);
} else {
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
}

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) !== 1) {
        mysqli_stmt_close($stmt);
        header("Location: marketing.php");
        exit;
    }

    $foto = basename($data['foto']);
    $lokasi_foto = __DIR__ . "/uploads/marketing/" . $foto;

    if (is_file($lokasi_foto)) {
        unlink($lokasi_foto);
    }

    mysqli_stmt_close($stmt);
    header("Location: marketing.php");
    exit;

} else {
    $error = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    die("Gagal menghapus data marketing: " . $error);
}
?>
