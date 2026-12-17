
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "koneksi.php";

if (isset($_POST['simpan'])) {

    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['id_kategori'];
    $satuan = $_POST['satuan'];
    $stok = $_POST['stok'];

    // Hilangkan tulisan Rp dan tanda titik
    $harga = (int) preg_replace('/[^0-9]/', '', $_POST['harga']);

    $query = mysqli_query($koneksi, "
        INSERT INTO barang
        (kode_barang, nama_barang, id_kategori, satuan, stok, harga)
        VALUES
        ('$kode', '$nama', '$kategori', '$satuan', '$stok', '$harga')
    ");

    if ($query) {
        header("Location: data_barang.php");
        exit;
    } else {
        echo "Gagal menambahkan barang: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
    <h1>Tambah Barang</h1>

    <form method="POST">

        <label>Kode Barang</label><br>
        <input type="text" name="kode_barang" required><br><br>

        <label>Nama Barang</label><br>
        <input type="text" name="nama_barang" required><br><br>

        <label>Kategori</label><br>
        <select name="id_kategori">
            <option value="">Pilih Kategori</option>

            <?php
            $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

            while ($k = mysqli_fetch_assoc($kategori)) {
            ?>
                <option value="<?= $k['id_kategori'] ?>">
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </option>
            <?php } ?>

        </select><br><br>

        <label>Satuan</label><br>
        <input type="text" name="satuan" placeholder="Contoh: Pcs, Box, Kg"><br><br>

        <label>Stok</label><br>
        <input type="number" name="stok" min="0" value="0" required><br><br>

        <label>Harga</label><br>
        <input
            type="text"
            name="harga"
            id="harga"
            value="0"
            inputmode="numeric"
            required
        >
        <br><br>

        <button type="submit" name="simpan">Simpan Barang</button>

    </form>

    <br>
    <a href="data_barang.php">Kembali ke Data Barang</a>
</div>

<script>
const hargaInput = document.getElementById('harga');

hargaInput.addEventListener('input', function () {
    let angka = this.value.replace(/\D/g, '');

    if (angka === '') {
        this.value = '';
        return;
    }

    this.value = 'Rp ' + Number(angka).toLocaleString('id-ID');
});
</script>

</body>
</html>
