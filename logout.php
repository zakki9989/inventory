<?php
// Memulai session
session_start();

// Menghapus semua data session
session_unset();

// Menghancurkan session yang berjalan
session_destroy();

// Mengalihkan halaman kembali ke halaman login
header("Location: dashboard.php");
exit();
?>