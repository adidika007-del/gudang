
<?php
require_once "auth.php";
requirePageAccess();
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
<?php
$pageTitle = 'Edit Barang';
include "layout/header.php";
?>
<div class="card">
    <div class="card-body">
    <form method="POST">
        <div class="mb-3">
        <label class="form-label">Kode Barang</label>
        <input type="text" name="kode_barang"
        class="form-control" value="<?= htmlspecialchars($data['kode_barang']) ?>" required>
        </div>
        <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input type="text" name="nama_barang"
        class="form-control" value="<?= htmlspecialchars($data['nama_barang']) ?>" required>
        </div>
        <div class="mb-3">
        <label class="form-label">Kategori</label>
        <select name="id_kategori" class="form-select" required>
            <?php
            $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
            while ($k = mysqli_fetch_assoc($kategori)) {
            ?>
                <option value="<?= $k['id_kategori'] ?>"
                <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </option>
            <?php } ?>
        </select>
        </div>
        <div class="mb-3">
        <label class="form-label">Satuan</label>
        <input type="text" name="satuan"
        class="form-control" value="<?= htmlspecialchars($data['satuan']) ?>">
        </div>
        <div class="mb-3">
        <label class="form-label">Stok</label>
        <input type="number" name="stok"
        class="form-control" value="<?= (int)$data['stok'] ?>" required>
        </div>
        <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga"
        class="form-control" value="<?= (int)$data['harga'] ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update Barang</button>
        <a href="data_barang.php" class="btn btn-outline-secondary">Kembali</a>
    </form>
    </div>
</div>
<?php include "layout/footer.php"; ?>
