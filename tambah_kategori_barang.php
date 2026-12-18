
<?php
require_once "auth.php";
requirePageAccess();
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
<?php
$pageTitle = 'Tambah Kategori Barang';
include "layout/header.php";
?>
<div class="card">
    <div class="card-body">
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input class="form-control" type="text" name="nama_kategori" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Kategori</button>
        <a href="kategori_barang.php" class="btn btn-outline-secondary">Kembali</a>
    </form>
    </div>
</div>
<?php include "layout/footer.php"; ?>
