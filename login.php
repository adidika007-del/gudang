<?php
require_once "auth.php";
include "koneksi.php";

if (isset($_SESSION['username'])) {
    redirectToRoleHome();
}

$pesan = "";

if (isset($_POST['login'])) {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
    $stmt = null;

    try {
        $stmt = mysqli_prepare(
            $koneksi,
            "SELECT id, username, password, nama_lengkap, role, status_verifikasi
             FROM users WHERE username = ?"
        );

        if (!$stmt) {
            throw new mysqli_sql_exception(mysqli_error($koneksi));
        }

        mysqli_stmt_bind_param($stmt, "s", $username);
        if (!mysqli_stmt_execute($stmt)) {
            throw new mysqli_sql_exception(mysqli_stmt_error($stmt));
        }

        if (!mysqli_stmt_bind_result(
            $stmt,
            $userId,
            $userUsername,
            $userPasswordHash,
            $userNamaLengkap,
            $userRole,
            $userStatusVerifikasi
        )) {
            throw new mysqli_sql_exception(mysqli_stmt_error($stmt));
        }

        $fetchResult = mysqli_stmt_fetch($stmt);
        if ($fetchResult === false) {
            throw new mysqli_sql_exception(mysqli_stmt_error($stmt));
        }

        $user = $fetchResult
            ? [
                'id' => $userId,
                'username' => $userUsername,
                'password' => $userPasswordHash,
                'nama_lengkap' => $userNamaLengkap,
                'role' => $userRole,
                'status_verifikasi' => $userStatusVerifikasi,
            ]
            : null;

        mysqli_stmt_close($stmt);
        $stmt = null;

        if ($user && password_verify($password, $user['password'])) {
            if ($user['status_verifikasi'] === 'menunggu') {
                $pesan = "Akun Anda masih menunggu verifikasi admin.";
            } elseif ($user['status_verifikasi'] !== 'disetujui') {
                $pesan = "Pendaftaran akun Anda ditolak. Silakan hubungi admin.";
            } else {
                session_regenerate_id(true);

                $_SESSION['username'] = $user['username'];
                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];

                if (!redirectToRoleHome()) {
                    $pesan = "Kategori akun tidak valid. Silakan hubungi administrator.";
                }
            }
        } else {
            $pesan = "Username atau password salah!";
        }
    } catch (mysqli_sql_exception $exception) {
        if ($stmt instanceof mysqli_stmt) {
            mysqli_stmt_close($stmt);
        }

        error_log("Login database error: " . $exception->getMessage());
        $pesan = "Login tidak dapat diproses saat ini. Silakan hubungi admin.";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Gudang</title>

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
                    <b>ADMIN</b> GUDANG
                </a>
            </div>

            <div class="card-body login-card-body">

                <p class="login-box-msg">
                    Silakan masuk ke akun Anda!
                </p>

                <?php if (!empty($pesan)) { ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php } ?>

                <form method="POST">

                    <div class="input-group mb-3">
                        <input type="text"
                               name="username"
                               class="form-control"
                               placeholder="Username"
                               required>

                        <div class="input-group-text">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password"
                               name="password"
                               class="form-control"
                               placeholder="Password"
                               required>

                        <div class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </div>
                    </div>

                    <button type="submit"
                            name="login"
                            class="btn btn-primary w-100">
                        <i class="bi bi-box-arrow-in-right"></i>
                        Masuk
                    </button>

                </form>

                <hr>

                <p class="text-center mb-2">
                    Belum memiliki akun?
                </p>

                <a href="daftar.php"
                   class="btn btn-outline-primary w-100">
                    <i class="bi bi-person-plus"></i>
                    Daftar Akun
                </a>

            </div>
        </div>
    </div>

</body>
</html>