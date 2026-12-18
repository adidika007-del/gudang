
<?php
require_once "auth.php";
include "koneksi.php";

// Jika sudah login, kembali ke dashboard
if (isset($_SESSION['username'])) {
    redirectToRoleHome();
}

$pesan = "";
$berhasil = "";

// Proses pendaftaran
if (isset($_POST['daftar'])) {

    $nama_lengkap = is_string($_POST['nama_lengkap'] ?? null) ? trim($_POST['nama_lengkap']) : '';
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $konfirmasi = is_string($_POST['konfirmasi_password'] ?? null) ? $_POST['konfirmasi_password'] : '';
    $role = is_string($_POST['role'] ?? null) ? $_POST['role'] : '';

    if ($nama_lengkap === '' || strlen($nama_lengkap) > 100) {
        $pesan = "Nama lengkap wajib diisi dan maksimal 100 karakter.";
    } elseif (strlen($username) < 3 || strlen($username) > 50) {
        $pesan = "Username harus terdiri dari 3 sampai 50 karakter!";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter!";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama!";
    } elseif (!in_array($role, ['admin_gudang', 'marketing'], true)) {
        $pesan = "Kategori akun tidak valid!";
    } else {
        $cek = mysqli_prepare(
            $koneksi,
            "SELECT id FROM users WHERE username = ?"
        );

        if (!$cek) {
            die("Gagal menyiapkan pemeriksaan username: " . mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($cek, "s", $username);
        if (!mysqli_stmt_execute($cek)) {
            $error = mysqli_stmt_error($cek);
            mysqli_stmt_close($cek);
            die("Gagal memeriksa username: " . $error);
        }
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "Username sudah digunakan! Silakan gunakan username lain.";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $simpan = mysqli_prepare(
                $koneksi,
                "INSERT INTO users (username, password, nama_lengkap, role, status_verifikasi)
                 VALUES (?, ?, ?, ?, 'menunggu')"
            );

            if (!$simpan) {
                mysqli_stmt_close($cek);
                die("Gagal menyiapkan pendaftaran akun: " . mysqli_error($koneksi));
            } else {
                mysqli_stmt_bind_param(
                    $simpan,
                    "ssss",
                    $username,
                    $password_hash,
                    $nama_lengkap,
                    $role
                );

                if (mysqli_stmt_execute($simpan)) {
                    $berhasil = "Pendaftaran berhasil dan menunggu verifikasi admin sebelum dapat digunakan.";
                } else {
                    $pesan = "Pendaftaran gagal: " . mysqli_stmt_error($simpan);
                }

                mysqli_stmt_close($simpan);
            }
        }

        mysqli_stmt_close($cek);
    }
}
?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Daftar Akun</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/poppins@5.2.6/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="adminlte/css/adminlte.min.css">
    <link rel="stylesheet" href="layout/adminlte-overrides.css">
</head>

<body class="login-page bg-body-secondary">

<div class="login-box">

    <div class="card card-outline card-primary">

        <div class="card-header text-center">
            <a href="login.php" class="h1 text-decoration-none">
                <b>DAFTAR</b> AKUN
            </a>
        </div>

        <div class="card-body login-card-body">

            <p class="login-box-msg">
                Silakan buat akun baru Anda!
            </p>

            <?php if (!empty($pesan)) { ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php } ?>

            <?php if (!empty($berhasil)) { ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($berhasil) ?>

                    <br><br>

                    <a href="login.php" class="btn btn-success btn-sm">
                        Login Sekarang
                    </a>
                </div>
            <?php } ?>

            <?php if (empty($berhasil)) { ?>

            <form method="POST">

                <div class="input-group mb-3">
                    <input type="text"
                           name="nama_lengkap"
                           class="form-control"
                           placeholder="Nama Lengkap"
                           maxlength="100"
                           required>

                    <div class="input-group-text">
                        <i class="bi bi-person-vcard"></i>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Buat Username"
                           minlength="3"
                           maxlength="50"
                           required>

                    <div class="input-group-text">
                        <i class="bi bi-person"></i>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Buat Password"
                           minlength="8"
                           required>

                    <div class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <input type="password"
                           name="konfirmasi_password"
                           class="form-control"
                           placeholder="Ulangi Password"
                           minlength="8"
                           required>

                    <div class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kategori Akun</label>

                    <select name="role" class="form-select" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="admin_gudang">Admin Gudang</option>
                        <option value="marketing">Marketing</option>
                    </select>
                </div>

                <button type="submit"
                        name="daftar"
                        class="btn btn-primary w-100">
                    <i class="bi bi-person-plus"></i>
                    Daftar Sekarang
                </button>

            </form>

            <?php } ?>

            <hr>

            <p class="text-center mb-2">
                Sudah memiliki akun?
            </p>

            <a href="login.php"
               class="btn btn-outline-secondary w-100">
                Kembali ke Login
            </a>

        </div>
    </div>
</div>

</body>
</html>
