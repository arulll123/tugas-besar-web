<?php
session_start();

// Jika user sudah memiliki session (sudah login), arahkan ke Dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: modules/dashboard/index.php");
    exit;
} else {
    // Jika belum login, arahkan ke halaman login
    header("Location: login.php");
    exit;
}
?>
