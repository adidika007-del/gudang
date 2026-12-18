
<?php
require_once "auth.php";
requirePageAccess();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "koneksi.php";

$satuanPilihan = ['kg', 'pcs', 'box'];
$satuan = '';
$pesan = '';

if (isset($_POST['simpan'])) {

    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $kategori = $_POST['id_kategori'];
    $satuan = is_string($_POST['satuan'] ?? null)
        ? strtolower(trim($_POST['satuan']))
        : '';
    $stok = $_POST['stok'];

    // Hilangkan tulisan Rp dan tanda titik
    $harga = (int) preg_replace('/[^0-9]/', '', $_POST['harga']);

    if (!in_array($satuan, $satuanPilihan, true)) {
        $pesan = "Pilih satuan kg, pcs, atau box.";
    } else {
        $query = mysqli_query($koneksi, "
            INSERT INTO barang
            (kode_barang, nama_barang, id_kategori, satuan, stok, harga)
            VALUES
            ('$kode', '$nama', '$kategori', '$satuan', '$stok', '$harga')
        ");

        if ($query) {
            header("Location: data_barang.php");
            exit;
        }

        $pesan = "Gagal menambahkan barang: " . mysqli_error($koneksi);
    }
}
?>
<?php
$pageTitle = 'Tambah Barang';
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
            <input class="form-control" type="text" name="kode_barang" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input class="form-control" type="text" name="nama_barang" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select class="form-select" name="id_kategori">
            <option value="">Pilih Kategori</option>

            <?php
            $kategori = mysqli_query($koneksi, "SELECT * FROM kategori");

            while ($k = mysqli_fetch_assoc($kategori)) {
            ?>
                <option value="<?= $k['id_kategori'] ?>">
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                </option>
            <?php } ?>

            </select>
        </div>
        <div class="mb-3">
            <label for="satuan" class="form-label">Satuan</label>
            <select class="form-select" name="satuan" id="satuan" required>
                <option value="">Pilih Satuan</option>
                <?php foreach ($satuanPilihan as $pilihan) { ?>
                    <option value="<?= $pilihan ?>" <?= $satuan === $pilihan ? 'selected' : '' ?>>
                        <?= $pilihan ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input class="form-control" type="number" name="stok" min="0" value="0" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input class="form-control" type="text" name="harga" id="harga" value="0" inputmode="numeric" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Barang</button>
        <a href="data_barang.php" class="btn btn-outline-secondary">Kembali</a>
    </form>
    </div>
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

<?php include "layout/footer.php"; ?>
