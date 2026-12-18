
<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

$query = mysqli_query($koneksi, "SELECT * FROM kategori");
?>
<?php
$pageTitle = 'Kategori Barang';
$useDataTables = true;
include "layout/header.php";
?>
<div class="d-flex justify-content-end mb-3">
    <a href="tambah_kategori_barang.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
</div>
<div class="card">
    <div class="card-body">
    <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Kategori</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($data['nama_kategori']) ?></td>
            <td>
                <a class="btn btn-sm btn-outline-danger" href="hapus_kategori_barang.php?id=<?= (int)$data['id_kategori'] ?>"
                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
    </div>
</div>
</div>
<?php include "layout/footer.php"; ?>
