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
    <title>Detail Alur Registrasi - SIM-EVENT</title>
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
                <h1>Detail Alur Registrasi</h1>
                <p>
                    Panduan tahapan pendaftaran peserta SIM-EVENT.
                </p>
            </div>
        </header>

        <!-- KARTU DETAIL REGISTRASI -->
        <section class="registration-detail">

            <div class="section-heading">
                <h2>5 Tahapan Registrasi</h2>
                <p>
                    Perhatikan setiap tahapan berikut sebelum
                    menyelesaikan proses pendaftaran.
                </p>
            </div>

            <!-- ORDERED LIST ALUR REGISTRASI -->
            <ol class="registration-steps">

                <li class="registration-step">
                    <span>01</span>
                    <div>
                        <h3>Mengisi Data Diri</h3>
                        <p>
                            Mengisi nama lengkap peserta sesuai
                            dengan identitas yang digunakan.
                        </p>
                    </div>
                </li>

                <li class="registration-step">
                    <span>02</span>
                    <div>
                        <h3>Mengisi Informasi Instansi</h3>
                        <p>
                            Memilih atau mengisi instansi asal
                            peserta sesuai dengan pilihan yang tersedia.
                        </p>
                    </div>
                </li>

                <li class="registration-step">
                    <span>03</span>
                    <div>
                        <h3>Menentukan Jumlah Tiket</h3>
                        <p>
                            Memasukkan jumlah tiket yang ingin
                            didaftarkan.
                        </p>
                    </div>
                </li>

                <li class="registration-step">
                    <span>04</span>
                    <div>
                        <h3>Memilih Jenis Peserta dan Fasilitas</h3>
                        <p>
                            Menentukan kategori peserta serta
                            fasilitas yang tersedia.
                        </p>
                    </div>
                </li>

                <li class="registration-step">
                    <span>05</span>
                    <div>
                        <h3>Menentukan Tanggal dan Sesi Workshop</h3>
                        <p>
                            Memilih tanggal dan jadwal sesi workshop
                            yang tersedia sebelum menyelesaikan
                            pengisian data.
                        </p>
                    </div>
                </li>

            </ol>

            <div class="registration-note">
                <strong>Catatan:</strong>
                Pastikan seluruh informasi yang dimasukkan sudah
                benar sebelum menyelesaikan pendaftaran.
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