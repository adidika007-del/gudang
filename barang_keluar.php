
<?php
require_once "auth.php";
requirePageAccess();

include "koneksi.php";

$tanggal_cari = $_GET['tanggal'] ?? '';
$nama_cari = trim($_GET['nama_barang'] ?? '');

if ($tanggal_cari != '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_cari)) {
    $tanggal_cari = '';
}

$sql = "
    SELECT barang_keluar.*, barang.nama_barang, barang.kode_barang
    FROM barang_keluar
    LEFT JOIN barang
    ON barang_keluar.id_barang = barang.id_barang
    WHERE 1=1
";

if ($tanggal_cari != '') {
    $tanggal_aman = mysqli_real_escape_string($koneksi, $tanggal_cari);
    $sql .= " AND barang_keluar.tanggal = '$tanggal_aman'";
}

if ($nama_cari != '') {
    $nama_aman = mysqli_real_escape_string($koneksi, $nama_cari);
    $sql .= " AND barang.nama_barang LIKE '%$nama_aman%'";
}

$sql .= " ORDER BY barang_keluar.id_keluar DESC";

$query = mysqli_query($koneksi, $sql);

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}

function tanggalIndonesia($tanggal) {
    $hari = [
        'Minggu', 'Senin', 'Selasa', 'Rabu',
        'Kamis', 'Jumat', 'Sabtu'
    ];

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    $waktu = strtotime($tanggal);

    return $hari[date('w', $waktu)] . ', ' .
        date('d', $waktu) . ' ' .
        $bulan[(int)date('n', $waktu)] . ' ' .
        date('Y', $waktu);
}
?>
<?php
$pageTitle = 'Barang Keluar';
$useDataTables = true;
include "layout/header.php";
?>
<div class="d-flex justify-content-end mb-3">
    <a href="tambah_barang_keluar.php" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Barang Keluar</a>
</div>
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= htmlspecialchars($tanggal_cari) ?>">
            </div>
            <div class="col-md-5">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" id="nama_barang" class="form-control"
                       placeholder="Cari nama barang..." value="<?= htmlspecialchars($nama_cari) ?>">
            </div>
            <div class="col-md-auto">
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="barang_keluar.php" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body">
    <div class="table-responsive">
    <table class="table table-striped table-hover align-middle transaction-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Jumlah Keluar</th>
                <th>Tanggal</th>
                <th>Penanggung Jawab</th>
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

            <td><?= htmlspecialchars($data['kode_barang'] ?? '-') ?></td>

            <td><?= htmlspecialchars($data['nama_barang'] ?? '-') ?></td>

            <td><?= (int)$data['jumlah'] ?></td>

            <td>
                <?= !empty($data['tanggal'])
                    ? tanggalIndonesia($data['tanggal'])
                    : '-' ?>
            </td>

            <td><?= !empty($data['penanggung_jawab']) ? htmlspecialchars($data['penanggung_jawab']) : '-' ?></td>

            <td>
                <a class="btn btn-sm btn-outline-primary" href="edit_barang_keluar.php?id=<?= (int)$data['id_keluar'] ?>">
                    Edit
                </a>
                <a class="btn btn-sm btn-outline-danger" href="hapus_barang_keluar.php?id=<?= (int)$data['id_keluar'] ?>"
                   onclick="return confirm('Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.')">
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
