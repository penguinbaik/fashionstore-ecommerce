<?php
require_once 'config.php';
;
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Fungsi untuk mencari produk dalam keranjang berdasarkan ID
function findProductInCart($id) {
    foreach ($_SESSION['keranjang'] as $key => $item) {
        if ($item['id'] == $id) {
            return $key;
        }
    }
    return -1;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $gambar = $_POST['gambar'];
    $action = isset($_POST['action']) ? $_POST['action'] : 'add';
    
    // Cari apakah produk sudah ada di keranjang
    $productIndex = findProductInCart($id);
    
    if ($productIndex !== -1) {
        // Produk sudah ada di keranjang, update jumlah
        if ($action == 'increase') {
            $_SESSION['keranjang'][$productIndex]['jumlah']++;
        } elseif ($action == 'decrease') {
            if ($_SESSION['keranjang'][$productIndex]['jumlah'] > 1) {
                $_SESSION['keranjang'][$productIndex]['jumlah']--;
            } else {
                // Jika jumlah menjadi 0, hapus produk dari keranjang
                unset($_SESSION['keranjang'][$productIndex]);
                $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
            }
        } else {
            // Default action: tambah jumlah
            $_SESSION['keranjang'][$productIndex]['jumlah']++;
        }
    } else {
        // Produk belum ada di keranjang, tambahkan baru
        if ($action == 'add' || $action == 'increase') {
            $_SESSION['keranjang'][] = [
                'id' => $id,
                'nama' => $nama,
                'harga' => $harga,
                'gambar' => $gambar,
                'jumlah' => 1
            ];
        }
    }
    
    // Redirect kembali ke halaman sebelumnya
    $referer = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: $referer");
    exit();
}
?>