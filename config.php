<?php
// config.php - File konfigurasi utama

// Cek status session sebelum memulai
if (session_status() === PHP_SESSION_NONE) {
    // Mulai session
    session_start();
    
    // Inisialisasi keranjang jika belum ada
    if (!isset($_SESSION['keranjang'])) {
        $_SESSION['keranjang'] = [];
    }
}

// Error reporting untuk development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone (untuk Indonesia)
date_default_timezone_set('Asia/Jakarta');

// Fungsi helper untuk format Rupiah
function formatRupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Fungsi untuk redirect
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Fungsi untuk sanitasi input
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}
?>