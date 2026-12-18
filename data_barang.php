
<?php
require_once "auth.php";
requirePageAccess();
include "koneksi.php";

// Mengambil data barang dan kategori
$query = mysqli_query($koneksi, "
    SELECT barang.*, kategori.nama_kategori
    FROM barang
    LEFT JOIN kategori
    ON barang.id_kategori = kategori.id_kategori
");
?>
<?php
$pageTitle = 'Data Barang';
$useDataTables = true;
include "layout/header.php";
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-body-secondary mb-0">Daftar seluruh barang di gudang.</p>
    <a href="tambah_barang.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Barang</a>
</div>
<div class="card">
    <div class="card-body">
    <div class="table-responsive">
    <table class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Stok</th>
                <th>Harga</th>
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
            <td><?= htmlspecialchars($data['kode_barang']) ?></td>
            <td><?= htmlspecialchars($data['nama_barang']) ?></td>
            <td><?= htmlspecialchars($data['nama_kategori'] ?? '-') ?></td>
            <td><?= htmlspecialchars($data['satuan'] ?? '-') ?></td>
            <td><?= $data['stok'] ?></td>
            <td>Rp <?= number_format($data['harga'], 0, ',', '.') ?></td>
            <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-primary" href="edit_data_barang.php?id=<?= (int)$data['id_barang'] ?>">Edit</a>
                <a class="btn btn-sm btn-outline-danger" href="hapus_data_barang.php?id=<?= (int)$data['id_barang'] ?>"
                   onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>

</tbody>
    </table>
    </div>
</div>
</div>
<?php include "layout/footer.php"; ?>
