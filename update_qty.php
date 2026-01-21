<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $action = $_POST['action'];
    $response = ['success' => false];
    
    if (isset($_SESSION['keranjang'])) {
        foreach ($_SESSION['keranjang'] as $key => &$item) {
            if ($item['id'] == $id) {
                if ($action == 'increase') {
                    $item['jumlah']++;
                    $response['success'] = true;
                    $response['new_qty'] = $item['jumlah'];
                } elseif ($action == 'decrease') {
                    if ($item['jumlah'] > 1) {
                        $item['jumlah']--;
                        $response['success'] = true;
                        $response['new_qty'] = $item['jumlah'];
                    } else {
                        // Hapus item jika jumlah = 1
                        unset($_SESSION['keranjang'][$key]);
                        $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
                        $response['success'] = true;
                        $response['new_qty'] = 0;
                        $response['removed'] = true;
                    }
                }
                break;
            }
        }
        
        $response['cart_count'] = count($_SESSION['keranjang']);
        
        // Hitung ulang total
        $total_harga = 0;
        foreach ($_SESSION['keranjang'] as $item) {
            $total_harga += $item['harga'] * $item['jumlah'];
        }
        $response['subtotal'] = $total_harga;
        $response['total'] = $total_harga + 25000; // ongkir
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
}
?>