<?php
$halaman = basename($_SERVER['PHP_SELF']);
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
        <a href="index.php" class="brand-link text-decoration-none">
            <span class="brand-text fw-light">ADMIN GUDANG</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

                <li class="nav-header">MENU UTAMA</li>

                <li class="nav-item">
                    <a href="index.php"
                       class="nav-link <?= $halaman == 'index.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="data_barang.php"
                       class="nav-link <?= $halaman == 'data_barang.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-box-seam"></i>
                        <p>Data Barang</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="kategori_barang.php"
                       class="nav-link <?= $halaman == 'kategori_barang.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori Barang</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="barang_masuk.php"
                       class="nav-link <?= $halaman == 'barang_masuk.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-box-arrow-in-down"></i>
                        <p>Barang Masuk</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="barang_keluar.php"
                       class="nav-link <?= $halaman == 'barang_keluar.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-box-arrow-up"></i>
                        <p>Barang Keluar</p>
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
                    <a href="marketing.php"
                       class="nav-link <?= $halaman == 'marketing.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-shop"></i>
                        <p>Marketing</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="pengaturan.php"
                       class="nav-link <?= $halaman == 'pengaturan.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-gear"></i>
                        <p>Pengaturan</p>
                    </a>
                </li>

                <li class="nav-header">AKUN</li>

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
