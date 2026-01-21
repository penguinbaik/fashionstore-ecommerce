<?php
// akun.php - Redirect ke modal login
session_start();

// Jika sudah login, redirect ke profile
if (isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit();
} else {
    // Jika belum login, redirect ke index dengan modal login
    header('Location: index.php#login');
    exit();
}
?>