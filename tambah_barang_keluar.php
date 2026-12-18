<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {
    $id_barang = (int) ($_POST['id_barang'] ?? 0);
    $jumlah = (int) ($_POST['jumlah'] ?? 0);
    $tanggal = is_string($_POST['tanggal'] ?? null) ? trim($_POST['tanggal']) : '';
    $penanggung_jawab = is_string($_POST['penanggung_jawab'] ?? null)
        ? trim($_POST['penanggung_jawab'])
        : '';
    $tanggalValid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)
        && checkdate(
            (int) substr($tanggal, 5, 2),
            (int) substr($tanggal, 8, 2),
            (int) substr($tanggal, 0, 4)
        );

    if ($id_barang <= 0 || $jumlah <= 0 || !$tanggalValid || $penanggung_jawab === '') {
        $pesan = "Nama barang, jumlah, tanggal, dan penanggung jawab wajib diisi dengan benar.";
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
            $stmt = mysqli_prepare(
                $koneksi,
                "INSERT INTO barang_keluar (id_barang, jumlah, tanggal, penanggung_jawab)
                 VALUES (?, ?, ?, ?)"
            );

            if (!$stmt) {
                mysqli_rollback($koneksi);
                $pesan = "Gagal menyiapkan penyimpanan barang keluar: " . mysqli_error($koneksi);
            } else {
                mysqli_stmt_bind_param($stmt, "iiss", $id_barang, $jumlah, $tanggal, $penanggung_jawab);
                $simpan = mysqli_stmt_execute($stmt);
                $errorSimpan = $simpan ? '' : mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);

                $update = $simpan && mysqli_query($koneksi, "
                    UPDATE barang
                    SET stok = stok - $jumlah
                    WHERE id_barang = $id_barang
                ");

                if ($simpan && $update) {
                    mysqli_commit($koneksi);
                    header("Location: barang_keluar.php");
                    exit;
                }

                $error = $simpan ? mysqli_error($koneksi) : $errorSimpan;
                mysqli_rollback($koneksi);
                $pesan = "Gagal menyimpan barang keluar: " . $error;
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
            <label for="penanggung_jawab" class="form-label">Penanggung Jawab</label>
            <input
                class="form-control"
                type="text"
                name="penanggung_jawab"
                id="penanggung_jawab"
                maxlength="100"
                value="<?= htmlspecialchars($_SESSION['nama_lengkap'] ?? '') ?>"
                required
            >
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