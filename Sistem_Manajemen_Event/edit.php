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

if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Mengambil data peserta berdasarkan ID
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM peserta_event WHERE id = ?"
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

// Memproses perubahan data
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $kode_tiket = trim($_POST['kode_tiket'] ?? '');
    $nama_peserta = trim($_POST['nama_peserta'] ?? '');
    $instansi = trim($_POST['instansi'] ?? '');
    $jumlah_tiket = (int) ($_POST['jumlah_tiket'] ?? 0);
    $jenis_peserta = $_POST['jenis_peserta'] ?? '';
    $fasilitas_array = $_POST['fasilitas'] ?? [];
    $tanggal_daftar = $_POST['tanggal_daftar'] ?? '';
    $jam_sesi = $_POST['jam_sesi'] ?? '';

    // Memastikan fasilitas berbentuk array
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

    // Menggabungkan pilihan checkbox
    $fasilitas = implode(", ", $fasilitas_valid);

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
        $pesan = "Semua data wajib diisi dengan benar.";

    } else {

        // Query untuk memperbarui data peserta
        $update = mysqli_prepare(
            $conn,
            "UPDATE peserta_event SET
                kode_tiket = ?,
                nama_peserta = ?,
                instansi = ?,
                jumlah_tiket = ?,
                jenis_peserta = ?,
                fasilitas = ?,
                tanggal_daftar = ?,
                jam_sesi = ?
             WHERE id = ?"
        );

        if ($update) {

            mysqli_stmt_bind_param(
                $update,
                "sssissssi",
                $kode_tiket,
                $nama_peserta,
                $instansi,
                $jumlah_tiket,
                $jenis_peserta,
                $fasilitas,
                $tanggal_daftar,
                $jam_sesi,
                $id
            );

            if (mysqli_stmt_execute($update)) {
                mysqli_stmt_close($update);

                header("Location: index.php");
                exit();

            } else {
                $pesan = "Gagal mengubah data peserta.";
            }

            mysqli_stmt_close($update);

        } else {
            $pesan = "Query perubahan data gagal diproses.";
        }
    }

    // Memperbarui data tampilan jika validasi gagal
    $data['kode_tiket'] = $kode_tiket;
    $data['nama_peserta'] = $nama_peserta;
    $data['instansi'] = $instansi;
    $data['jumlah_tiket'] = $jumlah_tiket;
    $data['jenis_peserta'] = $jenis_peserta;
    $data['fasilitas'] = $fasilitas;
    $data['tanggal_daftar'] = $tanggal_daftar;
    $data['jam_sesi'] = $jam_sesi;
}

// Mengubah string fasilitas menjadi array
$fasilitas_terpilih = array_map(
    'trim',
    explode(",", $data['fasilitas'])
);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peserta | SIM-EVENT</title>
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
                <h2>Edit Peserta</h2>
                <p>Perbarui informasi peserta yang telah terdaftar.</p>
            </div>
        </header>

        <section class="container">

            <h2>Form Edit Peserta</h2>

            <?php if ($pesan !== ''): ?>
                <p class="pesan-error">
                    <?= e($pesan); ?>
                </p>
            <?php endif; ?>

            <form action="edit.php?id=<?= $id; ?>" method="POST">

                <fieldset>
                    <legend>Informasi Peserta</legend>

                    <label for="kode_tiket">Kode Tiket</label>
                    <input
                        type="text"
                        id="kode_tiket"
                        name="kode_tiket"
                        list="daftar-kode"
                        value="<?= e($data['kode_tiket']); ?>"
                        required>

                    <datalist id="daftar-kode">
                        <option value="EVT-VIP-01">
                        <option value="EVT-REG-02">
                        <option value="EVT-STD-03">
                    </datalist>

                    <label for="nama_peserta">Nama Peserta</label>
                    <input
                        type="text"
                        id="nama_peserta"
                        name="nama_peserta"
                        value="<?= e($data['nama_peserta']); ?>"
                        required>

                    <label for="instansi">Instansi / Asal Kampus</label>
                    <select id="instansi" name="instansi" required>

                        <option value="">-- Pilih Instansi --</option>

                        <?php foreach ($daftar_instansi as $instansi_item): ?>
                            <option
                                value="<?= e($instansi_item); ?>"
                                <?= ($data['instansi'] === $instansi_item) ? 'selected' : ''; ?>>

                                <?= e($instansi_item); ?>

                            </option>
                        <?php endforeach; ?>

                    </select>

                    <label for="jumlah_tiket">Jumlah Tiket</label>
                    <input
                        type="number"
                        id="jumlah_tiket"
                        name="jumlah_tiket"
                        min="1"
                        value="<?= e($data['jumlah_tiket']); ?>"
                        required>

                </fieldset>

                <fieldset>
                    <legend>Jenis Peserta</legend>

                    <label>
                        <input
                            type="radio"
                            name="jenis_peserta"
                            value="Mahasiswa"
                            <?= ($data['jenis_peserta'] === 'Mahasiswa') ? 'checked' : ''; ?>
                            required>

                        Mahasiswa
                    </label>

                    <label>
                        <input
                            type="radio"
                            name="jenis_peserta"
                            value="Umum"
                            <?= ($data['jenis_peserta'] === 'Umum') ? 'checked' : ''; ?>>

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

                    <label for="tanggal_daftar">Tanggal Pendaftaran</label>
                    <input
                        type="date"
                        id="tanggal_daftar"
                        name="tanggal_daftar"
                        value="<?= e($data['tanggal_daftar']); ?>"
                        required>

                    <label for="jam_sesi">Jam Sesi</label>
                    <input
                        type="time"
                        id="jam_sesi"
                        name="jam_sesi"
                        value="<?= e($data['jam_sesi']); ?>"
                        required>

                </fieldset>

                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>

                <a href="index.php" class="btn">
                    Batal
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