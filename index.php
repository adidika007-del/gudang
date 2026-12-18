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
                        <span class="inventory-item-unit"><?= $satuan ?></span>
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
</section>
<?php include "layout/footer.php"; ?>
