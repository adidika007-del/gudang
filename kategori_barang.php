
<?php
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kategori Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "sidebar.php"; ?>

<div class="main">
    <h1>Kategori Barang</h1>

    <a href="tambah_kategori_barang.php">+ Tambah Kategori</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama Kategori</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($data['nama_kategori']) ?></td>
            <td>
    <a href="hapus_kategori_barang.php?id=<?= $data['id_kategori'] ?>"
       onclick="return confirm('Yakin ingin menghapus kategori ini?')">
       Hapus
    </a>
</td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="index.php">Kembali ke Dashboard</a>
</div>

</body>
</html>
