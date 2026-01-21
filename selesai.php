<?php
require_once 'config.php';
;
if (!isset($_SESSION['pesanan'])) {
    header("Location: index.php");
    exit();
}

$pesanan = $_SESSION['pesanan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Fashion - Pesanan Selesai</title>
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
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="produk.php">Produk</a></li>
                    <li><a href="keranjang.php">Keranjang <span class="cart-count">0</span></a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Pesanan Selesai -->
    <section class="order-success">
        <div class="container">
            <div class="success-message">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2>Pesanan Berhasil Diproses!</h2>
                <p class="success-text">Terima kasih telah berbelanja di FashionStore. Pesanan Anda sedang diproses.</p>
                
                <div class="order-details">
                    <div class="detail-card">
                        <h3>Detail Pesanan</h3>
                        <div class="detail-item">
                            <span>Nomor Pesanan</span>
                            <strong><?php echo $pesanan['no_pesanan']; ?></strong>
                        </div>
                        <div class="detail-item">
                            <span>Tanggal Pesanan</span>
                            <span><?php echo $pesanan['tanggal']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span>Total Pembayaran</span>
                            <strong class="total-price">Rp <?php echo number_format($pesanan['total'], 0, ',', '.'); ?></strong>
                        </div>
                    </div>
                    
                    <div class="detail-card">
                        <h3>Informasi Pengiriman</h3>
                        <div class="detail-item">
                            <span>Nama Penerima</span>
                            <span><?php echo $pesanan['nama']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span>Email</span>
                            <span><?php echo $pesanan['email']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span>Telepon</span>
                            <span><?php echo $pesanan['telepon']; ?></span>
                        </div>
                        <div class="detail-item">
                            <span>Alamat</span>
                            <span><?php echo $pesanan['alamat']; ?>, <?php echo $pesanan['kota']; ?>, <?php echo $pesanan['kodepos']; ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="payment-info">
                    <h3>Informasi Pembayaran</h3>
                    <p>Silakan transfer ke salah satu rekening berikut:</p>
                    <div class="payment-methods">
                        <div class="payment-method">
                            <i class="fas fa-university"></i>
                            <div>
                                <strong>Bank BCA</strong>
                                <p>1234567890 (FashionStore ID)</p>
                            </div>
                        </div>
                        <div class="payment-method">
                            <i class="fas fa-university"></i>
                            <div>
                                <strong>Bank Mandiri</strong>
                                <p>0987654321 (FashionStore ID)</p>
                            </div>
                        </div>
                        <div class="payment-method">
                            <i class="fas fa-wallet"></i>
                            <div>
                                <strong>OVO/Gopay/Dana</strong>
                                <p>081234567890 (FashionStore)</p>
                            </div>
                        </div>
                    </div>
                    <p class="note">Harap melakukan pembayaran dalam waktu 24 jam. Setelah pembayaran, konfirmasi via WhatsApp ke 081234567890 dengan menyertakan bukti transfer dan nomor pesanan.</p>
                </div>
                
                <div class="action-buttons">
                    <a href="index.php" class="btn"><i class="fas fa-home"></i> Kembali ke Beranda</a>
                    <a href="produk.php" class="btn btn-secondary"><i class="fas fa-shopping-bag"></i> Lanjut Belanja</a>
                    <button onclick="window.print()" class="btn btn-print"><i class="fas fa-print"></i> Cetak Invoice</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>FashionStore</h3>
                    <p>Toko fashion online terlengkap dengan produk berkualitas dan harga terbaik.</p>
                </div>
                <div class="footer-section">
                    <h3>Kontak</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Jl. Fashion No. 123, Jakarta</p>
                    <p><i class="fas fa-phone"></i> (021) 1234-5678</p>
                    <p><i class="fas fa-envelope"></i> info@fashionstore.com</p>
                </div>
                <div class="footer-section">
                    <h3>Kategori</h3>
                    <ul>
                        <li><a href="produk.php?kategori=sepatu">Sepatu</a></li>
                        <li><a href="produk.php?kategori=baju">Baju</a></li>
                        <li><a href="produk.php?kategori=celana">Celana</a></li>
                        <li><a href="produk.php?kategori=sendal">Sendal</a></li>
                        <li><a href="produk.php?kategori=topi">Topi</a></li>
                        <li><a href="produk.php?kategori=hoodie">Hoodie</a></li>
                        <li><a href="produk.php?kategori=jaket">Jaket</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2023 FashionStore. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>