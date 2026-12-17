
<?php
$halaman = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h2>Admin</h2>
    <p class="subtitle">Management Admin</p>

    <a href="index.php" class="<?= $halaman == 'index.php' ? 'active' : '' ?>">Kelola Data</a>
    <a href="data_barang.php" class="<?= $halaman == 'data_barang.php' ? 'active' : '' ?>">Data Barang</a>
    <a href="kategori_barang.php" class="<?= $halaman == 'kategori_barang.php' ? 'active' : '' ?>">Kategori Barang</a>
    <a href="barang_masuk.php" class="<?= $halaman == 'barang_masuk.php' ? 'active' : '' ?>">Barang Masuk</a>
    <a href="barang_keluar.php" class="<?= $halaman == 'barang_keluar.php' ? 'active' : '' ?>">Barang Keluar</a>
    <a href="laporan.php" class="<?= $halaman == 'laporan.php' ? 'active' : '' ?>">Laporan</a>
    <a href="marketing.php" class="<?= $halaman == 'marketing.php' ? 'active' : '' ?>">Marketing</a>
    <a href="pengaturan.php" class="<?= $halaman == 'pengaturan.php' ? 'active' : '' ?>">Pengaturan</a>
</div>
