<?php
require_once 'config.php';
;

if (isset($_GET['key'])) {
    $key = $_GET['key'];
    
    if (isset($_SESSION['keranjang'][$key])) {
        unset($_SESSION['keranjang'][$key]);
        // Reindex array
        $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
        $_SESSION['message'] = "Produk berhasil dihapus dari keranjang";
    }
}

header("Location: keranjang.php");
exit();
?>