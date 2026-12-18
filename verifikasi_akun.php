<?php
require_once "auth.php";
requirePageAccess();

if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit('Akses ditolak.');
}

include "koneksi.php";

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesan = "";
$berhasil = "";

if (isset($_POST['verifikasi'])) {
    $csrfToken = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    $aksi = is_string($_POST['aksi'] ?? null) ? $_POST['aksi'] : '';

    if (!hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $pesan = "Sesi verifikasi tidak valid. Muat ulang halaman dan coba lagi.";
    } elseif (!$id || !in_array($aksi, ['setujui', 'tolak'], true)) {
        $pesan = "Permintaan verifikasi tidak valid.";
    } else {
        $status = $aksi === 'setujui' ? 'disetujui' : 'ditolak';
        $stmt = mysqli_prepare(
            $koneksi,
            "UPDATE users
             SET status_verifikasi = ?
             WHERE id = ? AND status_verifikasi = 'menunggu'"
        );

        if (!$stmt) {
            die("Gagal menyiapkan verifikasi akun: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, "si", $status, $id);
        if (!mysqli_stmt_execute($stmt)) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            die("Gagal memproses verifikasi akun: " . $error);
        }

        if (mysqli_stmt_affected_rows($stmt) === 1) {
            mysqli_stmt_close($stmt);
            header("Location: verifikasi_akun.php?hasil=" . urlencode($status));
            exit;
        }

        mysqli_stmt_close($stmt);
        $pesan = "Akun tidak ditemukan atau sudah diproses sebelumnya.";
    }
}

$hasil = is_string($_GET['hasil'] ?? null) ? $_GET['hasil'] : '';
if ($hasil === 'disetujui') {
    $berhasil = "Akun berhasil disetujui.";
} elseif ($hasil === 'ditolak') {
    $berhasil = "Pendaftaran akun berhasil ditolak.";
}

$pendaftar = mysqli_query(
    $koneksi,
    "SELECT id, nama_lengkap, username, role
     FROM users
     WHERE status_verifikasi = 'menunggu'
     ORDER BY id ASC"
);

if (!$pendaftar) {
    die("Gagal mengambil daftar pendaftar: " . mysqli_error($koneksi));
}

$namaRole = [
    'admin_gudang' => 'Admin Gudang',
    'marketing' => 'Marketing',
];
?>
<?php
$pageTitle = 'Verifikasi Akun';
$useDataTables = true;
include "layout/header.php";
?>
<?php if ($pesan !== '') { ?>
    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($pesan) ?></div>
<?php } ?>
<?php if ($berhasil !== '') { ?>
    <div class="alert alert-success" role="alert"><?= htmlspecialchars($berhasil) ?></div>
<?php } ?>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Kategori Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($akun = mysqli_fetch_assoc($pendaftar)) { ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($akun['nama_lengkap']) ?></td>
                            <td><?= htmlspecialchars($akun['username']) ?></td>
                            <td><?= htmlspecialchars($namaRole[$akun['role']] ?? $akun['role']) ?></td>
                            <td class="text-nowrap">
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $akun['id'] ?>">
                                    <input type="hidden" name="aksi" value="setujui">
                                    <button type="submit" name="verifikasi" value="1" class="btn btn-sm btn-success">
                                        Setujui
                                    </button>
                                </form>
                                <form method="POST" class="d-inline">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $akun['id'] ?>">
                                    <input type="hidden" name="aksi" value="tolak">
                                    <button type="submit" name="verifikasi" value="1" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak pendaftaran akun ini?')">
                                        Tolak
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include "layout/footer.php"; ?>
