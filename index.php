<?php
require_once "auth.php";
requirePageAccess();

include "koneksi.php";

$query = mysqli_query($koneksi, "
    SELECT
        b.id_barang,
        b.kode_barang,
        b.nama_barang,
        b.satuan,
        b.stok,
        COALESCE(SUM(bk.jumlah), 0) AS total_keluar
    FROM barang b
    LEFT JOIN barang_keluar bk ON bk.id_barang = b.id_barang
    GROUP BY b.id_barang, b.kode_barang, b.nama_barang, b.satuan, b.stok
    ORDER BY b.nama_barang ASC
");

if (!$query) {
    die("Gagal mengambil ringkasan stok barang: " . mysqli_error($koneksi));
}

$jumlahJenisBarang = mysqli_num_rows($query);

$hariIni = new DateTimeImmutable('today');
$awalHarian = new DateTimeImmutable('monday this week');
$awalMinggu = (new DateTimeImmutable('monday this week'))->modify('-7 weeks');
$akhirMinggu = $hariIni;
$awalBulan = (new DateTimeImmutable('first day of this month'))->modify('-5 months');
$awalTahunan = $hariIni->setDate((int) $hariIni->format('Y') - 4, 1, 1);

$ambilRingkasanTransaksi = static function (
    string $grupTanggal,
    string $tanggalAwal,
    string $tanggalAkhir
) use ($koneksi): array {
    $ringkasan = mysqli_query($koneksi, "
        SELECT 'masuk' AS tipe, $grupTanggal AS periode, SUM(jumlah) AS total
        FROM barang_masuk
        WHERE tanggal BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        GROUP BY $grupTanggal

        UNION ALL

        SELECT 'keluar' AS tipe, $grupTanggal AS periode, SUM(jumlah) AS total
        FROM barang_keluar
        WHERE tanggal BETWEEN '$tanggalAwal' AND '$tanggalAkhir'
        GROUP BY $grupTanggal
    ");

    if (!$ringkasan) {
        die("Gagal mengambil tren transaksi: " . mysqli_error($koneksi));
    }

    $hasil = ['masuk' => [], 'keluar' => []];
    while ($baris = mysqli_fetch_assoc($ringkasan)) {
        $hasil[$baris['tipe']][(string) $baris['periode']] = (int) $baris['total'];
    }

    return $hasil;
};

$ringkasanHarian = $ambilRingkasanTransaksi(
    'DATE(tanggal)',
    $awalHarian->format('Y-m-d'),
    $hariIni->format('Y-m-d')
);
$ringkasanMingguan = $ambilRingkasanTransaksi(
    'YEARWEEK(tanggal, 3)',
    $awalMinggu->format('Y-m-d'),
    $akhirMinggu->format('Y-m-d')
);
$ringkasanBulanan = $ambilRingkasanTransaksi(
    "DATE_FORMAT(tanggal, '%Y-%m')",
    $awalBulan->format('Y-m-d'),
    $hariIni->format('Y-m-d')
);
$ringkasanTahunan = $ambilRingkasanTransaksi(
    'YEAR(tanggal)',
    $awalTahunan->format('Y-m-d'),
    $hariIni->format('Y-m-d')
);

$namaBulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April',
    'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember'
];
$namaHari = [
    1 => 'Senin', 'Selasa', 'Rabu', 'Kamis',
    'Jumat', 'Sabtu', 'Minggu'
];
$trenHarian = ['labels' => [], 'masuk' => [], 'keluar' => []];
for ($i = 0; $i < 7; $i++) {
    $hari = $awalHarian->modify("+$i days");
    $kunci = $hari->format('Y-m-d');
    $trenHarian['labels'][] = $namaHari[(int) $hari->format('N')];
    $trenHarian['masuk'][] = $ringkasanHarian['masuk'][$kunci] ?? 0;
    $trenHarian['keluar'][] = $ringkasanHarian['keluar'][$kunci] ?? 0;
}

$trenMingguan = ['labels' => [], 'masuk' => [], 'keluar' => []];
for ($i = 0; $i < 8; $i++) {
    $minggu = $awalMinggu->modify("+$i weeks");
    $kunci = $minggu->format('oW');
    $trenMingguan['labels'][] = 'Minggu ' . $minggu->format('d/m');
    $trenMingguan['masuk'][] = $ringkasanMingguan['masuk'][$kunci] ?? 0;
    $trenMingguan['keluar'][] = $ringkasanMingguan['keluar'][$kunci] ?? 0;
}

$trenBulanan = ['labels' => [], 'masuk' => [], 'keluar' => []];
for ($i = 0; $i < 6; $i++) {
    $bulan = $awalBulan->modify("+$i months");
    $kunci = $bulan->format('Y-m');
    $trenBulanan['labels'][] = $namaBulan[(int) $bulan->format('n')] . ' ' . $bulan->format('Y');
    $trenBulanan['masuk'][] = $ringkasanBulanan['masuk'][$kunci] ?? 0;
    $trenBulanan['keluar'][] = $ringkasanBulanan['keluar'][$kunci] ?? 0;
}

$trenTahunan = ['labels' => [], 'masuk' => [], 'keluar' => []];
for ($i = 0; $i < 5; $i++) {
    $tahun = $awalTahunan->modify("+$i years");
    $kunci = $tahun->format('Y');
    $trenTahunan['labels'][] = $kunci;
    $trenTahunan['masuk'][] = $ringkasanTahunan['masuk'][$kunci] ?? 0;
    $trenTahunan['keluar'][] = $ringkasanTahunan['keluar'][$kunci] ?? 0;
}

$useChartJs = true;
$dataTren = [
    'harian' => $trenHarian,
    'mingguan' => $trenMingguan,
    'bulanan' => $trenBulanan,
    'tahunan' => $trenTahunan,
];
?>
<?php
$pageTitle = 'Dashboard';
include "layout/header.php";
?>
<section class="inventory-dashboard">
    <div class="inventory-dashboard-heading">
        <div class="inventory-dashboard-icon"><i class="bi bi-boxes"></i></div>
        <h2>Persediaan Gudang</h2>
    </div>

    <?php if ($jumlahJenisBarang > 0) { ?>
        <div class="inventory-item-grid">
            <?php while ($data = mysqli_fetch_assoc($query)) { ?>
                <?php $satuan = htmlspecialchars($data['satuan'] ?? '-'); ?>
                <article class="inventory-item-card">
                    <div class="inventory-item-heading">
                        <div class="inventory-item-identity">
                            <span class="inventory-item-code"><?= htmlspecialchars($data['kode_barang']) ?></span>
                            <h3><?= htmlspecialchars($data['nama_barang']) ?></h3>
                        </div>
                    </div>

                    <div class="inventory-item-metrics">
                        <div class="inventory-metric inventory-metric-stock">
                            <span class="inventory-metric-label">Stok Saat Ini</span>
                            <div class="inventory-metric-value <?= (int) $data['stok'] === 0 ? 'is-empty' : '' ?>">
                                <strong><?= number_format((int) $data['stok'], 0, ',', '.') ?></strong>
                                <span><?= $satuan ?></span>
                            </div>
                        </div>
                        <div class="inventory-metric inventory-metric-outgoing">
                            <span class="inventory-metric-label">Barang Keluar</span>
                            <div class="inventory-metric-value">
                                <strong><?= number_format((int) $data['total_keluar'], 0, ',', '.') ?></strong>
                                <span><?= $satuan ?></span>
                            </div>
                        </div>
                    </div>
                </article>
            <?php } ?>
        </div>
    <?php } else { ?>
        <div class="inventory-empty-state">
            <i class="bi bi-inboxes" aria-hidden="true"></i>
            <p>Belum ada barang yang terdaftar.</p>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="card-title mb-0">Tren Barang Masuk dan Keluar</h2>
            <label class="visually-hidden" for="inventory-trend-period">Pilih periode grafik</label>
            <select id="inventory-trend-period" class="form-select form-select-sm ms-auto" style="width: auto">
                <option value="harian">Harian</option>
                <option value="mingguan">Mingguan</option>
                <option value="bulanan" selected>Bulanan</option>
                <option value="tahunan">Tahunan</option>
            </select>
        </div>
        <div class="card-body">
            <div style="height: 320px">
                <canvas id="inventory-trend-chart" role="img" aria-label="Grafik jumlah barang masuk dan keluar"></canvas>
            </div>
        </div>
    </div>
    <script type="application/json" id="inventory-trend-data"><?= json_encode(
        $dataTren,
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?></script>
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const chartElement = document.getElementById('inventory-trend-chart');
        const dataElement = document.getElementById('inventory-trend-data');
        const periodSelect = document.getElementById('inventory-trend-period');
        if (!chartElement || !dataElement || !periodSelect) {
            console.error('Elemen grafik tren gudang tidak ditemukan.');
            return;
        }
        if (typeof Chart === 'undefined') {
            console.error('Chart.js gagal dimuat.');
            return;
        }

        const trendData = JSON.parse(dataElement.textContent);
        const selectedTrend = trendData[periodSelect.value];
        const chart = new Chart(chartElement, {
            type: 'bar',
            data: {
                labels: selectedTrend.labels,
                datasets: [
                    {
                        label: 'Barang Masuk',
                        data: selectedTrend.masuk,
                        backgroundColor: 'rgba(25, 135, 84, 0.75)',
                        borderColor: '#198754',
                        borderWidth: 1
                    },
                    {
                        label: 'Barang Keluar',
                        data: selectedTrend.keluar,
                        backgroundColor: 'rgba(220, 53, 69, 0.75)',
                        borderColor: '#dc3545',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });

        periodSelect.addEventListener('change', function () {
            const selected = trendData[periodSelect.value];
            chart.data.labels = selected.labels;
            chart.data.datasets[0].data = selected.masuk;
            chart.data.datasets[1].data = selected.keluar;
            chart.update();
        });
    });
    </script>
</section>
<?php include "layout/footer.php"; ?>
