<?php
session_start();

require_once 'koneksi.php';
require_once 'functions.php';

// Proteksi halaman
if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit();
}

$pesan_error = "";

// Mengambil fasilitas yang sebelumnya dipilih
$fasilitas_terpilih = $_POST['fasilitas'] ?? [];

if (!is_array($fasilitas_terpilih)) {
    $fasilitas_terpilih = [];
}

// Memproses data ketika tombol Simpan ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $kode_tiket = trim($_POST['kode_tiket'] ?? '');
    $nama_peserta = trim($_POST['nama_peserta'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $jumlah_tiket = (int) ($_POST['jumlah_tiket'] ?? 0);
    $jenis_peserta = $_POST['jenis_peserta'] ?? '';
    $tanggal_daftar = $_POST['tanggal_daftar'] ?? '';
    $jam_sesi = $_POST['jam_sesi'] ?? '';

    // Nama panitia diambil dari session pengguna yang login
    $nama_panitia = $_SESSION['nama'];

    // Memastikan fasilitas berbentuk array
    $fasilitas_array = $_POST['fasilitas'] ?? [];

    if (!is_array($fasilitas_array)) {
        $fasilitas_array = [];
    }

    // Daftar fasilitas yang diperbolehkan
    $daftar_fasilitas = [
        'Sertifikat Cetak',
        'Modul Workshop',
        'Makan Siang'
    ];

    // Memastikan pilihan fasilitas valid
    $fasilitas_valid = array_intersect(
        $fasilitas_array,
        $daftar_fasilitas
    );

    // Validasi input
    if (
        $kode_tiket === '' ||
        $nama_peserta === '' ||
        $instansi === '' ||
        $jumlah_tiket < 1 ||
        !in_array($jenis_peserta, ['Mahasiswa', 'Umum'], true) ||
        empty($fasilitas_valid) ||
        $tanggal_daftar === '' ||
        $jam_sesi === ''
    ) {
        $pesan_error = "Semua data wajib diisi dengan benar.";
    } else {

        // Menggabungkan pilihan checkbox menjadi satu teks
        $fasilitas = implode(", ", $fasilitas_valid);

        // Menyimpan data menggunakan prepared statement
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO peserta_event
            (
                kode_tiket,
                nama_peserta,
                instansi,
                jumlah_tiket,
                jenis_peserta,
                fasilitas,
                tanggal_daftar,
                jam_sesi,
                nama_panitia
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sssisssss",
                $kode_tiket,
                $nama_peserta,
                $instansi,
                $jumlah_tiket,
                $jenis_peserta,
                $fasilitas,
                $tanggal_daftar,
                $jam_sesi,
                $nama_panitia
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);

                header("Location: index.php");
                exit();
            } else {
                $pesan_error = "Data peserta gagal disimpan.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $pesan_error = "Query penyimpanan data gagal diproses.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta | SIM-EVENT</title>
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
                <h2>Tambah Peserta</h2>
                <p>Formulir pendaftaran peserta kegiatan SIM-EVENT.</p>
            </div>
        </header>

        <section class="container">

            <h2>Formulir Pendaftaran Peserta</h2>

            <p>Silakan isi seluruh informasi peserta berikut.</p>

            <?php if ($pesan_error !== ""): ?>
                <p class="pesan-error">
                    <?= e($pesan_error); ?>
                </p>
            <?php endif; ?>

            <form action="tambah.php" method="POST">

                <fieldset>
                    <legend>Informasi Peserta</legend>

                    <input
                        type="hidden"
                        name="nama_panitia"
                        value="<?= e($_SESSION['nama']); ?>">

                    <label for="kode_tiket">Kode Tiket</label>
                    <input
                        type="text"
                        id="kode_tiket"
                        name="kode_tiket"
                        list="daftar_kode"
                        placeholder="Contoh: EVT-REG-02"
                        value="<?= e($_POST['kode_tiket'] ?? ''); ?>"
                        required>

                    <datalist id="daftar_kode">
                        <option value="EVT-VIP-01">
                        <option value="EVT-REG-02">
                        <option value="EVT-STD-03">
                    </datalist>

                    <label for="nama_peserta">Nama Peserta</label>
                    <input
                        type="text"
                        id="nama_peserta"
                        name="nama_peserta"
                        placeholder="Masukkan nama peserta"
                        value="<?= e($_POST['nama_peserta'] ?? ''); ?>"
                        required>

                    <label for="instansi">Instansi / Asal Kampus</label>
                    <select id="instansi" name="instansi" required>

                        <option value="">-- Pilih Instansi --</option>

                        <?php foreach ($daftar_instansi as $item): ?>
                            <option
                                value="<?= e($item); ?>"
                                <?= (($_POST['instansi'] ?? '') === $item) ? 'selected' : ''; ?>>

                                <?= e($item); ?>

                            </option>
                        <?php endforeach; ?>

                    </select>

                    <label for="jumlah_tiket">Jumlah Tiket</label>
                    <input
                        type="number"
                        id="jumlah_tiket"
                        name="jumlah_tiket"
                        min="1"
                        placeholder="Masukkan jumlah tiket"
                        value="<?= e($_POST['jumlah_tiket'] ?? ''); ?>"
                        required>

                </fieldset>

                <fieldset>
                    <legend>Jenis Peserta</legend>

                    <label>
                        <input
                            type="radio"
                            name="jenis_peserta"
                            value="Mahasiswa"
                            <?= (($_POST['jenis_peserta'] ?? '') === 'Mahasiswa') ? 'checked' : ''; ?>
                            required>

                        Mahasiswa
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="jenis_peserta"
                            value="Umum"
                            <?= (($_POST['jenis_peserta'] ?? '') === 'Umum') ? 'checked' : ''; ?>>

                        Umum
                    </label>

                </fieldset>

                <fieldset>
                    <legend>Fasilitas Tambahan</legend>

                    <label>
                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="Sertifikat Cetak"
                            <?= in_array('Sertifikat Cetak', $fasilitas_terpilih, true) ? 'checked' : ''; ?>>

                        Sertifikat Cetak
                    </label>

                    <label>
                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="Modul Workshop"
                            <?= in_array('Modul Workshop', $fasilitas_terpilih, true) ? 'checked' : ''; ?>>

                        Modul Workshop
                    </label>

                    <label>
                        <input
                            type="checkbox"
                            name="fasilitas[]"
                            value="Makan Siang"
                            <?= in_array('Makan Siang', $fasilitas_terpilih, true) ? 'checked' : ''; ?>>

                        Makan Siang
                    </label>

                </fieldset>

                <fieldset>
                    <legend>Jadwal Pendaftaran</legend>

                    <label for="tanggal_daftar">Tanggal Daftar</label>
                    <input
                        type="date"
                        id="tanggal_daftar"
                        name="tanggal_daftar"
                        value="<?= e($_POST['tanggal_daftar'] ?? ''); ?>"
                        required>

                    <label for="jam_sesi">Jam Sesi Workshop</label>
                    <input
                        type="time"
                        id="jam_sesi"
                        name="jam_sesi"
                        value="<?= e($_POST['jam_sesi'] ?? ''); ?>"
                        required>

                </fieldset>

                <button type="submit" class="btn">
                    Simpan Peserta
                </button>

                <a href="index.php" class="btn">
                    Kembali
                </a>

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