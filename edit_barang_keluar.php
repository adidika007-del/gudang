
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID transaksi tidak valid.");
}

$id = (int) $_GET['id'];
$pesan = "";

// Mengambil data transaksi lama
$query = mysqli_query($koneksi, "
    SELECT * FROM barang_keluar
    WHERE id_keluar = $id
");

$data = mysqli_fetch_assoc($query);

if (!$data) {
    die("Data barang keluar tidak ditemukan.");
}

// Proses menyimpan perubahan
if (isset($_POST['simpan'])) {

    $id_barang_baru = (int) $_POST['id_barang'];
    $jumlah_baru = (int) $_POST['jumlah'];
    $tanggal_baru = $_POST['tanggal'];

    if ($id_barang_baru <= 0 || $jumlah_baru <= 0 || empty($tanggal_baru)) {
        $pesan = "Semua data harus diisi dengan benar.";
    } else {

        mysqli_begin_transaction($koneksi);

        try {

            // Kunci transaksi lama
            $lama = mysqli_query($koneksi, "
                SELECT * FROM barang_keluar
                WHERE id_keluar = $id
                FOR UPDATE
            ");

            $transaksi_lama = mysqli_fetch_assoc($lama);

            if (!$transaksi_lama) {
                throw new Exception("Transaksi tidak ditemukan.");
            }

            $id_barang_lama = (int) $transaksi_lama['id_barang'];
            $jumlah_lama = (int) $transaksi_lama['jumlah'];

            // Kunci data stok barang lama dan baru
            $daftar_id = array_unique([$id_barang_lama, $id_barang_baru]);
            sort($daftar_id);

            $stok_barang = [];

            foreach ($daftar_id as $barang_id) {
                $cek = mysqli_query($koneksi, "
                    SELECT stok FROM barang
                    WHERE id_barang = $barang_id
                    FOR UPDATE
                ");

                $hasil = mysqli_fetch_assoc($cek);

                if (!$hasil) {
                    throw new Exception("Barang tidak ditemukan.");
                }

                $stok_barang[$barang_id] = (int) $hasil['stok'];
            }

            // Stok lama dikembalikan sementara
            $stok_tersedia = $stok_barang[$id_barang_baru];

            if ($id_barang_lama == $id_barang_baru) {
                $stok_tersedia += $jumlah_lama;
            }

            // Periksa stok untuk transaksi baru
            if ($stok_tersedia < $jumlah_baru) {
                throw new Exception("Stok tidak mencukupi untuk transaksi baru.");
            }

            // Kembalikan stok transaksi lama
            $update_lama = mysqli_query($koneksi, "
                UPDATE barang
                SET stok = stok + $jumlah_lama
                WHERE id_barang = $id_barang_lama
            ");

            if (!$update_lama) {
                throw new Exception("Gagal mengembalikan stok lama.");
            }

            // Kurangi stok barang transaksi baru
            $update_baru = mysqli_query($koneksi, "
                UPDATE barang
                SET stok = stok - $jumlah_baru
                WHERE id_barang = $id_barang_baru
            ");

            if (!$update_baru) {
                throw new Exception("Gagal memperbarui stok baru.");
            }

            // Simpan perubahan transaksi
            $stmt = mysqli_prepare($koneksi, "
                UPDATE barang_keluar
                SET id_barang = ?, jumlah = ?, tanggal = ?
                WHERE id_keluar = ?
            ");

            mysqli_stmt_bind_param(
                $stmt,
                "iisi",
                $id_barang_baru,
                $jumlah_baru,
                $tanggal_baru,
                $id
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception("Gagal menyimpan perubahan transaksi.");
            }

            mysqli_commit($koneksi);

            header("Location: barang_keluar.php");
            exit;

        } catch (Exception $e) {

            mysqli_rollback($koneksi);
            $pesan = $e->getMessage();
        }
    }
}

// Mengambil daftar barang
$barang = mysqli_query($koneksi, "
    SELECT * FROM barang
    ORDER BY nama_barang ASC
");
?>
<?php
$pageTitle = 'Edit Barang Keluar';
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
        <select name="id_barang" class="form-select" required>
            <option value="">-- Pilih Barang --</option>

            <?php while ($b = mysqli_fetch_assoc($barang)) { ?>
                <option value="<?= (int)$b['id_barang'] ?>"
                    <?= (int)$b['id_barang'] == (int)$data['id_barang'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($b['nama_barang']) ?>
                </option>
            <?php } ?>

        </select>
        </div>
        <div class="mb-3">
        <label class="form-label">Jumlah Keluar</label>
        <input class="form-control" type="number" name="jumlah"
               min="1"
               value="<?= (int)$data['jumlah'] ?>"
               required>
        </div>
        <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input class="form-control" type="date" name="tanggal"
               value="<?= htmlspecialchars($data['tanggal']) ?>"
               required>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
        <a href="barang_keluar.php" class="btn btn-outline-secondary">Batal</a>
    </form>
    </div>
</div>
<?php include "layout/footer.php"; ?>
