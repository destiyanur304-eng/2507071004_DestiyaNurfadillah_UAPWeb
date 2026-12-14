<?php
session_start();

require_once 'koneksi.php';
require_once 'functions.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sesi Workshop - SIM-EVENT</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h2>SIM-EVENT</h2>
            <p>Event Management System</p>
        </div>

        <span class="sidebar-label">MENU UTAMA</span>

        <nav class="sidebar-nav">
            <a href="dashboard.php">
                <?= icon('home'); ?>
                <span>Dashboard</span>
            </a>

            <a href="index.php">
                <?= icon('users'); ?>
                <span>Data Peserta</span>
            </a>
        </nav>

        <div class="sidebar-logout">
            <a href="logout.php">
                <?= icon('logout'); ?>
                <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="content-area">

        <header class="content-header">
            <div>
                <h1>Daftar Sesi Workshop</h1>
                <p>Informasi jadwal sesi workshop SIM-EVENT.</p>
            </div>
        </header>

        <!-- INFORMASI SESI -->
        <section class="session-container">

            <div class="section-heading">
                <h2>Jadwal Workshop</h2>
                <p>
                    Berikut merupakan pilihan sesi workshop
                    yang tersedia untuk peserta.
                </p>
            </div>

            <div class="session-card">

                <div class="session-intro">
                    <div class="session-icon">
                        <?= icon('calendar'); ?>
                    </div>

                    <div>
                        <h3>Informasi Pilihan Sesi</h3>
                        <p>
                            Peserta dapat memilih sesi sesuai
                            dengan waktu yang diinginkan saat
                            melakukan pendaftaran.
                        </p>
                    </div>
                </div>

                <!-- UNORDERED LIST DAFTAR SESI -->
                <ul class="session-list">

                    <?php foreach ($daftar_sesi as $index => $sesi): ?>
                        <li class="session-item">

                            <div class="sesi-number">
                                <?= $index + 1; ?>
                            </div>

                            <div class="sesi-info">
                                <h3>Sesi <?= $index + 1; ?></h3>
                                <p><?= e($sesi); ?> WIB</p>
                            </div>

                            <span class="session-status">
                                Tersedia
                            </span>

                        </li>
                    <?php endforeach; ?>

                </ul>

                <div class="session-total-info">
                    Total sesi workshop:
                    <strong><?= count($daftar_sesi); ?> Sesi</strong>
                </div>

            </div>
        </section>

        <!-- TOMBOL KEMBALI -->
        <div class="kembali-dashboard">
            <a href="dashboard.php#informasi-ringkasan" class="btn-primary">
                &larr; Kembali ke Dashboard
            </a>
        </div>

        <!-- FOOTER -->
        <footer class="main-footer">
            <p>
                &copy; <?= date('Y'); ?> SIM-EVENT.
                Event Management System.
            </p>
            <p>Universitas Lampung</p>
        </footer>

    </main>
</div>

</body>
</html>