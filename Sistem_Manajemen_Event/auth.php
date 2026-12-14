<?php
session_start();
require_once 'koneksi.php';
require_once 'functions.php';

// Jika sudah login, langsung menuju dashboard
if (isset($_SESSION['id'])) {
    header("Location: dashboard.php");
    exit();
}

// Menentukan mode halaman
$mode = isset($_GET['mode']) ? $_GET['mode'] : 'login';

if ($mode !== 'login' && $mode !== 'register') {
    $mode = 'login';
}

$pesan = "";
$jenis_pesan = "";

// Memproses form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $aksi = $_POST['aksi'] ?? '';

    // PROSES REGISTRASI PANITIA
    if ($aksi === 'register') {

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $email === '' || $password === '') {

            $pesan = "Semua kolom wajib diisi.";
            $jenis_pesan = "error";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $pesan = "Format email tidak valid.";
            $jenis_pesan = "error";

        } elseif (strlen($password) < 6) {

            $pesan = "Password minimal harus 6 karakter.";
            $jenis_pesan = "error";

        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO users (nama, email, password) VALUES (?, ?, ?)"
            );

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "sss",
                    $nama,
                    $email,
                    $password_hash
                );

                if (mysqli_stmt_execute($stmt)) {

                    $pesan = "Registrasi berhasil! Silakan login.";
                    $jenis_pesan = "sukses";

                    $mode = 'login';

                } else {

                    if (mysqli_stmt_errno($stmt) == 1062) {
                        $pesan = "Nama panitia sudah digunakan.";
                    } else {
                        $pesan = "Registrasi gagal. Silakan coba lagi.";
                    }

                    $jenis_pesan = "error";
                }

                mysqli_stmt_close($stmt);

            } else {

                $pesan = "Terjadi kesalahan. Silakan coba lagi.";
                $jenis_pesan = "error";

            }
        }
    }

    // PROSES LOGIN PANITIA
    elseif ($aksi === 'login') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {

            $pesan = "Email dan password wajib diisi.";
            $jenis_pesan = "error";

        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

            $pesan = "Format email tidak valid.";
            $jenis_pesan = "error";

        } else {

            $stmt = mysqli_prepare(
                $conn,
                "SELECT id, nama, email, password FROM users WHERE email = ?"
            );

            if ($stmt) {

                mysqli_stmt_bind_param($stmt, "s", $email);
                mysqli_stmt_execute($stmt);

                mysqli_stmt_bind_result(
                    $stmt,
                    $id,
                    $nama,
                    $email_db,
                    $password_db
                );

                if (
                    mysqli_stmt_fetch($stmt) &&
                    password_verify($password, $password_db)
                ) {

                    session_regenerate_id(true);

                    $_SESSION['id'] = $id;
                    $_SESSION['nama'] = $nama;
                    $_SESSION['email'] = $email_db;

                    mysqli_stmt_close($stmt);

                    header("Location: dashboard.php");
                    exit();

                } else {

                    $pesan = "Email atau password salah.";
                    $jenis_pesan = "error";

                }

                mysqli_stmt_close($stmt);

            } else {

                $pesan = "Terjadi kesalahan. Silakan coba lagi.";
                $jenis_pesan = "error";

            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $mode === 'login' ? 'Login Panitia' : 'Registrasi Panitia'; ?> - SIM-EVENT
    </title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="auth-page">

    <div class="auth-container">

        <div class="auth-card">

            <!-- IDENTITAS APLIKASI -->
            <div class="auth-header">
                <h1>SIM-EVENT</h1>
                <p>Event Management System</p>
            </div>

            <?php if ($pesan !== ''): ?>
                <div class="pesan <?= e($jenis_pesan); ?>">
                    <?= e($pesan); ?>
                </div>
            <?php endif; ?>

            <?php if ($mode === 'login'): ?>

                <!-- FORM LOGIN -->
                <h2>Login Panitia</h2>

                <p class="auth-description">
                    Silakan masuk menggunakan akun panitia kamu.
                </p>

                <form method="POST" action="auth.php?mode=login">

                    <fieldset>
                        <legend>Informasi Login</legend>

                        <div class="form-group">
                            <label for="email_login">Email</label>
                            <input
                                type="email"
                                id="email_login"
                                name="email"
                                placeholder="Masukkan email"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="password_login">Password</label>
                            <input
                                type="password"
                                id="password_login"
                                name="password"
                                placeholder="Masukkan password"
                                required>
                        </div>
                    </fieldset>

                    <button type="submit" name="aksi" value="login" class="btn-auth">
                        Masuk
                    </button>

                </form>

                <div class="auth-footer">
                    <p>Belum memiliki akun?</p>
                    <a href="auth.php?mode=register">
                        Daftar sebagai Panitia
                    </a>
                </div>

            <?php else: ?>

                <!-- FORM REGISTRASI -->
                <h2>Registrasi Panitia</h2>

                <p class="auth-description">
                    Buat akun baru untuk mengelola kegiatan event.
                </p>

                <form method="POST" action="auth.php?mode=register">

                    <fieldset>
                        <legend>Informasi Panitia</legend>

                        <div class="form-group">
                            <label for="nama">Nama Panitia</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                placeholder="Masukkan nama lengkap"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="email_reg">Email</label>
                            <input
                                type="email"
                                id="email_reg"
                                name="email"
                                placeholder="Masukkan email aktif"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="password_reg">Password</label>
                            <input
                                type="password"
                                id="password_reg"
                                name="password"
                                placeholder="Minimal 6 karakter"
                                minlength="6"
                                required>
                        </div>
                    </fieldset>

                    <button type="submit" name="aksi" value="register" class="btn-auth">
                        Daftar
                    </button>

                </form>

                <div class="auth-footer">
                    <p>Sudah memiliki akun?</p>
                    <a href="auth.php?mode=login">
                        Login di sini
                    </a>
                </div>

            <?php endif; ?>

        </div>

        <footer class="auth-copyright">
            <p>&copy; 2026 SIM-EVENT | Sistem Manajemen Event</p>
        </footer>

    </div>

</body>
</html>