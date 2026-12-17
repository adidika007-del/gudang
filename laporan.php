
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

// Periode laporan
$periode = $_GET['periode'] ?? 'semua';

$pilihan = ['semua', 'harian', 'mingguan', 'bulanan', 'tahunan'];

if (!in_array($periode, $pilihan)) {
    $periode = 'semua';
}

// Menentukan rentang tanggal
switch ($periode) {
    case 'harian':
        $tanggal_awal = date('Y-m-d');
        $tanggal_akhir = date('Y-m-d');
        break;

    case 'mingguan':
        $tanggal_awal = date('Y-m-d', strtotime('monday this week'));
        $tanggal_akhir = date('Y-m-d', strtotime('sunday this week'));
        break;

    case 'bulanan':
        $tanggal_awal = date('Y-m-01');
        $tanggal_akhir = date('Y-m-t');
        break;

    case 'tahunan':
        $tanggal_awal = date('Y-01-01');
        $tanggal_akhir = date('Y-12-31');
        break;

    default:
        $tanggal_awal = '';
        $tanggal_akhir = '';
        break;
}

// Kondisi tanggal
$filterMasuk = "";
$filterKeluar = "";

if ($periode != 'semua') {
    $filterMasuk = "WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    $filterKeluar = "WHERE tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
}

// Total barang masuk
$resultMasuk = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM barang_masuk
    $filterMasuk
");

if (!$resultMasuk) {
    die("Gagal menghitung barang masuk: " . mysqli_error($koneksi));
}

$masuk = mysqli_fetch_assoc($resultMasuk)['total'];

// Total barang keluar
$resultKeluar = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM barang_keluar
    $filterKeluar
");

if (!$resultKeluar) {
    die("Gagal menghitung barang keluar: " . mysqli_error($koneksi));
}

$keluar = mysqli_fetch_assoc($resultKeluar)['total'];

// Total stok saat ini
$resultStok = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(stok), 0) AS total
    FROM barang
");

if (!$resultStok) {
    die("Gagal menghitung stok: " . mysqli_error($koneksi));
}

$stok = mysqli_fetch_assoc($resultStok)['total'];

// Mengambil rincian transaksi
$query = mysqli_query($koneksi, "
    SELECT
        transaksi.tanggal,
        transaksi.kode_barang,
        transaksi.nama_barang,
        transaksi.nama_kategori,
        transaksi.satuan,
        transaksi.harga,
        transaksi.barang_masuk,
        transaksi.barang_keluar
    FROM (
        SELECT
            bm.tanggal,
            b.kode_barang,
            b.nama_barang,
            k.nama_kategori,
            b.satuan,
            b.harga,
            bm.jumlah AS barang_masuk,
            0 AS barang_keluar
        FROM barang_masuk bm
        LEFT JOIN barang b ON bm.id_barang = b.id_barang
        LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
        $filterMasuk

        UNION ALL

        SELECT
            bk.tanggal,
            b.kode_barang,
            b.nama_barang,
            k.nama_kategori,
            b.satuan,
            b.harga,
            0 AS barang_masuk,
            bk.jumlah AS barang_keluar
        FROM barang_keluar bk
        LEFT JOIN barang b ON bk.id_barang = b.id_barang
        LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
        $filterKeluar
    ) AS transaksi
    ORDER BY transaksi.tanggal DESC
");

if (!$query) {
    die("Gagal mengambil rincian laporan: " . mysqli_error($koneksi));
}

// Format tanggal Indonesia
function tanggalIndonesia($tanggal) {
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus',
        'September', 'Oktober', 'November', 'Desember'
    ];

    $pecah = explode('-', $tanggal);

    if (count($pecah) != 3) {
        return $tanggal;
    }

    return (int)$pecah[2] . ' ' .
           $bulan[(int)$pecah[1]] . ' ' .
           $pecah[0];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Gudang</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="main">

    <h1>Laporan Gudang</h1>

    <form method="GET">
        <label>Pilih Periode:</label>

        <select name="periode">
            <option value="semua" <?= $periode == 'semua' ? 'selected' : '' ?>>
                Semua Periode
            </option>

            <option value="harian" <?= $periode == 'harian' ? 'selected' : '' ?>>
                Harian
            </option>

            <option value="mingguan" <?= $periode == 'mingguan' ? 'selected' : '' ?>>
                Mingguan
            </option>

            <option value="bulanan" <?= $periode == 'bulanan' ? 'selected' : '' ?>>
                Bulanan
            </option>

            <option value="tahunan" <?= $periode == 'tahunan' ? 'selected' : '' ?>>
                Tahunan
            </option>
        </select>

        <button type="submit">Tampilkan</button>
    </form>

    <br>

    <p>
        Periode:
        <?= htmlspecialchars(ucfirst($periode)) ?><br>

        <?php if ($periode != 'semua') { ?>
            Tanggal Awal:
            <?= tanggalIndonesia($tanggal_awal) ?><br>

            Tanggal Akhir:
            <?= tanggalIndonesia($tanggal_akhir) ?>
        <?php } else { ?>
            Menampilkan seluruh riwayat transaksi.
        <?php } ?>
    </p>

    <div class="cards">

        <div class="card">
            <p>Total Barang Masuk</p>
            <h2><?= number_format((float)$masuk, 0, ',', '.') ?></h2>
        </div>

        <div class="card">
            <p>Total Barang Keluar</p>
            <h2><?= number_format((float)$keluar, 0, ',', '.') ?></h2>
        </div>

        <div class="card">
            <p>Stok Saat Ini</p>
            <h2><?= number_format((float)$stok, 0, ',', '.') ?></h2>
        </div>

    </div>

    <br>

    <h2>Rincian Transaksi</h2>

    <div style="overflow-x: auto;">
        <table border="1" cellpadding="10" cellspacing="0">

            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga Satuan</th>
                <th>Barang Masuk</th>
                <th>Barang Keluar</th>
            </tr>

            <?php
            $no = 1;

            while ($data = mysqli_fetch_assoc($query)) {
            ?>

            <tr>
                <td><?= $no++ ?></td>

                <td>
                    <?= tanggalIndonesia($data['tanggal']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($data['kode_barang'] ?? '-') ?>
                </td>

                <td>
                    <?= htmlspecialchars($data['nama_barang'] ?? '-') ?>
                </td>

                <td>
                    <?= htmlspecialchars($data['nama_kategori'] ?? '-') ?>
                </td>

                <td>
                    <?= htmlspecialchars($data['satuan'] ?? '-') ?>
                </td>

                <td>
                    Rp <?= number_format((float)($data['harga'] ?? 0), 0, ',', '.') ?>
                </td>

                <td>
                    <?= number_format((float)$data['barang_masuk'], 0, ',', '.') ?>
                </td>

                <td>
                    <?= number_format((float)$data['barang_keluar'], 0, ',', '.') ?>
                </td>
            </tr>

            <?php } ?>

            <?php if (mysqli_num_rows($query) == 0) { ?>
                <tr>
                    <td colspan="9" align="center">
                        Belum ada transaksi pada periode ini.
                    </td>
                </tr>
            <?php } ?>

        </table>
    </div>

    <br>

    <a href="index.php">Kembali ke Dashboard</a>

</div>

</body>
</html>
