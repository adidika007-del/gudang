
<?php
require_once "auth.php";
requirePageAccess();

include "koneksi.php";

$pesan = "";

if (isset($_POST['simpan'])) {

    $nama_toko = trim($_POST['nama_toko']);
    $tanggal = $_POST['tanggal'];
    $alamat_toko = trim($_POST['alamat_toko']);
    $nomor_hp = trim($_POST['nomor_hp']);
    $produk = trim($_POST['produk']);
    $jumlah = (int) $_POST['jumlah'];
    $harga = (int) preg_replace('/[^0-9]/', '', $_POST['harga']);
    $penanggung_jawab = trim($_POST['penanggung_jawab']);

    if (
        $nama_toko == "" || $tanggal == "" ||
        $alamat_toko == "" || $nomor_hp == "" ||
        $produk == "" || $jumlah < 0 ||
        $harga < 0 || $penanggung_jawab == ""
    ) {
        $pesan = "Semua data harus diisi dengan benar.";

    } elseif (
        !isset($_FILES['foto']) ||
        $_FILES['foto']['error'] != UPLOAD_ERR_OK
    ) {
        $kode_error = $_FILES['foto']['error'] ?? -1;

        $daftar_error = [
            1 => "Ukuran foto melebihi batas upload server.",
            2 => "Ukuran foto terlalu besar.",
            3 => "Foto hanya terunggah sebagian.",
            4 => "Foto belum dipilih.",
            6 => "Folder sementara upload tidak tersedia.",
            7 => "Server gagal menyimpan foto.",
            8 => "Upload foto dihentikan oleh server."
        ];

        $pesan = $daftar_error[$kode_error] ?? "Foto gagal diterima server.";

    } else {

$folder = __DIR__ . "/uploads/marketing/";

if (!is_dir($folder)) {
    $pesan = "Folder tidak ditemukan: " . $folder;
} elseif (!is_writable($folder)) {
    $pesan = "Folder tidak memiliki izin menulis.";
}

        if ($pesan == "" && !is_writable($folder)) {
    $pesan = "Folder foto tidak bisa ditulisi oleh server.";
}

        if ($pesan == "") {

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['foto']['tmp_name']);
            finfo_close($finfo);

            $jenis_foto = [
                "image/jpeg" => "jpg",
                "image/png"  => "png",
                "image/webp" => "webp"
            ];

            if (!isset($jenis_foto[$mime])) {
                $pesan = "Foto harus berformat JPG, PNG, atau WEBP.";

            } else {

                $nama_foto = bin2hex(random_bytes(16)) . "." . $jenis_foto[$mime];
                $lokasi_foto = $folder . $nama_foto;

                if (move_uploaded_file($_FILES['foto']['tmp_name'], $lokasi_foto)) {
                    $user_id = (int) $_SESSION['user_id'];

                    $stmt = mysqli_prepare($koneksi, "
                        INSERT INTO marketing
                        (nama_toko, tanggal, alamat_toko, nomor_hp, produk, jumlah, harga, penanggung_jawab, foto, user_id)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");

                    if (!$stmt) {
                        unlink($lokasi_foto);
                        $pesan = "Gagal menyiapkan penyimpanan data: " . mysqli_error($koneksi);

                    } else {

                        mysqli_stmt_bind_param(
                            $stmt,
                            "sssssidssi",
                            $nama_toko,
                            $tanggal,
                            $alamat_toko,
                            $nomor_hp,
                            $produk,
                            $jumlah,
                            $harga,
                            $penanggung_jawab,
                            $nama_foto,
                            $user_id
                        );

                        if (mysqli_stmt_execute($stmt)) {
                            mysqli_stmt_close($stmt);
                            header("Location: marketing.php");
                            exit;
                        } else {
                            unlink($lokasi_foto);
                            $pesan = "Gagal menyimpan data: " . mysqli_stmt_error($stmt);
                            mysqli_stmt_close($stmt);
                        }
                    }

                } else {
                    $pesan = "Foto gagal dipindahkan ke folder penyimpanan.";
                }
            }
        }
    }
}
?>
<?php
$pageTitle = 'Tambah Data Marketing';
include "layout/header.php";
?>
<div class="card">
    <div class="card-body">
    <?php if ($pesan != "") { ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3"><label class="form-label">Nama Toko</label><input class="form-control" type="text" name="nama_toko" required></div>
        <div class="mb-3"><label class="form-label">Tanggal</label><input class="form-control" type="date" name="tanggal" required></div>
        <div class="mb-3"><label class="form-label">Alamat Toko</label><input class="form-control" type="text" name="alamat_toko" required></div>
        <div class="mb-3"><label class="form-label">Nomor HP</label><input class="form-control" type="tel" name="nomor_hp" required></div>
        <div class="mb-3"><label class="form-label">Produk</label><input class="form-control" type="text" name="produk" required></div>
        <div class="mb-3"><label class="form-label">Jumlah</label><input class="form-control" type="number" name="jumlah" min="0" required></div>
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input class="form-control" type="text" name="harga" id="harga" placeholder="Rp 0" inputmode="numeric" required>
        </div>
        <div class="mb-3"><label class="form-label">Penanggung Jawab</label><input class="form-control" type="text" name="penanggung_jawab" required></div>
        <div class="mb-3"><label class="form-label">Kirim Foto</label><input class="form-control" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" required></div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
        <a href="marketing.php" class="btn btn-outline-secondary">Kembali</a>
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
