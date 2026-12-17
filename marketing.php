
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT * FROM marketing
    ORDER BY id_marketing DESC
");

if (!$query) {
    die("Gagal mengambil data marketing: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Marketing</title>
    <link rel="stylesheet" href="style.css?v=5">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <h1>Data Marketing</h1>

    <a href="tambah_marketing.php">+ Tambah Marketing</a>

    <div class="table-responsive">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Toko</th>
                    <th>Tanggal</th>
                    <th>Alamat Toko</th>
                    <th>Nomor HP</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Penanggung Jawab</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $no = 1;

                while ($data = mysqli_fetch_assoc($query)) {

                    $nama_file = basename($data['foto'] ?? '');

                    $lokasi_foto = __DIR__ . "/uploads/marketing/" . $nama_file;

                    $url_foto = "uploads/marketing/" . rawurlencode($nama_file);
                ?>

                <tr>
                    <td><?= $no++ ?></td>

                    <td><?= htmlspecialchars($data['nama_toko']) ?></td>

                    <td>
                        <?= !empty($data['tanggal'])
                            ? date('d-m-Y', strtotime($data['tanggal']))
                            : '-' ?>
                    </td>

                    <td><?= htmlspecialchars($data['alamat_toko']) ?></td>

                    <td><?= htmlspecialchars($data['nomor_hp']) ?></td>

                    <td><?= htmlspecialchars($data['produk']) ?></td>

                    <td><?= number_format($data['jumlah'], 0, ',', '.') ?></td>

                    <td>
                        Rp <?= number_format($data['harga'], 0, ',', '.') ?>
                    </td>

                    <td><?= htmlspecialchars($data['penanggung_jawab']) ?></td>

                    <td>
                        <?php if ($nama_file != "" && is_file($lokasi_foto)) { ?>

                            <a href="<?= htmlspecialchars($url_foto) ?>" target="_blank">
                                <img
                                    src="<?= htmlspecialchars($url_foto) ?>"
                                    alt="Foto Marketing"
                                    style="width:80px; height:80px; object-fit:cover; border-radius:8px;"
                                >
                            </a>

                        <?php } else { ?>

                            Foto tidak tersedia

                        <?php } ?>
                    </td>

                    <td>
                        <a
                            href="hapus_marketing.php?id=<?= (int)$data['id_marketing'] ?>"
                            onclick="return confirm('Yakin ingin menghapus data marketing ini?')"
                        >
                            Hapus
                        </a>
                    </td>

                </tr>

                <?php } ?>

                <?php if (mysqli_num_rows($query) == 0) { ?>
                    <tr>
                        <td colspan="11" style="text-align:center;">
                            Belum ada data marketing.
                        </td>
                    </tr>
                <?php } ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
