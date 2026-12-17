<?php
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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang Keluar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="main">
    <h1>Tambah Barang Keluar</h1>

    <?php if ($pesan != "") { ?>
        <p><?= htmlspecialchars($pesan) ?></p>
    <?php } ?>

    <form method="POST">
        <label>Nama Barang</label><br>
        <select name="id_barang" required>
            <option value="">Pilih Barang</option>
            <?php while ($data = mysqli_fetch_assoc($barang)) { ?>
                <option value="<?= $data['id_barang'] ?>">
                    <?= htmlspecialchars($data['nama_barang']) ?>
                    (Stok: <?= $data['stok'] ?>)
                </option>
            <?php } ?>
        </select>

        <br><br>

        <label>Jumlah Keluar</label><br>
        <input type="number" name="jumlah" min="1" required>

        <br><br>

        <label>Tanggal Keluar</label><br>
        <input type="date" name="tanggal" required>

        <br><br>

        <button type="submit" name="simpan">Simpan Barang Keluar</button>
    </form>

    <br>
    <a href="barang_keluar.php">Kembali</a>
</div>

</body>
</html>