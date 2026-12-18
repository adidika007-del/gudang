<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function roleHomePage(string $role): ?string
{
    switch ($role) {
        case 'admin':
            return 'index.php';
        case 'admin_gudang':
            return 'data_barang.php';
        case 'marketing':
            return 'marketing.php';
        default:
            return null;
    }
}

function redirectToRoleHome(): bool
{
    $homePage = roleHomePage($_SESSION['role'] ?? '');

    if ($homePage === null) {
        $_SESSION = [];
        session_destroy();
        return false;
    }

    header("Location: $homePage");
    exit;
}

function roleCanAccessPage(string $role, string $page): bool
{
    if ($role === 'admin') {
        return true;
    }

    $permissions = [
        'admin_gudang' => [
            'data_barang.php',
            'tambah_barang.php',
            'edit_data_barang.php',
            'hapus_data_barang.php',
            'barang_masuk.php',
            'tambah_barang_masuk.php',
            'hapus_barang_masuk.php',
            'barang_keluar.php',
            'tambah_barang_keluar.php',
            'edit_barang_keluar.php',
            'hapus_barang_keluar.php',
        ],
        'marketing' => [
            'marketing.php',
            'tambah_marketing.php',
            'hapus_marketing.php',
        ],
    ];

    return in_array($page, $permissions[$role] ?? [], true);
}

function requirePageAccess(): void
{
    if (empty($_SESSION['username'])) {
        header('Location: login.php');
        exit;
    }

    $page = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $role = $_SESSION['role'] ?? '';

    if (!roleCanAccessPage($role, $page)) {
        http_response_code(403);
        exit('Akses ditolak. Akun Anda tidak memiliki izin untuk halaman ini.');
    }

    $marketingPages = ['marketing.php', 'tambah_marketing.php', 'hapus_marketing.php'];
    if (in_array($page, $marketingPages, true) && empty($_SESSION['user_id'])) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php');
        exit;
    }
}
