
<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    mysqli_begin_transaction($koneksi);

    // Ambil transaksi barang masuk
    $query = mysqli_query($koneksi, "
        SELECT id_barang, jumlah
        FROM barang_masuk
        WHERE id_masuk = $id
    ");

    if ($query && mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        $id_barang = (int) $data['id_barang'];
        $jumlah = (int) $data['jumlah'];

        // Periksa apakah barang masih terdaftar
        $cek = mysqli_query($koneksi, "
            SELECT stok
            FROM barang
            WHERE id_barang = $id_barang
        ");

        if ($cek && mysqli_num_rows($cek) > 0) {
            $barang = mysqli_fetch_assoc($cek);

            // Pastikan stok cukup untuk dikurangi
            if ((int)$barang['stok'] < $jumlah) {
                mysqli_rollback($koneksi);
                die("Stok tidak mencukupi. Transaksi tidak dihapus.");
            }

            $update = mysqli_query($koneksi, "
                UPDATE barang
                SET stok = stok - $jumlah
                WHERE id_barang = $id_barang
            ");

            if (!$update) {
                mysqli_rollback($koneksi);
                die("Gagal memperbarui stok barang.");
            }
        }

        // Hapus transaksi
        $hapus = mysqli_query($koneksi, "
            DELETE FROM barang_masuk
            WHERE id_masuk = $id
        ");

        if ($hapus) {
            mysqli_commit($koneksi);
            header("Location: barang_masuk.php");
            exit;
        }
    }

    mysqli_rollback($koneksi);
    echo "Transaksi gagal dihapus.";
} else {
    header("Location: barang_masuk.php");
    exit;
}
?>
