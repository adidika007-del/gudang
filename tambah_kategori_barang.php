
<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string(
        $koneksi,
        $_POST['nama_kategori']
    );

    $query = mysqli_query($koneksi, "
        INSERT INTO kategori (nama_kategori)
        VALUES ('$nama')
    ");

    if ($query) {
        header("Location: kategori_barang.php");
        exit;
    } else {
        echo "Gagal menambahkan kategori: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kategori Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
    <h1>Tambah Kategori Barang</h1>

    <form method="POST">
        <label>Nama Kategori</label><br>
        <input type="text" name="nama_kategori" required>
        <br><br>

        <button type="submit" name="simpan">
            Simpan Kategori
        </button>
    </form>

    <br>
    <a href="kategori_barang.php">Kembali ke Kategori Barang</a>
</div>

</body>
</html>
