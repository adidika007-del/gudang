
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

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

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Barang Keluar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <h1>Barang Keluar</h1>

    <br>

    <a href="tambah_barang_keluar.php">+ Tambah Barang Keluar</a>

    <br><br>

    <form method="GET" style="margin-bottom:20px; display:flex; gap:10px; align-items:center; flex-wrap:wrap;">

        <label for="tanggal">Tanggal:</label>

        <input
            type="date"
            name="tanggal"
            id="tanggal"
            value="<?= htmlspecialchars($tanggal_cari) ?>"
            style="padding:10px;"
        >

        <label for="nama_barang">Nama Barang:</label>

        <input
            type="text"
            name="nama_barang"
            id="nama_barang"
            placeholder="Cari nama barang..."
            value="<?= htmlspecialchars($nama_cari) ?>"
            style="padding:10px;"
        >

        <button type="submit">Cari</button>

        <a href="barang_keluar.php">Reset</a>

    </form>

    <table border="1" cellpadding="10" cellspacing="0">

        <tr>
            <th>No</th>
            <th>Kode Barang</th>
            <th>Nama Barang</th>
            <th>Jumlah Keluar</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($query) > 0) {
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

            <td>
                <a href="edit_barang_keluar.php?id=<?= (int)$data['id_keluar'] ?>">
                    Edit
                </a>

                |

                <a href="hapus_barang_keluar.php?id=<?= (int)$data['id_keluar'] ?>"
                   onclick="return confirm('Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="6" style="text-align:center;">
                Data barang keluar tidak ditemukan.
            </td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="index.php">Kembali</a>

</div>

</body>
</html>
