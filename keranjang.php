<?php
// Cek session status sebelum memulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Hitung total harga
$total_harga = 0;
$total_items = 0;
foreach ($_SESSION['keranjang'] as $item) {
    $total_harga += $item['harga'] * $item['jumlah'];
    $total_items += $item['jumlah'];
}

// Ongkir
$ongkir = 25000;
$total_bayar = $total_harga + $ongkir;

// Jika ada action hapus semua
if (isset($_GET['clear_cart']) && $_GET['clear_cart'] == '1') {
    $_SESSION['keranjang'] = [];
    header("Location: keranjang.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - FashionStore</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for cart page */
        .cart-page {
            padding: 60px 0;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            min-height: 70vh;
        }
        
        .cart-header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .cart-header h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 42px;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .cart-header h1::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background-color: var(--primary-color);
        }
        
        .cart-header p {
            color: var(--gray);
            font-size: 16px;
        }
        
        .cart-breadcrumb {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .cart-breadcrumb a {
            color: var(--gray);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .cart-breadcrumb a:hover {
            color: var(--primary-color);
        }
        
        .cart-breadcrumb i {
            margin: 0 10px;
            color: var(--gray);
            font-size: 12px;
        }
        
        .cart-breadcrumb .active {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        /* Empty Cart Styles */
        .empty-cart {
            text-align: center;
            padding: 60px 40px;
            background-color: var(--white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            max-width: 600px;
            margin: 0 auto;
        }
        
        .empty-cart-icon {
            width: 120px;
            height: 120px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
        }
        
        .empty-cart-icon i {
            font-size: 48px;
            color: var(--gray);
        }
        
        .empty-cart h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: var(--secondary-color);
            margin-bottom: 15px;
        }
        
        .empty-cart p {
            color: var(--gray);
            font-size: 16px;
            margin-bottom: 30px;
            max-width: 400px;
            margin-left: auto;
        margin-right: auto;
        }
        
        .empty-cart-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn-empty-cart {
            padding: 12px 30px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            transition: var(--transition);
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: var(--white);
            border: 2px solid var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
        }
        
        .btn-secondary {
            background-color: transparent;
            color: var(--secondary-color);
            border: 2px solid var(--secondary-color);
        }
        
        .btn-secondary:hover {
            background-color: var(--secondary-color);
            color: var(--white);
            transform: translateY(-3px);
        }
        
        /* Cart Container Styles */
        .cart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
            align-items: start;
        }
        
        @media (max-width: 992px) {
            .cart-container {
                grid-template-columns: 1fr;
            }
        }
        
        /* Cart Items */
        .cart-items {
            background-color: var(--white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            padding: 30px;
        }
        
        .cart-items-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--gray-light);
        }
        
        .cart-items-header h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .cart-items-header h3 span {
            color: var(--primary-color);
        }
        
        .clear-cart-btn {
            background-color: transparent;
            color: var(--gray);
            border: 1px solid var(--gray-light);
            padding: 8px 20px;
            border-radius: 20px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }
        
        .clear-cart-btn i {
            margin-right: 5px;
        }
        
        .clear-cart-btn:hover {
            color: var(--danger);
            border-color: var(--danger);
            background-color: rgba(231, 76, 60, 0.1);
        }
        
        /* Cart Item */
        .cart-item {
            display: grid;
            grid-template-columns: 100px 2fr 1fr 1fr 1fr;
            gap: 20px;
            padding: 20px 0;
            border-bottom: 1px solid var(--gray-light);
            align-items: center;
        }
        
        @media (max-width: 768px) {
            .cart-item {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 15px;
            }
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .cart-item-image {
            width: 100px;
            height: 100px;
            border-radius: var(--border-radius);
            overflow: hidden;
        }
        
        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .cart-item-info h4 {
            font-size: 16px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 5px;
        }
        
        .cart-item-info p {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 5px;
        }
        
        .cart-item-info .sku {
            font-size: 12px;
            color: var(--gray-dark);
        }
        
        .cart-item-price {
            font-size: 18px;
            font-weight: 600;
            color: var(--secondary-color);
        }
        
        .cart-item-quantity {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid var(--gray-light);
            border-radius: 20px;
            overflow: hidden;
        }
        
        .qty-btn {
            width: 35px;
            height: 35px;
            background-color: var(--gray-light);
            border: none;
            color: var(--secondary-color);
            font-size: 16px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .qty-btn:hover {
            background-color: var(--primary-color);
            color: var(--white);
        }
        
        .qty-input {
            width: 50px;
            height: 35px;
            border: none;
            text-align: center;
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            color: var(--secondary-color);
            background-color: var(--white);
        }
        
        .qty-input:focus {
            outline: none;
        }
        
        .cart-item-subtotal {
            font-size: 18px;
            font-weight: 700;
            color: var(--primary-color);
            text-align: right;
        }
        
        .cart-item-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        
        .item-action-btn {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            border: none;
            background-color: var(--gray-light);
            color: var(--secondary-color);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .item-action-btn:hover {
            transform: translateY(-3px);
        }
        
        .btn-wishlist:hover {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-remove:hover {
            background-color: #c0392b;
            color: white;
        }
        
        /* Cart Summary */
        .cart-summary {
            background-color: var(--white);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow);
            padding: 30px;
            position: sticky;
            top: 100px;
        }
        
        .cart-summary h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--gray-light);
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px dashed var(--gray-light);
        }
        
        .summary-row:last-child {
            border-bottom: none;
        }
        
        .summary-label {
            color: var(--gray);
        }
        
        .summary-value {
            font-weight: 500;
            color: var(--secondary-color);
        }
        
        .summary-total {
            font-size: 20px;
            font-weight: 700;
        }
        
        .summary-total .summary-value {
            color: var(--primary-color);
            font-size: 24px;
        }
        
        .coupon-form {
            margin: 25px 0;
        }
        
        .coupon-input {
            width: 100%;
            padding: 12px 20px;
            border: 1px solid var(--gray-light);
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .coupon-input:focus {
            outline: none;
            border-color: var(--primary-color);
        }
        
        .btn-apply-coupon {
            width: 100%;
            padding: 12px;
            background-color: var(--gray-light);
            color: var(--secondary-color);
            border: none;
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .btn-apply-coupon:hover {
            background-color: var(--gray);
            color: var(--white);
        }
        
        .checkout-btn {
            width: 100%;
            padding: 15px;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 20px;
        }
        
        .checkout-btn i {
            margin-right: 10px;
        }
        
        .checkout-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
        }
        
        .continue-shopping {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }
        
        .continue-shopping:hover {
            color: var(--primary-color);
        }
        
        .continue-shopping i {
            margin-right: 5px;
        }
        
        /* Cart Tips */
        .cart-tips {
            margin-top: 30px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: var(--border-radius);
            border-left: 4px solid var(--primary-color);
        }
        
        .cart-tips h4 {
            font-size: 16px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }
        
        .cart-tips ul {
            list-style: none;
            padding-left: 0;
        }
        
        .cart-tips li {
            font-size: 14px;
            color: var(--gray);
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
        }
        
        .cart-tips li i {
            color: var(--primary-color);
            margin-right: 10px;
            font-size: 12px;
            margin-top: 3px;
        }
        
        /* Recommended Products */
        .recommended-products {
            margin-top: 60px;
        }
        
        .recommended-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .recommended-header h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 28px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 10px;
        }
        
        .recommended-header p {
            color: var(--gray);
            font-size: 16px;
        }
        
        .recommended-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .recommended-item {
            background-color: var(--white);
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .recommended-item:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .recommended-image {
            height: 150px;
            overflow: hidden;
        }
        
        .recommended-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .recommended-item:hover .recommended-image img {
            transform: scale(1.1);
        }
        
        .recommended-info {
            padding: 15px;
        }
        
        .recommended-info h4 {
            font-size: 14px;
            font-weight: 600;
            color: var(--secondary-color);
            margin-bottom: 5px;
            line-height: 1.4;
        }
        
        .recommended-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .btn-add-recommended {
            width: 100%;
            padding: 8px;
            background-color: var(--secondary-color);
            color: var(--white);
            border: none;
            border-radius: var(--border-radius);
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }
        
        .btn-add-recommended:hover {
            background-color: var(--primary-color);
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <div class="logo">
                    <a href="index.php">
                        <div class="logo-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="logo-text">
                            <h1>FashionStore</h1>
                            <p>Premium Fashion Shop</p>
                        </div>
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="search-container">
                    <form action="produk.php" method="GET" class="search-form">
                        <input type="text" name="cari" placeholder="Cari produk fashion..." class="search-input">
                        <button type="submit" class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Header Actions -->
                <div class="header-actions">
                    <a href="keranjang.php" class="cart-icon">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count"><?php echo count($_SESSION['keranjang']); ?></span>
                        <span class="cart-text">Keranjang</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>
                <li class="nav-dropdown">
                    <a href="produk.php"><i class="fas fa-store"></i> Belanja <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-menu">
                        <a href="produk.php?kategori=sepatu"><i class="fas fa-shoe-prints"></i> Sepatu</a>
                        <a href="produk.php?kategori=baju"><i class="fas fa-tshirt"></i> Baju & Atasan</a>
                        <a href="produk.php?kategori=celana"><i class="fas fa-user"></i> Celana</a>
                        <a href="produk.php?kategori=sendal"><i class="fas fa-socks"></i> Sendal & Sandal</a>
                        <a href="produk.php?kategori=topi"><i class="fas fa-hat-cowboy"></i> Topi & Aksesoris</a>
                        <a href="produk.php?kategori=hoodie"><i class="fas fa-hoodie"></i> Hoodie & Sweater</a>
                        <a href="produk.php?kategori=jaket"><i class="fas fa-vest"></i> Jaket & Outerwear</a>
                    </div>
                </li>
                <li><a href="produk.php?new=1"><i class="fas fa-fire"></i> New Arrivals</a></li>
                <li><a href="produk.php?sale=1"><i class="fas fa-tag"></i> Sale <span class="sale-badge">50% OFF</span></a></li>
                <li><a href="keranjang.php" class="active"><i class="fas fa-shopping-cart"></i> Keranjang</a></li>
            </ul>
        </div>
    </nav>

    <!-- Cart Page Content -->
    <section class="cart-page">
        <div class="container">
            <!-- Breadcrumb -->
            <div class="cart-breadcrumb">
                <a href="index.php"><i class="fas fa-home"></i> Beranda</a>
                <i class="fas fa-chevron-right"></i>
                <span class="active">Keranjang Belanja</span>
            </div>
            
            <!-- Cart Header -->
            <div class="cart-header">
                <h1>Keranjang Belanja</h1>
                <p>Kelola produk yang ingin Anda beli</p>
            </div>
            
            <?php if (count($_SESSION['keranjang']) == 0): ?>
            <!-- Empty Cart -->
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h2>Keranjang Belanja Kosong</h2>
                <p>Anda belum menambahkan produk ke keranjang belanja. Mulai jelajahi koleksi fashion kami!</p>
                <div class="empty-cart-actions">
                    <a href="produk.php" class="btn-empty-cart btn-primary">
                        <i class="fas fa-shopping-bag"></i> Mulai Belanja
                    </a>
                    <a href="produk.php?kategori=sepatu" class="btn-empty-cart btn-secondary">
                        <i class="fas fa-shoe-prints"></i> Lihat Sepatu
                    </a>
                    <a href="produk.php?kategori=baju" class="btn-empty-cart btn-secondary">
                        <i class="fas fa-tshirt"></i> Lihat Baju
                    </a>
                </div>
            </div>
            
            <!-- Recommended Products -->
            <div class="recommended-products">
                <div class="recommended-header">
                    <h3>Produk Rekomendasi untuk Anda</h3>
                    <p>Produk terpopuler yang mungkin Anda suka</p>
                </div>
                <div class="recommended-grid">
                    <?php
                    $recommended_products = [
                        ['id' => 1, 'nama' => 'Sepatu Sneakers Premium', 'harga' => 382500, 'gambar' => 'sepatu1.jpg'],
                        ['id' => 2, 'nama' => 'Kemeja Casual Pria', 'harga' => 225000, 'gambar' => 'baju1.jpg'],
                        ['id' => 3, 'nama' => 'Celana Jeans Slim Fit', 'harga' => 350000, 'gambar' => 'celana1.jpg'],
                        ['id' => 4, 'nama' => 'Hoodie Oversize Streetwear', 'harga' => 240000, 'gambar' => 'hoodie1.jpg'],
                    ];
                    
                    foreach ($recommended_products as $product):
                    ?>
                    <div class="recommended-item">
                        <div class="recommended-image">
                            <img src="assets/images/produk/<?php echo $product['gambar']; ?>" alt="<?php echo $product['nama']; ?>">
                        </div>
                        <div class="recommended-info">
                            <h4><?php echo $product['nama']; ?></h4>
                            <div class="recommended-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                            <form action="tambah_keranjang.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="nama" value="<?php echo $product['nama']; ?>">
                                <input type="hidden" name="harga" value="<?php echo $product['harga']; ?>">
                                <input type="hidden" name="gambar" value="<?php echo $product['gambar']; ?>">
                                <button type="submit" class="btn-add-recommended">
                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php else: ?>
            <!-- Cart with Items -->
            <div class="cart-container">
                <!-- Cart Items -->
                <div class="cart-items">
                    <div class="cart-items-header">
                        <h3>Produk di Keranjang <span>(<?php echo $total_items; ?> item)</span></h3>
                        <button class="clear-cart-btn" onclick="if(confirm('Yakin ingin mengosongkan keranjang?')) window.location.href='keranjang.php?clear_cart=1';">
                            <i class="fas fa-trash-alt"></i> Kosongkan Keranjang
                        </button>
                    </div>
                    
                    <div class="cart-items-list">
                        <?php foreach ($_SESSION['keranjang'] as $key => $item): 
                            $subtotal = $item['harga'] * $item['jumlah'];
                        ?>
                        <div class="cart-item">
                            <div class="cart-item-image">
                                <img src="assets/images/produk/<?php echo $item['gambar']; ?>" alt="<?php echo $item['nama']; ?>">
                            </div>
                            
                            <div class="cart-item-info">
                                <h4><?php echo $item['nama']; ?></h4>
                                <p>Kategori: <?php echo ucfirst($item['kategori'] ?? 'Fashion'); ?></p>
                                <p class="sku">SKU: PROD<?php echo str_pad($item['id'], 3, '0', STR_PAD_LEFT); ?></p>
                            </div>
                            
                            <div class="cart-item-price">
                                Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?>
                            </div>
                            
                            <div class="cart-item-quantity">
                                <form action="tambah_keranjang.php" method="POST" class="quantity-form">
                                    <div class="quantity-control">
                                        <button type="submit" name="action" value="decrease" class="qty-btn">-</button>
                                        <input type="text" name="qty" value="<?php echo $item['jumlah']; ?>" class="qty-input" readonly>
                                        <button type="submit" name="action" value="increase" class="qty-btn">+</button>
                                    </div>
                                    <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                    <input type="hidden" name="nama" value="<?php echo $item['nama']; ?>">
                                    <input type="hidden" name="harga" value="<?php echo $item['harga']; ?>">
                                    <input type="hidden" name="gambar" value="<?php echo $item['gambar']; ?>">
                                </form>
                            </div>
                            
                            <div class="cart-item-subtotal">
                                Rp <?php echo number_format($subtotal, 0, ',', '.'); ?>
                            </div>
                            
                            <div class="cart-item-actions">
                                <button class="item-action-btn btn-wishlist" title="Tambahkan ke Wishlist">
                                    <i class="far fa-heart"></i>
                                </button>
                                <a href="hapus_item.php?key=<?php echo $key; ?>" class="item-action-btn btn-remove" title="Hapus dari Keranjang" onclick="return confirm('Hapus produk ini dari keranjang?')">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>Ringkasan Belanja</h3>
                    
                    <div class="summary-row">
                        <span class="summary-label">Subtotal (<?php echo $total_items; ?> item)</span>
                        <span class="summary-value">Rp <?php echo number_format($total_harga, 0, ',', '.'); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span class="summary-label">Biaya Pengiriman</span>
                        <span class="summary-value">Rp <?php echo number_format($ongkir, 0, ',', '.'); ?></span>
                    </div>
                    
                    <?php if ($total_harga > 500000): ?>
                    <div class="summary-row">
                        <span class="summary-label">Diskon Ongkir</span>
                        <span class="summary-value" style="color: var(--success);">-Rp 25.000</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="coupon-form">
                        <input type="text" class="coupon-input" placeholder="Masukkan kode kupon">
                        <button type="button" class="btn-apply-coupon">Terapkan Kupon</button>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span class="summary-label">Total Pembayaran</span>
                        <span class="summary-value">Rp <?php echo number_format($total_bayar, 0, ',', '.'); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="checkout-btn">
                        <i class="fas fa-credit-card"></i> Lanjut ke Pembayaran
                    </a>
                    
                    <a href="produk.php" class="continue-shopping">
                        <i class="fas fa-arrow-left"></i> Lanjutkan Belanja
                    </a>
                    
                    <div class="cart-tips">
                        <h4><i class="fas fa-lightbulb"></i> Tips Belanja</h4>
                        <ul>
                            <li><i class="fas fa-check"></i> Gratis ongkir untuk belanja di atas Rp 500.000</li>
                            <li><i class="fas fa-check"></i> Pesanan diproses dalam 1-2 hari kerja</li>
                            <li><i class="fas fa-check"></i> Garansi 30 hari untuk semua produk</li>
                            <li><i class="fas fa-check"></i> Pengembalian gratis dalam 7 hari</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Recommended Products -->
            <div class="recommended-products">
                <div class="recommended-header">
                    <h3>Tambahkan Produk Ini</h3>
                    <p>Lengkapi belanjaan Anda dengan produk berikut</p>
                </div>
                <div class="recommended-grid">
                    <?php
                    $related_products = [
                        ['id' => 8, 'nama' => 'Sendal Jepit Pantai', 'harga' => 80000, 'gambar' => 'sendal2.jpg'],
                        ['id' => 9, 'nama' => 'Topi Baseball Fashion', 'harga' => 108000, 'gambar' => 'topi1.jpg'],
                        ['id' => 10, 'nama' => 'Topi Bucket Streetwear', 'harga' => 127500, 'gambar' => 'topi2.jpg'],
                        ['id' => 13, 'nama' => 'Jaket Bomber Pria', 'harga' => 550000, 'gambar' => 'jaket1.jpg'],
                    ];
                    
                    foreach ($related_products as $product):
                    ?>
                    <div class="recommended-item">
                        <div class="recommended-image">
                            <img src="assets/images/produk/<?php echo $product['gambar']; ?>" alt="<?php echo $product['nama']; ?>">
                        </div>
                        <div class="recommended-info">
                            <h4><?php echo $product['nama']; ?></h4>
                            <div class="recommended-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></div>
                            <form action="tambah_keranjang.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="nama" value="<?php echo $product['nama']; ?>">
                                <input type="hidden" name="harga" value="<?php echo $product['harga']; ?>">
                                <input type="hidden" name="gambar" value="<?php echo $product['gambar']; ?>">
                                <button type="submit" class="btn-add-recommended">
                                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-top">
                <div class="footer-logo">
                    <a href="index.php">
                        <div class="logo-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <div class="logo-text">
                            <h2>DistrictFour</h2>
                            <p>Premium Fashion Shop</p>
                        </div>
                    </a>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                
                <div class="footer-links">
                    <h3>Belanja</h3>
                    <ul>
                        <li><a href="produk.php?kategori=sepatu">Sepatu Pria</a></li>
                        <li><a href="produk.php?kategori=baju">Baju Wanita</a></li>
                        <li><a href="produk.php?kategori=celana">Celana</a></li>
                        <li><a href="produk.php?kategori=jaket">Jaket & Hoodie</a></li>
                        <li><a href="produk.php?kategori=sendal">Sendal</a></li>
                        <li><a href="produk.php?kategori=topi">Aksesoris</a></li>
                    </ul>
                </div>
                
                <div class="footer-links">
                    <h3>Informasi</h3>
                    <ul>
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Syarat & Ketentuan</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Cara Belanja</a></li>
                        <li><a href="#">Panduan Ukuran</a></li>
                    </ul>
                </div>
                
                <div class="footer-contact">
                    <h3>Kontak Kami</h3>
                    <div class="contact-info">
                        <p><i class="fab fa-instagram"></i></i> falldbarn</p>
                        <p><i class="fab fa-instagram"></i></i> aldhnx_</p>
                        <p><i class="fab fa-instagram"></i></i> l4nnwastaken</p>
                        <p><i class="fab fa-instagram"></i></i> jostarsky_</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="payment-methods">
                    <span>Metode Pembayaran:</span>
                    <i class="fab fa-cc-visa"></i>
                    <i class="fab fa-cc-mastercard"></i>
                    <i class="fab fa-cc-paypal"></i>
                    <i class="fas fa-university"></i>
                    <i class="fab fa-cc-amazon-pay"></i>
                </div>
                <div class="copyright">
                    <p>&copy; 2024 FashionStore. All rights reserved. | Developed with <i class="fas fa-heart"></i> in Indonesia</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    // Back to Top Button
    const backToTopBtn = document.getElementById('backToTop');
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'block';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });

    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // Quantity Controls
    document.querySelectorAll('.qty-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('.quantity-form');
            const qtyInput = form.querySelector('.qty-input');
            let currentQty = parseInt(qtyInput.value);
            
            if (this.textContent === '+') {
                qtyInput.value = currentQty + 1;
            } else if (this.textContent === '-' && currentQty > 1) {
                qtyInput.value = currentQty - 1;
            }
            
            // Submit form
            form.submit();
        });
    });
    
    // Add to cart animation for recommended products
    document.querySelectorAll('.btn-add-recommended').forEach(button => {
        button.addEventListener('click', function(e) {
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-check"></i> Ditambahkan';
            this.style.backgroundColor = '#27ae60';
            
            setTimeout(() => {
                this.innerHTML = originalText;
                this.style.backgroundColor = '';
            }, 1500);
        });
    });
    
    // Coupon code validation
    document.querySelector('.btn-apply-coupon').addEventListener('click', function() {
        const couponInput = document.querySelector('.coupon-input');
        const couponCode = couponInput.value.trim().toUpperCase();
        
        const validCoupons = ['DiskonAnakSoleh', 'SubscribeMimin', 'PeduliSesama'];
        
        if (couponCode === '') {
            alert('Masukkan kode kupon!');
            return;
        }
        
        if (validCoupons.includes(couponCode)) {
            alert('Kupon berhasil diterapkan! Anda mendapatkan diskon 10%');
            couponInput.value = '';
            couponInput.style.borderColor = '#27ae60';
            
            // In a real app, you would calculate discount here
        } else {
            alert('Kode kupon tidak valid atau sudah kadaluarsa');
            couponInput.style.borderColor = '#e74c3c';
        }
    });
    
    // Cart item animations
    document.querySelectorAll('.item-action-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.classList.contains('btn-wishlist')) {
                e.preventDefault();
                const icon = this.querySelector('i');
                
                if (icon.classList.contains('far')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.style.backgroundColor = '#e74c3c';
                    this.style.color = 'white';
                    
                    // Show notification
                    showNotification('Produk ditambahkan ke wishlist!');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    this.style.backgroundColor = '';
                    this.style.color = '';
                    
                    // Show notification
                    showNotification('Produk dihapus dari wishlist!');
                }
            }
        });
    });
    
    // Notification function
    function showNotification(message) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'notification';
        notification.innerHTML = `
            <span>${message}</span>
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        `;
        
        // Style notification
        notification.style.position = 'fixed';
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.backgroundColor = '#27ae60';
        notification.style.color = 'white';
        notification.style.padding = '15px 20px';
        notification.style.borderRadius = '5px';
        notification.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
        notification.style.zIndex = '9999';
        notification.style.display = 'flex';
        notification.style.alignItems = 'center';
        notification.style.gap = '15px';
        notification.style.animation = 'slideIn 0.3s ease';
        
        // Add to document
        document.body.appendChild(notification);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => {
                    if (notification.parentElement) {
                        notification.remove();
                    }
                }, 300);
            }
        }, 3000);
    }
    
    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOut {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        .notification button {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }
    `;
    document.head.appendChild(style);
    </script>
</body>
</html>