<?php
session_start();

require_once 'koneksi.php';
require_once 'functions.php';

if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit();
}

$totalPeserta = hitungTotalPeserta();
$totalSesi = count($daftar_sesi);
$totalTiket = hitungTotalTiket();
$namaPengguna = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIM-EVENT</title>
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
            <a href="dashboard.php" class="active">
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
                <h1>Dashboard</h1>
                <p>Kelola informasi dan pendaftaran peserta acara di sini.</p>
            </div>
        </header>

        <!-- KOTAK SAMBUTAN -->
        <section class="welcome-section">
            <div class="welcome-content">
                <span class="welcome-label">EVENT MANAGEMENT SYSTEM</span>

                <h2>
                    Halo, <?= e($namaPengguna); ?>!
                </h2>

                <p>
                    Selamat datang di SIM-EVENT. Mulai kelola event kamu
                    dengan mudah melalui satu sistem terintegrasi.
                    <a href="#informasi-ringkasan" class="text-link">
                        Lihat informasi pendaftaran.
                    </a>
                </p>
            </div>
        </section>

        <!-- 1. RINGKASAN STATISTIK -->
        <section class="statistics-container">

            <!-- TOTAL PESERTA -->
            <div class="card stat-card">
                <div class="stat-icon">
                    <?= icon('users'); ?>
                </div>

                <div class="stat-info">
                    <h3>Total Peserta</h3>
                    <p class="stat-number">
                        <?= e($totalPeserta); ?>
                    </p>
                </div>

                <span class="badge-status">Terdaftar</span>
            </div>

            <!-- TOTAL SESI -->
            <div class="card stat-card">
                <div class="stat-icon">
                    <?= icon('calendar'); ?>
                </div>

                <div class="stat-info">
                    <h3>Total Sesi</h3>
                    <p class="stat-number">
                        <?= e($totalSesi); ?>
                    </p>
                </div>

                <span class="badge-status">Tersedia</span>
            </div>

            <!-- TOTAL TIKET -->
            <div class="card stat-card">
                <div class="stat-icon">
                    <?= icon('ticket'); ?>
                </div>

                <div class="stat-info">
                    <h3>Total Tiket</h3>
                    <p class="stat-number">
                        <?= e($totalTiket); ?>
                    </p>
                </div>

                <span class="badge-status">Dipesan</span>
            </div>

        </section>

        <!-- 2. TENTANG SIM-EVENT -->
        <section class="event-card">

            <h3 class="event-title">Tentang SIM-EVENT</h3>

            <div class="event-content">

                <div class="event-description">

                    <p>
                        SIM-EVENT merupakan sistem manajemen event
                        yang digunakan untuk membantu panitia dalam
                        mengelola pendaftaran peserta seminar dan
                        workshop teknologi.
                    </p>

                    <p>
                        Melalui sistem ini, panitia dapat mencatat,
                        melihat, mengubah, dan menghapus data peserta
                        yang telah melakukan pendaftaran.
                    </p>

                    <a href="https://www.unila.ac.id"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-link">
                        Kunjungi Universitas Lampung &rarr;
                    </a>

                </div>

                <div class="event-image">
                    <img src="assets/logo-event.jpeg"
                         alt="Logo atau banner kegiatan SIM-EVENT"
                         width="400"
                         height="250">
                </div>

            </div>

        </section>

        <!-- 3. RUNDOWN ACARA -->
        <section class="rundown-section">

            <div class="section-heading">
                <h2>Rundown Acara</h2>
                <p>
                    Rangkaian kegiatan seminar dan workshop teknologi.
                </p>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th rowspan="2">Hari</th>
                            <th colspan="2">Rangkaian Kegiatan</th>
                            <th rowspan="2">Lokasi</th>
                        </tr>
                        <tr>
                            <th>Sesi Seminar</th>
                            <th>Sesi Workshop</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>Hari ke-1</td>
                            <td>Seminar Nasional AI</td>
                            <td>Workshop Web Modern</td>
                            <td>Aula Gedung G</td>
                        </tr>

                        <tr>
                            <td>Hari ke-2</td>
                            <td>Workshop Keamanan Siber</td>
                            <td>Kompetisi UI/UX</td>
                            <td>Lab Komputer 1 & 2</td>
                        </tr>

                        <tr>
                            <td colspan="4" class="table-note">
                                Catatan: Peserta wajib melakukan
                                registrasi ulang 30 menit sebelum
                                sesi dimulai.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </section>

        <!-- 4. INFORMASI PENDAFTARAN -->
        <section class="information-section" id="informasi-ringkasan">

            <div class="information-wrapper">

                <div class="section-heading">
                    <h2>Informasi Pendaftaran</h2>
                    <p>
                        Informasi mengenai tahapan registrasi dan
                        pilihan sesi workshop SIM-EVENT.
                    </p>
                </div>

                <div class="information-grid">

                    <!-- KARTU ALUR REGISTRASI -->
                    <article class="info-card">

                        <div class="info-card-icon">
                            <?= icon('clipboard-list'); ?>
                        </div>

                        <h3>Alur Registrasi</h3>

                        <p class="info-text">
                            Ketahui tahapan yang perlu diperhatikan
                            dalam proses pendaftaran peserta SIM-EVENT.
                        </p>

                        <div class="summary-info">
                            <strong>5 Tahapan Registrasi</strong>
                            <p>
                                Pelajari langkah-langkah pengisian
                                data peserta sebelum melakukan pendaftaran.
                            </p>
                        </div>

                        <a href="detail_alur.php" class="btn-primary">
                            Lihat Detail &rarr;
                        </a>

                    </article>

                    <!-- KARTU DAFTAR SESI -->
                    <article class="info-card">

                        <div class="info-card-icon">
                            <?= icon('calendar'); ?>
                        </div>

                        <h3>Daftar Sesi Workshop</h3>

                        <p class="info-text">
                            Tersedia beberapa pilihan waktu workshop
                            yang dapat disesuaikan dengan kebutuhan peserta.
                        </p>

                        <div class="summary-info">
                            <strong>Total Sesi Tersedia</strong>
                            <p class="session-total">
                                <?= e($totalSesi); ?> Sesi
                            </p>
                        </div>

                        <a href="sesi.php" class="btn-primary">
                            Lihat Daftar Sesi &rarr;
                        </a>

                    </article>

                </div>
            </div>
        </section>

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