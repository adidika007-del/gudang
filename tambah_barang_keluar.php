<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {
    $id_barang = (int) $_POST['id_barang'];
    $jumlah = (int) $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    if ($jumlah <= 0) {
        $pesan = "Jumlah harus lebih dari 0.";
    } else {
        mysqli_begin_transaction($koneksi);

        $cek = mysqli_query($koneksi, "
            SELECT stok FROM barang
            WHERE id_barang = $id_barang
            FOR UPDATE
        ");

        $data = mysqli_fetch_assoc($cek);

        if (!$data) {
            mysqli_rollback($koneksi);
            $pesan = "Barang tidak ditemukan.";
        } elseif ($data['stok'] < $jumlah) {
            mysqli_rollback($koneksi);
            $pesan = "Stok tidak mencukupi. Stok tersedia: " . $data['stok'];
        } else {
            $simpan = mysqli_query($koneksi, "
                INSERT INTO barang_keluar (id_barang, jumlah, tanggal)
                VALUES ($id_barang, $jumlah, '$tanggal')
            ");

            $update = mysqli_query($koneksi, "
                UPDATE barang
                SET stok = stok - $jumlah
                WHERE id_barang = $id_barang
            ");

            if ($simpan && $update) {
                mysqli_commit($koneksi);
                header("Location: barang_keluar.php");
                exit;
            } else {
                mysqli_rollback($koneksi);
                $pesan = "Gagal menyimpan: " . mysqli_error($koneksi);
            }
        }
    }
}

$barang = mysqli_query($koneksi, "
    SELECT * FROM barang ORDER BY nama_barang ASC
");
?>
<?php
$pageTitle = 'Tambah Barang Keluar';
include "layout/header.php";
?>
<div class="card">
    <div class="card-body">
    <?php if ($pesan != "") { ?>
        <div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan) ?></div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <select class="form-select" name="id_barang" required>
            <option value="">Pilih Barang</option>
            <?php while ($data = mysqli_fetch_assoc($barang)) { ?>
                <option value="<?= $data['id_barang'] ?>">
                    <?= htmlspecialchars($data['nama_barang']) ?>
                    (Stok: <?= $data['stok'] ?>)
                </option>
            <?php } ?>
        </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah Keluar</label>
            <input class="form-control" type="number" name="jumlah" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Keluar</label>
            <input class="form-control" type="date" name="tanggal" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Barang Keluar</button>
        <a href="barang_keluar.php" class="btn btn-outline-secondary">Kembali</a>
    </form>
    </div>
</div>
<?php include "layout/footer.php"; ?>