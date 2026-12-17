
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
<?php
$pageTitle = 'Data Marketing';
$useDataTables = true;
include "layout/header.php";
?>
<div class="d-flex justify-content-end mb-3">
    <a href="tambah_marketing.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Marketing</a>
</div>
<div class="card">
    <div class="card-body">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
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
                                    class="img-thumbnail"
                                    width="80"
                                    height="80"
                                >
                            </a>

                        <?php } else { ?>
                            <span class="text-body-secondary">Foto tidak tersedia</span>

                        <?php } ?>
                    </td>

                    <td>
                        <a
                            class="btn btn-sm btn-outline-danger"
                            href="hapus_marketing.php?id=<?= (int)$data['id_marketing'] ?>"
                            onclick="return confirm('Yakin ingin menghapus data marketing ini?')"
                        >
                            Hapus
                        </a>
                    </td>

                </tr>

                <?php } ?>

            </tbody>
        </table>

    </div>
</div>
</div>
<?php include "layout/footer.php"; ?>
