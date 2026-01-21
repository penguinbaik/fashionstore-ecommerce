    <?php
require_once 'config.php';
;
if (!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
    header("Location: keranjang.php");
    exit();
}

$total_harga = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $total_harga += $item['harga'] * $item['jumlah'];
}
$total_bayar = $total_harga + 25000; // Ongkir

// Proses checkout jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Simpan data pesanan (biasanya ke database)
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $alamat = $_POST['alamat'];
    $kota = $_POST['kota'];
    $kodepos = $_POST['kodepos'];
    
    // Generate nomor pesanan
    $no_pesanan = 'ORD' . date('YmdHis') . rand(100, 999);
    
    // Simpan data pesanan ke session untuk ditampilkan di halaman selesai
    $_SESSION['pesanan'] = [
        'no_pesanan' => $no_pesanan,
        'nama' => $nama,
        'email' => $email,
        'telepon' => $telepon,
        'alamat' => $alamat,
        'kota' => $kota,
        'kodepos' => $kodepos,
        'total' => $total_bayar,
        'tanggal' => date('d-m-Y H:i:s')
    ];
    
    // Kosongkan keranjang
    $_SESSION['keranjang'] = [];
    
    // Redirect ke halaman selesai
    header("Location: selesai.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Fashion - Checkout</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="logo">
                <h1><i class="fas fa-shopping-bag"></i> FashionStore</h1>
            </div>
            <nav>
                <ul>
                    <li><a href