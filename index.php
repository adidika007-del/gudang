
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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Gudang</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <header>
        <div>
            <h1>Admin Management</h1>
            <p>Selamat datang di sistem manajemen</p>
        </div>
        <a href="logout.php" class="admin">Logout</a>
    </header>

    <div class="cards">

        <div class="card">
            <p>Total Barang</p>
            <h2><?= $total_barang ?></h2>
        </div>

        <div class="card">
            <p>Stok Tersedia</p>
            <h2><?= $total_stok ?></h2>
        </div>

        <div class="card">
            <p>Barang Masuk</p>
            <h2><?= $total_masuk ?></h2>
        </div>

        <div class="card">
            <p>Barang Keluar</p>
            <h2><?= $total_keluar ?></h2>
        </div>

    </div>

</div>

</body>
</html>
