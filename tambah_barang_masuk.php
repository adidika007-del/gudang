
<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {
    $nama_barang = trim($_POST['nama_barang']);
    $jumlah = (int) $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    // Mencari ID barang berdasarkan nama
    $stmt = mysqli_prepare($koneksi,
        "SELECT id_barang FROM barang WHERE nama_barang = ?"
    );

    mysqli_stmt_bind_param($stmt, "s", $nama_barang);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $barang_data = mysqli_fetch_assoc($hasil);

    if (!$barang_data) {
        $pesan = "Nama barang belum terdaftar di Data Barang!";
    } elseif ($jumlah < 1) {
        $pesan = "Jumlah barang harus lebih dari 0!";
    } elseif (empty($tanggal)) {
        $pesan = "Tanggal harus diisi!";
    } else {
        $id_barang = $barang_data['id_barang'];

        mysqli_begin_transaction($koneksi);

        $simpan = mysqli_query($koneksi, "
            INSERT INTO barang_masuk
            (id_barang, jumlah, tanggal)
            VALUES ('$id_barang', '$jumlah', '$tanggal')
        ");

        $update = mysqli_query($koneksi, "
            UPDATE barang
            SET stok = stok + $jumlah
            WHERE id_barang = '$id_barang'
        ");

        if ($simpan && $update) {
            mysqli_commit($koneksi);
            header("Location: barang_masuk.php");
            exit;
        } else {
            mysqli_rollback($koneksi);
            $pesan = "Gagal menyimpan barang masuk!";
        }
    }
}

$barang = mysqli_query($koneksi,
    "SELECT nama_barang FROM barang ORDER BY nama_barang ASC"
);
?>
<?php
$pageTitle = 'Tambah Barang Masuk';
include "layout/header.php";
?>
<div class="card">
    <div class="card-body">
    <?php if ($pesan != "") { ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php } ?>

    <form method="POST">
        <div class="mb-3">
        <label class="form-label">Nama Barang</label>
        <input
            class="form-control"
            type="text"
            name="nama_barang"
            list="daftar_barang"
            placeholder="Ketik nama barang..."
            autocomplete="off"
            required
        >

        <datalist id="daftar_barang">
            <?php while ($data = mysqli_fetch_assoc($barang)) { ?>
                <option value="<?= htmlspecialchars($data['nama_barang']) ?>">
            <?php } ?>
        </datalist>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah Masuk</label>
            <input class="form-control" type="number" name="jumlah" min="1" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Masuk</label>
            <input class="form-control" type="date" name="tanggal" required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Barang Masuk</button>
        <a href="barang_masuk.php" class="btn btn-outline-secondary">Kembali</a>
    </form>
    </div>
</div>
<?php include "layout/footer.php"; ?>
