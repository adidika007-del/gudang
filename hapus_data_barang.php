
<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $query = mysqli_query($koneksi, "
        DELETE FROM barang
        WHERE id_barang = $id
    ");

    if ($query) {
        header("Location: data_barang.php");
        exit;
    } else {
        echo "Gagal menghapus barang: " . mysqli_error($koneksi);
    }
} else {
    echo "ID barang tidak ditemukan.";
}
?>
