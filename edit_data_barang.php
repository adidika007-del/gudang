
<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

$satuanPilihan = ['kg', 'pcs', 'box'];

$id = $_GET['id'];

$query = mysqli_query($koneksi, "
    SELECT * FROM barang WHERE id_barang = '$id'
");

$data = mysqli_fetch_assoc($query);
$satuanForm = strtolower(trim($data['satuan'] ?? ''));
$pesan = '';

if (isset($_POST['update'])) {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['id_kategori'];
    $satuanForm = is_string($_POST['satuan'] ?? null)
        ? strtolower(trim($_POST['satuan']))
        : '';
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    if (!in_array($satuanForm, $satuanPilihan, true)) {
        $pesan = "Pilih satuan kg, pcs, atau box.";
    } else {
        $update = mysqli_query($koneksi, "
            UPDATE barang SET
            kode_barang = '$kode',
            nama_barang = '$nama',
            id_kategori = '$kategori',
            satuan = '$satuanForm',
            stok = '$stok',
            harga = '$harga'
            WHERE id_barang = '$id'
        ");

        if ($update) {
            header("Location: data_barang.php");
            exit;
        }

        $pesan = "Gagal memperbarui barang: " . mysqli_error($koneksi);
    }
}
?>
<?php
$pageTitle = 'Edit Barang';
include "layout/header.php";
?>
<div class="card">
    <div class="card-body">
    <?php if ($pesan !== '') { ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan) ?></div>
    <?php } ?>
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
        <label for="satuan" class="form-label">Satuan</label>
        <select name="satuan" id="satuan" class="form-select" required>
            <option value="">Pilih Satuan</option>
            <?php foreach ($satuanPilihan as $pilihan) { ?>
                <option value="<?= $pilihan ?>" <?= $satuanForm === $pilihan ? 'selected' : '' ?>>
                    <?= $pilihan ?>
                </option>
            <?php } ?>
        </select>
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
