
<?php
require_once "auth.php";
requirePageAccess();

include "koneksi.php";

// Periode laporan
$periode = $_GET['periode'] ?? 'semua';
$tanggal_cari = is_string($_GET['tanggal'] ?? null) ? trim($_GET['tanggal']) : '';

$pilihan = ['semua', 'harian', 'mingguan', 'bulanan', 'tahunan'];

if (!in_array($periode, $pilihan, true)) {
    $periode = 'semua';
}

if (
    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal_cari) ||
    !checkdate(
        (int) substr($tanggal_cari, 5, 2),
        (int) substr($tanggal_cari, 8, 2),
        (int) substr($tanggal_cari, 0, 4)
    )
) {
    $tanggal_cari = '';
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

$buatFilterTanggal = static function (string $alias) use (
    $periode,
    $tanggal_awal,
    $tanggal_akhir,
    $tanggal_cari
): string {
    $kondisi = [];

    if ($periode !== 'semua') {
        $kondisi[] = "$alias.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'";
    }

    if ($tanggal_cari !== '') {
        $kondisi[] = "$alias.tanggal = '$tanggal_cari'";
    }

    return $kondisi ? 'WHERE ' . implode(' AND ', $kondisi) : '';
};

$filterMasuk = $buatFilterTanggal('bm');
$filterKeluar = $buatFilterTanggal('bk');

// Total barang masuk
$resultMasuk = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM barang_masuk bm
    $filterMasuk
");

if (!$resultMasuk) {
    die("Gagal menghitung barang masuk: " . mysqli_error($koneksi));
}

$masuk = mysqli_fetch_assoc($resultMasuk)['total'];

// Total barang keluar
$resultKeluar = mysqli_query($koneksi, "
    SELECT COALESCE(SUM(jumlah), 0) AS total
    FROM barang_keluar bk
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
<?php
$pageTitle = 'Laporan Gudang';
$useDataTables = true;
$useDataTablesExport = true;
include "layout/header.php";
?>
<div class="card mb-3">
    <div class="card-body">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4 col-sm-6">
        <label for="periode" class="form-label">Pilih Periode</label>
        <select name="periode" id="periode" class="form-select">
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
        </div>
        <div class="col-md-4 col-sm-6">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?= htmlspecialchars($tanggal_cari) ?>">
        </div>
        <div class="col-md-auto">
            <button type="submit" class="btn btn-primary">Tampilkan</button>
            <a href="laporan.php" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>
    </div>
</div>
<div class="card mb-3">
    <div class="card-body">
    <p>
        <?php if ($periode != 'semua') { ?>
            Periode: <?= htmlspecialchars(ucfirst($periode)) ?><br>
            Tanggal Awal:
            <?= tanggalIndonesia($tanggal_awal) ?><br>

            Tanggal Akhir:
            <?= tanggalIndonesia($tanggal_akhir) ?><br>
        <?php } ?>

        <?php if ($tanggal_cari !== '') { ?>
            Tanggal: <?= tanggalIndonesia($tanggal_cari) ?>
        <?php } elseif ($periode === 'semua') { ?>
            Menampilkan seluruh riwayat transaksi.
        <?php } ?>
    </p>
    <div class="row">
        <div class="col-md-4"><div class="info-box"><span class="info-box-icon text-bg-success"><i class="bi bi-box-arrow-in-down"></i></span><div class="info-box-content"><span class="info-box-text">Total Barang Masuk</span><span class="info-box-number"><?= number_format((float)$masuk, 0, ',', '.') ?></span></div></div></div>
        <div class="col-md-4"><div class="info-box"><span class="info-box-icon text-bg-danger"><i class="bi bi-box-arrow-up"></i></span><div class="info-box-content"><span class="info-box-text">Total Barang Keluar</span><span class="info-box-number"><?= number_format((float)$keluar, 0, ',', '.') ?></span></div></div></div>
        <div class="col-md-4"><div class="info-box"><span class="info-box-icon text-bg-primary"><i class="bi bi-boxes"></i></span><div class="info-box-content"><span class="info-box-text">Stok Saat Ini</span><span class="info-box-number"><?= number_format((float)$stok, 0, ',', '.') ?></span></div></div></div>
    </div>
</div>
</div>

<div class="card">
    <div class="card-header"><h2 class="card-title">Rincian Transaksi</h2></div>
    <div class="card-body">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle js-export-table report-table">
            <thead>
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
            </thead>
            <tbody>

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
            </tbody>
        </table>
    </div>
</div>
</div>
<?php include "layout/footer.php"; ?>
