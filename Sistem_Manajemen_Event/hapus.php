<?php
session_start();

require_once 'koneksi.php';
require_once 'functions.php';

// Proteksi halaman
if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit();
}

// Mengambil ID peserta dari URL
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Memeriksa ID
if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Mengambil data peserta berdasarkan ID
$stmt = mysqli_prepare(
    $conn,
    "SELECT nama_peserta, kode_tiket
     FROM peserta_event
     WHERE id = ?"
);

if (!$stmt) {
    die("Query data peserta gagal diproses.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Jika data tidak ditemukan
if (!$data) {
    header("Location: index.php");
    exit();
}

$pesan = "";

// Proses penghapusan data
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        isset($_POST['konfirmasi']) &&
        $_POST['konfirmasi'] === 'ya'
    ) {

        // Query untuk menghapus data peserta
        $hapus = mysqli_prepare(
            $conn,
            "DELETE FROM peserta_event WHERE id = ?"
        );

        if ($hapus) {

            mysqli_stmt_bind_param($hapus, "i", $id);

            if (mysqli_stmt_execute($hapus)) {
                mysqli_stmt_close($hapus);

                header("Location: index.php");
                exit();

            } else {
                $pesan = "Data peserta gagal dihapus.";
            }

            mysqli_stmt_close($hapus);

        } else {
            $pesan = "Query penghapusan data gagal diproses.";
        }

    } else {
        // Jika memilih batal
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Peserta | SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="sidebar-brand">
            <h1>SIM-EVENT</h1>
            <p>Event Management System</p>
        </div>

        <p class="sidebar-label">MENU UTAMA</p>

        <nav class="sidebar-nav">
            <a href="dashboard.php">Dashboard</a>
            <a href="index.php" class="active">Data Peserta</a>
        </nav>

        <div class="sidebar-logout">
            <a href="logout.php">Logout</a>
        </div>

    </aside>

    <!-- AREA KONTEN -->
    <main class="content-area">

        <header class="content-header">
            <div>
                <h2>Hapus Peserta</h2>
                <p>Konfirmasi penghapusan data peserta SIM-EVENT.</p>
            </div>
        </header>

        <section class="card">

            <h2>Konfirmasi Hapus Data</h2>

            <?php if ($pesan !== ''): ?>
                <p class="pesan-error">
                    <?= e($pesan); ?>
                </p>
            <?php endif; ?>

            <p>
                Apakah kamu yakin ingin menghapus data peserta berikut?
            </p>

            <p>
                <strong>Nama Peserta:</strong>
                <?= e($data['nama_peserta']); ?>
            </p>

            <p>
                <strong>Kode Tiket:</strong>
                <?= e($data['kode_tiket']); ?>
            </p>

            <form method="POST" action="hapus.php?id=<?= $id; ?>">

                <button
                    type="submit"
                    name="konfirmasi"
                    value="ya"
                    class="btn-hapus">

                    Ya, Hapus Data

                </button>

                <button
                    type="submit"
                    name="konfirmasi"
                    value="tidak"
                    class="btn">

                    Batal

                </button>

            </form>

        </section>

        <!-- FOOTER -->
        <footer class="main-footer">
            <p>&copy; <?= date('Y'); ?> SIM-EVENT | Sistem Manajemen Event</p>
            <p>Universitas Lampung</p>
        </footer>

    </main>

</div>

</body>
</html>