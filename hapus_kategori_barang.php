<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

$id = (int) $_GET['id'];

$query = mysqli_query($koneksi, "
    DELETE FROM kategori
    WHERE id_kategori = $id
");

if ($query) {
    header("Location: kategori_barang.php");
    exit;
} else {
    echo "Gagal menghapus kategori: " . mysqli_error($koneksi);
}
?>