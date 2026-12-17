
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Menghitung jumlah barang
$total_barang = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM barang")
)['total'];

// Menghitung total stok
$total_stok = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COALESCE(SUM(stok), 0) AS total FROM barang")
)['total'];

// Menghitung transaksi barang masuk
$total_masuk = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM barang_masuk")
)['total'];

// Menghitung transaksi barang keluar
$total_keluar = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM barang_keluar")
)['total'];
?>
<?php
$pageTitle = 'Dashboard';
include "layout/header.php";
?>
<p class="text-body-secondary">Selamat datang di sistem manajemen gudang.</p>
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner"><h3><?= (int)$total_barang ?></h3><p>Total Barang</p></div>
            <i class="small-box-icon bi bi-box-seam"></i>
            <a href="data_barang.php" class="small-box-footer link-light link-underline-opacity-0">Lihat data barang <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner"><h3><?= (int)$total_stok ?></h3><p>Stok Tersedia</p></div>
            <i class="small-box-icon bi bi-boxes"></i>
            <a href="data_barang.php" class="small-box-footer link-light link-underline-opacity-0">Lihat stok <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner"><h3><?= (int)$total_masuk ?></h3><p>Transaksi Barang Masuk</p></div>
            <i class="small-box-icon bi bi-box-arrow-in-down"></i>
            <a href="barang_masuk.php" class="small-box-footer link-dark link-underline-opacity-0">Lihat transaksi <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner"><h3><?= (int)$total_keluar ?></h3><p>Transaksi Barang Keluar</p></div>
            <i class="small-box-icon bi bi-box-arrow-up"></i>
            <a href="barang_keluar.php" class="small-box-footer link-light link-underline-opacity-0">Lihat transaksi <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>
