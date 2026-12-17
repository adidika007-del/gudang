
<?php
include "koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM barang WHERE id_barang = '$id'
");

$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['id_kategori'];
    $satuan = $_POST['satuan'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "
        UPDATE barang SET
        kode_barang = '$kode',
        nama_barang = '$nama',
        id_kategori = '$kategori',
        satuan = '$satuan',
        stok = '$stok',
        harga = '$harga'
        WHERE id_barang = '$id'
    ");

    header("Location: data_barang.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
    <h1>Edit Barang</h1>

    <form method="POST">
        <label>Kode Barang</label><br>
        <input type="text" name="kode_barang"
        value="<?= htmlspecialchars($data['kode_barang']) ?>" required><br><br>

        <label>Nama Barang</label><br>
        <input type="text" name="nama_barang"
        value="<?= htmlspecialchars($data['nama_barang']) ?>" required><br><br>

        <label>Kategori</label><br>
        <select name="id_kategori" required>
            <?php
            $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
            while ($k = mysqli_fetch_assoc($kategori)) {
            ?>
                <option value="<?= $k['id_kategori'] ?>"
                <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </option>
            <?php } ?>
        </select><br><br>

        <label>Satuan</label><br>
        <input type="text" name="satuan"
        value="<?= htmlspecialchars($data['satuan']) ?>"><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok"
        value="<?= $data['stok'] ?>" required><br><br>

        <label>Harga</label><br>
        <input type="number" name="harga"
        value="<?= $data['harga'] ?>" required><br><br>

        <button type="submit" name="update">Update Barang</button>
    </form>

    <br>
    <a href="data_barang.php">Kembali</a>
</div>

</body>
</html>
