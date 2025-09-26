<?php
session_start();

// Hapus semua variabel session
session_unset();

// Hancurkan sesi
session_destroy();

// Arahkan kembali ke halaman utama
header("Location: login.php");
exit;
?>