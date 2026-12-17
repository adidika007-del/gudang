
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID transaksi tidak valid.");
}

$id = (int) $_GET['id'];

mysqli_begin_transaction($koneksi);

try {

    // Mengambil transaksi barang keluar
    $query = mysqli_query($koneksi, "
        SELECT id_barang, jumlah
        FROM barang_keluar
        WHERE id_keluar = $id
        FOR UPDATE
    ");

    if (!$query) {
        throw new Exception("Gagal mengambil data transaksi.");
    }

    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        throw new Exception("Transaksi tidak ditemukan.");
    }

    $id_barang = (int) $data['id_barang'];
    $jumlah = (int) $data['jumlah'];

    // Memeriksa apakah barang masih tersedia
    $cek_barang = mysqli_query($koneksi, "
        SELECT id_barang
        FROM barang
        WHERE id_barang = $id_barang
        FOR UPDATE
    ");

    if (!$cek_barang) {
        throw new Exception("Gagal memeriksa data barang.");
    }

    // Jika barang masih ada, kembalikan stok
    if (mysqli_num_rows($cek_barang) > 0) {

        $update = mysqli_query($koneksi, "
            UPDATE barang
            SET stok = stok + $jumlah
            WHERE id_barang = $id_barang
        ");

        if (!$update) {
            throw new Exception("Gagal mengembalikan stok.");
        }
    }

    // Hapus transaksi meskipun data barang sudah tidak ada
    $hapus = mysqli_query($koneksi, "
        DELETE FROM barang_keluar
        WHERE id_keluar = $id
    ");

    if (!$hapus) {
        throw new Exception("Gagal menghapus transaksi.");
    }

    mysqli_commit($koneksi);

    header("Location: barang_keluar.php");
    exit;

} catch (Exception $e) {

    mysqli_rollback($koneksi);

    echo "<script>
        alert(" . json_encode($e->getMessage()) . ");
        window.location.href = 'barang_keluar.php';
    </script>";
    exit;
}
?>
