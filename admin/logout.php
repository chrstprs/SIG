<?php
// Mulai session
session_start();

// Hapus semua session
session_unset();
session_destroy();

// Arahkan ke halaman login setelah logout
header("location: login.php");
exit();
?>
