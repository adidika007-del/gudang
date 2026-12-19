<?php
$halaman = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? '';
$isAdmin = $role === 'admin';
$canManageInventory = $isAdmin || $role === 'admin_gudang';
$canManageMarketing = $isAdmin || $role === 'marketing';
$isDataBarangActive = in_array($halaman, [
    'data_barang.php',
    'tambah_barang.php',
    'edit_data_barang.php',
    'hapus_data_barang.php',
], true);
$isBarangMasukActive = in_array($halaman, [
    'barang_masuk.php',
    'tambah_barang_masuk.php',
    'hapus_barang_masuk.php',
], true);
$isBarangKeluarActive = in_array($halaman, [
    'barang_keluar.php',
    'tambah_barang_keluar.php',
    'edit_barang_keluar.php',
    'hapus_barang_keluar.php',
], true);
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="light">

    <div class="sidebar-brand">
        <a href="<?= htmlspecialchars($homePage) ?>" class="brand-link text-decoration-none">
            <span class="brand-text fw-light">Struktur</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

                <li class="nav-header">MENU UTAMA</li>

                <?php if ($isAdmin) { ?>
                <li class="nav-item">
                    <a href="index.php"
                       class="nav-link <?= $halaman == 'index.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <?php } ?>

                <?php if ($canManageInventory) { ?>
                <li class="nav-item">
                    <a href="data_barang.php"
                       class="nav-link <?= $isDataBarangActive ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Data Barang</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="barang_masuk.php"
                       class="nav-link <?= $isBarangMasukActive ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-box-arrow-in-down"></i>
                        <p>Barang Masuk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="barang_keluar.php"
                       class="nav-link <?= $isBarangKeluarActive ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-box-arrow-up"></i>
                        <p>Barang Keluar</p>
                    </a>
                </li>
                <?php } ?>

                <?php if ($isAdmin) { ?>
                <li class="nav-item">
                    <a href="kategori_barang.php"
                       class="nav-link <?= $halaman == 'kategori_barang.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori Barang</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="laporan.php"
                       class="nav-link <?= $halaman == 'laporan.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-file-earmark-text"></i>
                        <p>Laporan</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="pengaturan.php"
                       class="nav-link <?= $halaman == 'pengaturan.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-gear"></i>
                        <p>Pengaturan</p>
                    </a>
                </li>
                <?php } ?>

                <?php if ($canManageMarketing) { ?>
                <li class="nav-item">
                    <a href="marketing.php"
                       class="nav-link <?= $halaman == 'marketing.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-shop"></i>
                        <p>Marketing</p>
                    </a>
                </li>
                <?php } ?>

                <li class="nav-header">AKUN</li>
                <?php if ($isAdmin) { ?>
                <li class="nav-item">
                    <a href="verifikasi_akun.php"
                       class="nav-link <?= $halaman == 'verifikasi_akun.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-person-check"></i>
                        <p>Verifikasi Akun</p>
                    </a>
                </li>
                <?php } ?>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="nav-icon bi bi-box-arrow-right"></i>
                        <p>Logout</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
