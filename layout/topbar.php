<?php
$displayName = 'Admin';
if (session_status() === PHP_SESSION_ACTIVE) {
    $displayName = $_SESSION['nama_lengkap'] ?? $_SESSION['username'] ?? 'Admin';
}
?>
<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                    <i class="bi bi-list"></i>
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= htmlspecialchars($homePage) ?>" class="nav-link company-brand">PT Cahaya Seribu Dinar</a>
            </li>
        </ul>
        <ul class="navbar-nav ms-auto">
            <li class="nav-item d-flex align-items-center me-3">
                <span class="text-body-secondary">
                    <?= htmlspecialchars($displayName) ?>
                </span>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="logout.php">
                    <i class="bi bi-box-arrow-right me-1"></i>Keluar
                </a>
            </li>
        </ul>
    </div>
</nav>
