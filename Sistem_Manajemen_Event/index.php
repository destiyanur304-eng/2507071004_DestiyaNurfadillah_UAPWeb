<?php
session_start();

require_once 'koneksi.php';
require_once 'functions.php';

// Proteksi halaman: harus login terlebih dahulu
if (!isset($_SESSION['id'])) {
    header("Location: auth.php");
    exit();
}

// Mengambil nama panitia yang sedang login
$nama_panitia = $_SESSION['nama'];

// Mengambil parameter pencarian dan filter dari URL
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : "";
$filter_instansi = isset($_GET['instansi']) ? trim($_GET['instansi']) : "";
$filter_jenis = isset($_GET['jenis']) ? trim($_GET['jenis']) : "";

// Menyiapkan kondisi pencarian dan filter
$where = [];
$params = [];
$types = "";

// Pencarian berdasarkan nama, kode tiket, atau instansi
if ($cari != "") {
    $where[] = "(nama_peserta LIKE ? OR kode_tiket LIKE ? OR instansi LIKE ?)";

    $keyword = "%" . $cari . "%";

    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;

    $types .= "sss";
}

// Filter berdasarkan instansi
if ($filter_instansi != "") {
    $where[] = "instansi = ?";
    $params[] = $filter_instansi;
    $types .= "s";
}

// Filter berdasarkan jenis peserta
if ($filter_jenis != "") {
    $where[] = "jenis_peserta = ?";
    $params[] = $filter_jenis;
    $types .= "s";
}

// Menyusun query berdasarkan kondisi yang dipilih
$sql = "SELECT * FROM peserta_event";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY id DESC";

// Menjalankan query menggunakan prepared statement
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query gagal disiapkan: " . mysqli_error($conn));
}

// Mengikat parameter jika tersedia
if (!empty($params)) {
    $bindParams = [$stmt, $types];

    foreach ($params as $key => $value) {
        $bindParams[] = &$params[$key];
    }

    call_user_func_array("mysqli_stmt_bind_param", $bindParams);
}

// Menjalankan query
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peserta | SIM-EVENT</title>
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

            <a href="index.php" class="active">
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

    <!-- AREA KONTEN -->
    <main class="content-area">

        <!-- HEADER KONTEN -->
        <header class="content-header">
            <div>
                <h1>Data Peserta</h1>
                <p>
                    Sistem pengelolaan dan pendaftaran peserta
                    event SIM-EVENT.
                </p>
            </div>
        </header>

        <!-- SECTION DATA PESERTA -->
        <section class="container">

            <h2>Daftar Peserta Event</h2>

            <p>
                Berikut merupakan daftar peserta yang telah mendaftar
                pada event SIM-EVENT.
            </p>

            <!-- AKSI DATA -->
            <div class="aksi-data">

                <a href="tambah.php" class="btn">
                    + Tambah Peserta
                </a>

                <!-- FORM PENCARIAN DAN FILTER -->
                <form
                    action="index.php"
                    method="GET"
                    class="form-pencarian">

                    <!-- Pencarian -->
                    <input
                        type="search"
                        name="cari"
                        placeholder="Cari nama, kode tiket, atau instansi..."
                        value="<?= e($cari); ?>">

                    <!-- Filter Instansi -->
                    <select name="instansi">

                        <option value="">Semua Instansi</option>

                        <?php foreach ($daftar_instansi as $instansi): ?>

                            <option
                                value="<?= e($instansi); ?>"
                                <?= ($filter_instansi == $instansi) ? 'selected' : ''; ?>>

                                <?= e($instansi); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                    <!-- Filter Jenis Peserta -->
                    <select name="jenis">

                        <option value="">Semua Jenis Peserta</option>

                        <option
                            value="Mahasiswa"
                            <?= ($filter_jenis == "Mahasiswa") ? 'selected' : ''; ?>>

                            Mahasiswa

                        </option>

                        <option
                            value="Umum"
                            <?= ($filter_jenis == "Umum") ? 'selected' : ''; ?>>

                            Umum

                        </option>

                    </select>

                    <button type="submit" class="btn">
                        Cari / Filter
                    </button>

                    <a href="index.php" class="btn">
                        Reset
                    </a>

                </form>

            </div>

            <!-- INFORMASI HASIL PENCARIAN DAN FILTER -->
            <?php if (
                $cari != "" ||
                $filter_instansi != "" ||
                $filter_jenis != ""
            ): ?>

                <p>
                    Hasil pencarian dan filter:

                    <?php if ($cari != ""): ?>
                        <strong>
                            Kata kunci: <?= e($cari); ?>
                        </strong>
                    <?php endif; ?>

                    <?php if ($filter_instansi != ""): ?>
                        <strong>
                            Instansi: <?= e($filter_instansi); ?>
                        </strong>
                    <?php endif; ?>

                    <?php if ($filter_jenis != ""): ?>
                        <strong>
                            Jenis: <?= e($filter_jenis); ?>
                        </strong>
                    <?php endif; ?>

                </p>

            <?php endif; ?>

            <!-- TABEL DATA PESERTA -->
            <div class="table-container">

                <table>

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode Tiket</th>
                            <th>Nama Peserta</th>
                            <th>Instansi</th>
                            <th>Jumlah Tiket</th>
                            <th>Jenis Peserta</th>
                            <th>Fasilitas</th>
                            <th>Tanggal Daftar</th>
                            <th>Jam Sesi</th>
                            <th>Panitia Pencatat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $nomor = 1;

                        if ($hasil && mysqli_num_rows($hasil) > 0):

                            while ($peserta = mysqli_fetch_assoc($hasil)):
                        ?>

                            <tr>

                                <td>
                                    <?= $nomor++; ?>
                                </td>

                                <td>
                                    <?= e($peserta['kode_tiket']); ?>
                                </td>

                                <td>
                                    <?= e($peserta['nama_peserta']); ?>
                                </td>

                                <td>
                                    <?= e($peserta['instansi']); ?>
                                </td>

                                <td>
                                    <?= e($peserta['jumlah_tiket']); ?>
                                </td>

                                <td>
                                    <?= e($peserta['jenis_peserta']); ?>
                                </td>

                                <td>
                                    <?= e($peserta['fasilitas']); ?>
                                </td>

                                <td>
                                    <?= e($peserta['tanggal_daftar']); ?>
                                </td>

                                <td>
                                    <?= e($peserta['jam_sesi']); ?>
                                </td>

                                <td>
                                    <?= e($nama_panitia); ?>
                                </td>

                                <td>

                                    <a
                                        href="edit.php?id=<?= (int) $peserta['id']; ?>"
                                        class="btn-edit">

                                        Edit

                                    </a>

                                    <a
                                        href="hapus.php?id=<?= (int) $peserta['id']; ?>"
                                        class="btn-hapus">

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                        <?php
                            endwhile;

                        else:
                        ?>

                            <tr>
                                <td colspan="11">
                                    Data peserta tidak ditemukan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="main-footer">

            <p>
                &copy; <?= date('Y'); ?> SIM-EVENT |
                Sistem Manajemen Event
            </p>

            <p>Universitas Lampung</p>

        </footer>

    </main>

</div>

</body>
</html>