
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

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

$folder = "/Applications/XAMPP/xamppfiles/htdocs/login-admin/uploads/marketing/";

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

                    $stmt = mysqli_prepare($koneksi, "
                        INSERT INTO marketing
                        (nama_toko, tanggal, alamat_toko, nomor_hp, produk, jumlah, harga, penanggung_jawab, foto)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");

                    if (!$stmt) {
                        unlink($lokasi_foto);
                        $pesan = "Gagal menyiapkan penyimpanan data: " . mysqli_error($koneksi);

                    } else {

                        mysqli_stmt_bind_param(
                            $stmt,
                            "sssssidss",
                            $nama_toko,
                            $tanggal,
                            $alamat_toko,
                            $nomor_hp,
                            $produk,
                            $jumlah,
                            $harga,
                            $penanggung_jawab,
                            $nama_foto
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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Marketing</title>
    <link rel="stylesheet" href="style.css?v=3">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <h1>Tambah Data Marketing</h1>

    <?php if ($pesan != "") { ?>
        <p style="color:red; margin:15px 0;">
            <?= htmlspecialchars($pesan) ?>
        </p>
    <?php } ?>

    <form method="POST" enctype="multipart/form-data">

        <label>Nama Toko</label>
        <input type="text" name="nama_toko" required>
        <br><br>

        <label>Tanggal</label>
        <input type="date" name="tanggal" required>
        <br><br>

        <label>Alamat Toko</label>
        <input type="text" name="alamat_toko" required>
        <br><br>

        <label>Nomor HP</label>
        <input type="tel" name="nomor_hp" required>
        <br><br>

        <label>Produk</label>
        <input type="text" name="produk" required>
        <br><br>

        <label>Jumlah</label>
        <input type="number" name="jumlah" min="0" required>
        <br><br>

        <label>Harga</label>
        <input
            type="text"
            name="harga"
            id="harga"
            placeholder="Rp 0"
            inputmode="numeric"
            required
        >
        <br><br>

        <label>Penanggung Jawab</label>
        <input type="text" name="penanggung_jawab" required>
        <br><br>

        <label>Kirim Foto</label>
        <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" required>
        <br><br>

        <button type="submit" name="simpan">Simpan Data</button>

        <a href="marketing.php">Kembali</a>

    </form>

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

</body>
</html>
