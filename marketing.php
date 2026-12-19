
<?php
require_once "auth.php";
requirePageAccess();

include "koneksi.php";

if (($_SESSION['role'] ?? '') === 'admin') {
    $query = mysqli_query($koneksi, "
        SELECT * FROM marketing
        ORDER BY id_marketing DESC
    ");
} else {
    $user_id = (int) $_SESSION['user_id'];
    $stmt = mysqli_prepare($koneksi, "
        SELECT * FROM marketing
        WHERE user_id = ?
        ORDER BY id_marketing DESC
    ");

    if (!$stmt) {
        die("Gagal menyiapkan data marketing: " . mysqli_error($koneksi));
    }

    mysqli_stmt_bind_param($stmt, "i", $user_id);

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal mengambil data marketing: " . mysqli_stmt_error($stmt));
    }

    $query = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
}

if (!$query) {
    die("Gagal mengambil data marketing: " . mysqli_error($koneksi));
}
?>
<?php
$pageTitle = 'Data Marketing';
$useDataTables = true;
include "layout/header.php";
?>
<div class="d-flex justify-content-end mb-3 marketing-actions">
    <a href="tambah_marketing.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Marketing</a>
</div>
<div class="card">
    <div class="card-body">
    <div class="table-responsive marketing-table-container">
        <table class="table table-striped table-hover align-middle marketing-table">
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
                    <td data-label="No"><?= $no++ ?></td>

                    <td data-label="Nama Toko"><span class="marketing-answer"><?= htmlspecialchars($data['nama_toko']) ?></span></td>

                    <td data-label="Tanggal">
                        <?= !empty($data['tanggal'])
                            ? date('d-m-Y', strtotime($data['tanggal']))
                            : '-' ?>
                    </td>

                    <td data-label="Alamat Toko"><span class="marketing-answer"><?= htmlspecialchars($data['alamat_toko']) ?></span></td>

                    <td data-label="Nomor HP"><span class="marketing-answer"><?= htmlspecialchars($data['nomor_hp']) ?></span></td>

                    <td data-label="Produk"><span class="marketing-answer"><?= htmlspecialchars($data['produk']) ?></span></td>

                    <td data-label="Jumlah"><?= number_format($data['jumlah'], 0, ',', '.') ?></td>

                    <td data-label="Harga">
                        Rp <?= number_format($data['harga'], 0, ',', '.') ?>
                    </td>

                    <td data-label="Penanggung Jawab"><span class="marketing-answer marketing-responsible-answer"><?= htmlspecialchars($data['penanggung_jawab']) ?></span></td>

                    <td data-label="Foto">
                        <?php if ($nama_file != "" && is_file($lokasi_foto)) { ?>

                            <a href="<?= htmlspecialchars($url_foto) ?>" target="_blank">
                                <img
                                    src="<?= htmlspecialchars($url_foto) ?>"
                                    alt="Foto marketing di <?= htmlspecialchars($data['nama_toko']) ?>"
                                    class="img-thumbnail marketing-photo"
                                    width="56"
                                    height="56"
                                    loading="lazy"
                                >
                            </a>

                        <?php } else { ?>
                            <span class="text-body-secondary">Foto tidak tersedia</span>

                        <?php } ?>
                    </td>

                    <td data-label="Aksi">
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
