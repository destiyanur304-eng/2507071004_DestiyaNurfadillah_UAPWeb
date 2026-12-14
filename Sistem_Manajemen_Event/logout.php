<?php
session_start();

// Menghapus seluruh data session
$_SESSION = [];

// Menghapus session
session_destroy();

// Mengarahkan pengguna ke halaman login
header("Location: auth.php");
exit();
?>