
<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

$pesan = "";
$id_barang_form = 0;

if (isset($_POST['simpan'])) {
    $id_barang = (int) ($_POST['id_barang'] ?? 0);
    $id_barang_form = $id_barang;
    $jumlah = (int) $_POST['jumlah'];
    $tanggal = is_string($_POST['tanggal'] ?? null) ? trim($_POST['tanggal']) : '';
    $tanggalValid = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)
        && checkdate(
            (int) substr($tanggal, 5, 2),
            (int) substr($tanggal, 8, 2),
            (int) substr($tanggal, 0, 4)
        );

    if ($id_barang < 1) {
        $pesan = "Pilih barang dari Data Barang.";
    } elseif ($jumlah < 1) {
        $pesan = "Jumlah barang harus lebih dari 0!";
    } elseif (!$tanggalValid) {
        $pesan = "Tanggal masuk tidak valid.";
    } else {
        $stmt = mysqli_prepare($koneksi, "SELECT id_barang FROM barang WHERE id_barang = ?");
        if (!$stmt) {
            die("Gagal menyiapkan pemeriksaan barang: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, "i", $id_barang);
        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            die("Gagal memeriksa barang: " . $error);
        }

        $barang_data = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$barang_data) {
            $pesan = "Barang tidak ditemukan di Data Barang.";
        } else {
            $stmtSimpan = mysqli_prepare(
                $koneksi,
                "INSERT INTO barang_masuk (id_barang, jumlah, tanggal) VALUES (?, ?, ?)"
            );
            $stmtUpdate = mysqli_prepare(
                $koneksi,
                "UPDATE barang SET stok = stok + ? WHERE id_barang = ?"
            );

            if (!$stmtSimpan || !$stmtUpdate) {
                $error = mysqli_error($koneksi);
                if ($stmtSimpan) {
                    mysqli_stmt_close($stmtSimpan);
                }
                if ($stmtUpdate) {
                    mysqli_stmt_close($stmtUpdate);
                }
                die("Gagal menyiapkan penyimpanan barang masuk: " . $error);
            }

            if (!mysqli_begin_transaction($koneksi)) {
                $error = mysqli_error($koneksi);
                mysqli_stmt_close($stmtSimpan);
                mysqli_stmt_close($stmtUpdate);
                die("Gagal memulai penyimpanan barang masuk: " . $error);
            }

            mysqli_stmt_bind_param($stmtSimpan, "iis", $id_barang, $jumlah, $tanggal);
            mysqli_stmt_bind_param($stmtUpdate, "ii", $jumlah, $id_barang);
            $simpan = mysqli_stmt_execute($stmtSimpan);
            $update = $simpan && mysqli_stmt_execute($stmtUpdate)
                && mysqli_stmt_affected_rows($stmtUpdate) === 1;

            if ($simpan && $update) {
                mysqli_commit($koneksi);
                mysqli_stmt_close($stmtSimpan);
                mysqli_stmt_close($stmtUpdate);
                header("Location: barang_masuk.php");
                exit;
            }

            $error = $simpan ? mysqli_stmt_error($stmtUpdate) : mysqli_stmt_error($stmtSimpan);
            mysqli_rollback($koneksi);
            mysqli_stmt_close($stmtSimpan);
            mysqli_stmt_close($stmtUpdate);
            $pesan = "Gagal menyimpan barang masuk: " . $error;
        }
    }
}

$barang = mysqli_query($koneksi,
    "SELECT id_barang, nama_barang FROM barang ORDER BY nama_barang ASC"
);
if (!$barang) {
    die("Gagal mengambil daftar barang: " . mysqli_error($koneksi));
}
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
        <label for="id_barang" class="form-label">Nama Barang</label>
        <select class="form-select" name="id_barang" id="id_barang" required>
            <option value="">Pilih Barang</option>
            <?php while ($data = mysqli_fetch_assoc($barang)) { ?>
                <option value="<?= (int) $data['id_barang'] ?>" <?= $id_barang_form === (int) $data['id_barang'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($data['nama_barang']) ?>
                </option>
            <?php } ?>
        </select>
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
