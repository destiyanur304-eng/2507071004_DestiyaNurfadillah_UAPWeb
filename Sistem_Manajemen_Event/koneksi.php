<?php
// 1. KONSTANTA NAMA EVENT
const NAMA_EVENT = "SIM-EVENT";
const TAHUN_EVENT = 2026;


// 2. KONEKSI DATABASE
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_uap_simevent";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}


// 3. ARRAY DAFTAR INSTANSI
$daftar_instansi = [
    "Universitas Lampung",
    "Institut Teknologi Sumatera",
    "Universitas Bandar Lampung",
    "Politeknik Negeri Lampung",
    "Umum / Lainnya"
];


// 4. ARRAY DAFTAR SESI
$daftar_sesi = [
    "08:00 - 10:00",
    "10:00 - 12:00",
    "13:00 - 15:00",
    "15:00 - 17:00"
];


// 5. FUNGSI DENGAN VARIABLE SCOPE GLOBAL
function hitungTotalPeserta() {
    global $conn;

    $query = mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total FROM peserta_event"
    );

    if ($query) {
        $data = mysqli_fetch_assoc($query);
        return $data['total'];
    }

    return 0;
}


// 6. FUNGSI MENGHITUNG TOTAL TIKET
function hitungTotalTiket() {
    global $conn;

    $query = mysqli_query(
        $conn,
        "SELECT SUM(jumlah_tiket) AS total FROM peserta_event"
    );

    if ($query) {
        $data = mysqli_fetch_assoc($query);
        return $data['total'] ?? 0;
    }

    return 0;
}


// 7. FUNGSI DENGAN VARIABLE SCOPE STATIC
function nomorUrut() {
    static $nomor = 0;
    $nomor++;
    return $nomor;
}

?>