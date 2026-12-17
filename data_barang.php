
<?php
include "koneksi.php";

// Mengambil data barang dan kategori
$query = mysqli_query($koneksi, "
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    LEFT JOIN kategori
    ON barang.id_kategori = kategori.id_kategori
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include "sidebar.php"; ?>

<div class="main">
    <h1>Data Barang</h1>
    <a href="tambah_barang.php">+ Tambah Barang</a>
<br><br>
    <p>Daftar seluruh barang di gudang.</p>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Satuan</th>
            <th>Stok</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($data['kode_barang']) ?></td>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
            <td><?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></td>
            <td><?= htmlspecialchars($data['satuan'] ?? '-') ?></td>
            <td><?= $data['stok'] ?></td>
            <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>
            <td>
    <a href="edit_data_barang.php?id=<?= $data['id_barang'] ?>">Edit</a>

    |

    <a href="hapus_data_barang.php?id=<?= $data['id_barang'] ?>"
       onclick="return confirm('Yakin ingin menghapus barang ini?')">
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
