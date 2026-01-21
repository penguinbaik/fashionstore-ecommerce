<?php
// Cek session status sebelum memulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

// Cek status login
$is_logged_in = isset($_SESSION['user_id']);
$is_seller = isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'seller';

// Data produk untuk halaman beranda
$featured_products = [
    ['id' => 1, 'nama' => 'Sepatu Sneakers Premium', 'harga' => 450000, 'kategori' => 'sepatu', 'gambar' => 'sepatu1.jpg', 'deskripsi' => 'Sepatu sneakers dengan bahan premium', 'diskon' => 15],
    ['id' => 2, 'nama' => 'Kemeja Casual Pria', 'harga' => 250000, 'kategori' => 'baju', 'gambar' => 'baju1.jpg', 'deskripsi' => 'Kemeja casual untuk pria', 'diskon' => 10],
    ['id' => 3, 'nama' => 'Celana Jeans Slim Fit', 'harga' => 350000, 'kategori' => 'celana', 'gambar' => 'celana1.jpg', 'deskripsi' => 'Celana jeans dengan potongan slim fit', 'diskon' => 0],
    ['id' => 4, 'nama' => 'Sendal Gunung Outdoor', 'harga' => 150000, 'kategori' => 'sendal', 'gambar' => 'sendal1.jpg', 'deskripsi' => 'Sendal outdoor untuk kegiatan alam', 'diskon' => 20],
    ['id' => 5, 'nama' => 'Hoodie Oversize Streetwear', 'harga' => 320000, 'kategori' => 'hoodie', 'gambar' => 'hoodie1.jpg', 'deskripsi' => 'Hoodie oversize dengan gaya streetwear', 'diskon' => 25],
    ['id' => 6, 'nama' => 'Jaket Bomber Pria', 'harga' => 550000, 'kategori' => 'jaket', 'gambar' => 'jaket1.jpg', 'deskripsi' => 'Jaket bomber dengan bahan berkualitas', 'diskon' => 0],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FashionStore - Toko Fashion Online Terlengkap</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
    <style>
        /* Login Modal Styles */
        .login-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.7);
            z-index: 2000;
            justify-content: center;
            align-items: center;
        }
        
        .login-modal.active {
            display: flex;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            width: 90%;
            max-width: 900px;
            max-height: 90vh;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2);
            animation: slideUp 0.5s ease;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            min-height: 500px;
        }
        
        .login-option {
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-user {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .login-seller {
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
        }
        
        .login-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .login-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-align: center;
        }
        
        .login-description {
            text-align: center;
            margin-bottom: 30px;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .login-features {
            list-style: none;
            margin-bottom: 30px;
        }
        
        .login-features li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .login-features i {
            margin-right: 10px;
            font-size: 0.9rem;
        }
        
        .btn-login-option {
            background: white;
            color: #333;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            display: block;
        }
        
        .btn-login-option:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .login-user .btn-login-option {
            background: white;
            color: #667eea;
        }
        
        .login-seller .btn-login-option {
            background: white;
            color: #11998e;
        }
        
        .close-login {
            position: absolute;
            top: 20px;
            right: 20px;
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-size: 1.2rem;
            cursor: pointer;
            z-index: 10;
        }
        
        @media (max-width: 768px) {
            .login-grid {
                grid-template-columns: 1fr;
            }
            
            .login-container {
                width: 95%;
            }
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
                            <h1> DistrictFour</h1>
                            <p>Find. Buy. Love.</p>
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
                    <?php if ($is_logged_in): ?>
                        <?php if ($is_seller): ?>
                            <a href="seller_dashboard.php" class="user-icon">
                                <i class="fas fa-store"></i>
                                <span class="user-text">Dashboard</span>
                            </a>
                        <?php else: ?>
                            <a href="profile.php" class="user-icon">
                                <i class="fas fa-user"></i>
                                <span class="user-text">Profil</span>
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="#" class="user-icon" onclick="showLoginModal(event)">
                            <i class="fas fa-user"></i>
                            <span class="user-text">Akun</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Login Modal -->
    <div class="login-modal" id="loginModal">
        <div class="login-container">
            <button class="close-login" onclick="closeLoginModal()">
                <i class="fas fa-times"></i>
            </button>
            <div class="login-grid">
                <!-- User Login -->
                <div class="login-option login-user">
                    <div class="login-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h2 class="login-title">Login sebagai Pembeli</h2>
                    <p class="login-description">Belanja produk fashion terbaru dengan harga terbaik</p>
                    
                    <ul class="login-features">
                        <li><i class="fas fa-check-circle"></i> Belanja ribuan produk fashion</li>
                        <li><i class="fas fa-check-circle"></i> Lacak pesanan dengan mudah</li>
                        <li><i class="fas fa-check-circle"></i> Dapatkan promo eksklusif</li>
                        <li><i class="fas fa-check-circle"></i> Wishlist produk favorit</li>
                        <li><i class="fas fa-check-circle"></i> Customer support 24/7</li>
                    </ul>
                    
                    <a href="login_user.php" class="btn-login-option">
                        Login sebagai Pembeli
                    </a>
                    <p style="text-align: center; margin-top: 15px; font-size: 0.9rem;">
                        Belum punya akun? <a href="register_user.php" style="color: white; text-decoration: underline;">Daftar disini</a>
                    </p>
                </div>
                
                <!-- Seller Login -->
                <div class="login-option login-seller">
                    <div class="login-icon">
                        <i class="fas fa-store"></i>
                    </div>
                    <h2 class="login-title">Login sebagai Penjual</h2>
                    <p class="login-description">Kelola toko dan jual produk fashion Anda dengan mudah</p>
                    
                    <ul class="login-features">
                        <li><i class="fas fa-check-circle"></i> Tambah dan kelola produk</li>
                        <li><i class="fas fa-check-circle"></i> Dashboard penjualan lengkap</li>
                        <li><i class="fas fa-check-circle"></i> Analisis penjualan real-time</li>
                        <li><i class="fas fa-check-circle"></i> Kelola pesanan pelanggan</li>
                        <li><i class="fas fa-check-circle"></i> Fitur upload gambar produk</li>
                    </ul>
                    
                    <a href="login_seller.php" class="btn-login-option">
                        Login sebagai Penjual
                    </a>
                    <p style="text-align: center; margin-top: 15px; font-size: 0.9rem;">
                        Ingin jadi penjual? <a href="register_seller.php" style="color: white; text-decoration: underline;">Daftar disini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Beranda</a></li>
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
                <li><a href="#brands"><i class="fas fa-crown"></i> Brands</a></li>
                <li><a href="#about"><i class="fas fa-info-circle"></i> Tentang Kami</a></li>
            </ul>
        </div>
    </nav>

    <!-- Hero Carousel -->
    <section class="hero-carousel">
        <div class="owl-carousel owl-theme" id="heroCarousel">
            <div class="hero-slide slide-1">
                <div class="container">
                    <div class="hero-content">
                        <span class="hero-badge">New Collection 2024</span>
                        <h2 class="hero-title">Streetwear Fashion</h2>
                        <p class="hero-subtitle">Koleksi terbaru dengan desain urban yang trendi</p>
                        <p class="hero-price">Mulai dari <span class="price-highlight">Rp 199.000</span></p>
                        <a href="produk.php?kategori=hoodie" class="btn-hero">Belanja Sekarang</a>
                    </div>
                </div>
            </div>
            <div class="hero-slide slide-2">
                <div class="container">
                    <div class="hero-content">
                        <span class="hero-badge">Summer Sale</span>
                        <h2 class="hero-title">Diskon Hingga 50%</h2>
                        <p class="hero-subtitle">Ratusan produk fashion dengan harga spesial</p>
                        <p class="hero-price">Berlaku sampai <span class="date-highlight">31 Desember 2024</span></p>
                        <a href="#sale" class="btn-hero btn-hero-secondary">Lihat Promo</a>
                    </div>
                </div>
            </div>
            <div class="hero-slide slide-3">
                <div class="container">
                    <div class="hero-content">
                        <span class="hero-badge">Premium Quality</span>
                        <h2 class="hero-title">Sepatu Premium</h2>
                        <p class="hero-subtitle">Kualitas terbaik untuk kenyamanan maksimal</p>
                        <p class="hero-price">Garansi <span class="warranty-highlight">1 Tahun</span></p>
                        <a href="produk.php?kategori=sepatu" class="btn-hero">Koleksi Sepatu</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Hero Stats -->
        <div class="hero-stats">
            <div class="container">
                <div class="stats-grid">
                    <div class="stat-item">
                        <i class="fas fa-shipping-fast"></i>
                        <div>
                            <h3>Gratis Ongkir</h3>
                            <p>Min. belanja Rp 500.000</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h3>Garansi 100%</h3>
                            <p>Uang kembali jika tidak puas</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-headset"></i>
                        <div>
                            <h3>Support 24/7</h3>
                            <p>Customer service siap membantu</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <i class="fas fa-credit-card"></i>
                        <div>
                            <h3>Pembayaran Aman</h3>
                            <p>Berbagai metode pembayaran</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section" id="categories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Kategori Populer</h2>
                <p class="section-subtitle">Temukan produk fashion favoritmu</p>
                <a href="produk.php" class="view-all">Lihat Semua <i class="fas fa-arrow-right"></i></a>
            </div>
            
            <div class="categories-grid">
                <a href="produk.php?kategori=sepatu" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-shoe-prints"></i>
                    </div>
                    <div class="category-info">
                        <h3>Sepatu</h3>
                        <p>2 Produk</p>
                    </div>
                    <div class="category-image">
                        <img src="assets/images/produk/sepatu1.jpg" alt="Sepatu">
                    </div>
                </a>
                
                <a href="produk.php?kategori=baju" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="category-info">
                        <h3>Baju & Atasan</h3>
                        <p>2 Produk</p>
                    </div>
                    <div class="category-image">
                        <img src="assets/images/produk/baju1.jpg" alt="Baju">
                    </div>
                </a>
                
                <a href="produk.php?kategori=celana" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="category-info">
                        <h3>Celana</h3>
                        <p>2 Produk</p>
                    </div>
                    <div class="category-image">
                        <img src="assets/images/produk/celana1.jpg" alt="Celana">
                    </div>
                </a>
                
                <a href="produk.php?kategori=jaket" class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-vest"></i>
                    </div>
                    <div class="category-info">
                        <h3>Jaket</h3>
                        <p>2 Produk</p>
                    </div>
                    <div class="category-image">
                        <img src="assets/images/produk/jaket1.jpg" alt="Jaket">
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products" id="new-arrivals">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-subtitle">Koleksi terbaru dari FashionStore</p>
                <div class="section-tabs">
                    <button class="tab-btn active" data-filter="all">Semua</button>
                    <button class="tab-btn" data-filter="sepatu">Sepatu</button>
                    <button class="tab-btn" data-filter="baju">Baju</button>
                    <button class="tab-btn" data-filter="jaket">Jaket</button>
                </div>
            </div>
            
            <div class="products-grid">
                <?php foreach ($featured_products as $product): ?>
                <div class="product-card" data-category="<?php echo $product['kategori']; ?>">
                    
                    <div class="product-image">
                        <img src="assets/images/produk/<?php echo $product['gambar']; ?>" alt="<?php echo $product['nama']; ?>">
                        <div class="product-overlay">
                            <button class="quick-view" data-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-eye"></i> Quick View
                            </button>
                            <button class="add-wishlist" data-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="product-info">
                        <span class="product-category"><?php echo ucfirst($product['kategori']); ?></span>
                        <h3 class="product-name"><?php echo $product['nama']; ?></h3>
                        
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-count">(4.5)</span>
                        </div>
                        
                        <div class="product-price">
                            <?php 
                            $harga_diskon = $product['diskon'] > 0 ? 
                                $product['harga'] - ($product['harga'] * $product['diskon'] / 100) : 
                                $product['harga'];
                            ?>
                            <span class="current-price">Rp <?php echo number_format($harga_diskon, 0, ',', '.'); ?></span>
                            <?php if ($product['diskon'] > 0): ?>
                            <span class="old-price">Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <form action="tambah_keranjang.php" method="POST" class="add-to-cart-form">
                            <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="nama" value="<?php echo $product['nama']; ?>">
                            <input type="hidden" name="harga" value="<?php echo $harga_diskon; ?>">
                            <input type="hidden" name="gambar" value="<?php echo $product['gambar']; ?>">
                            <button type="submit" class="add-to-cart-btn">
                                <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="text-center">
                <a href="produk.php" class="btn-load-more">
                    <span>Lihat Semua Produk</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Sale Banner -->
    <section class="sale-banner" id="sale">
        <div class="container">
            <div class="banner-content">
                <div class="banner-text">
                    <span class="banner-subtitle">Flash Sale</span>
                    <h2 class="banner-title">Big Sale 50% OFF</h2>
                    <p class="banner-desc">Hanya untuk hari ini! Jangan lewatkan kesempatan ini</p>
                    <div class="countdown-timer">
                        <div class="timer-item">
                            <span id="days">00</span>
                            <small>Hari</small>
                        </div>
                        <div class="timer-item">
                            <span id="hours">00</span>
                            <small>Jam</small>
                        </div>
                        <div class="timer-item">
                            <span id="minutes">00</span>
                            <small>Menit</small>
                        </div>
                        <div class="timer-item">
                            <span id="seconds">00</span>
                            <small>Detik</small>
                        </div>
                    </div>
                    <a href="produk.php?kategori=sale" class="btn-banner">Belanja Sekarang</a>
                </div>
                <div class="banner-image">
                    <img src="https://images.unsplash.com/photo-1595341888016-a392ef81b7de?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Sale Banner">
                </div>
            </div>
        </div>
    </section>

    <!-- Brands Section -->
    <section class="brands-section" id="brands">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Brands Terkenal</h2>
                <p class="section-subtitle">Kami bekerja dengan brand fashion terbaik</p>
            </div>
            
            <div class="brands-carousel owl-carousel owl-theme">
                <div class="brand-item">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/2/20/Adidas_Logo.svg" alt="Adidas">
                </div>
                <div class="brand-item">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/a/a6/Logo_NIKE.svg" alt="Nike">
                </div>
                <div class="brand-item">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/H%26M-Logo.svg" alt="H&M">
                </div>
                <div class="brand-item">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/f/fd/Zara_Logo.svg" alt="Zara">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Apa Kata Pelanggan Kami</h2>
                <p class="section-subtitle">Testimoni dari pelanggan setia FashionStore</p>
            </div>
            
            <div class="testimonials-carousel owl-carousel owl-theme">
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <i class="fas fa-quote-left"></i>
                        <p>"Produk berkualitas dengan harga terjangkau. Pengiriman cepat dan packing rapi. Sangat recommended!"</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Customer">
                        <div>
                            <h4>Budi Santoso</h4>
                            <span>Jakarta</span>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <i class="fas fa-quote-left"></i>
                        <p>"Sepatu yang saya beli sangat nyaman dan awet. Customer service sangat membantu. Pasti akan belanja lagi!"</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Customer">
                        <div>
                            <h4>Sari Dewi</h4>
                            <span>Bandung</span>
                        </div>
                    </div>
                </div>
                
                <div class="testimonial-item">
                    <div class="testimonial-content">
                        <i class="fas fa-quote-left"></i>
                        <p>"Jaket yang saya pesan sesuai dengan gambar dan deskripsi. Bahan premium dan harga worth it!"</p>
                    </div>
                    <div class="testimonial-author">
                        <img src="https://randomuser.me/api/portraits/men/67.jpg" alt="Customer">
                        <div>
                            <h4>Rizky Pratama</h4>
                            <span>Surabaya</span>
                        </div>
                    </div>
                </div>
            </div>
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
                            <p>Find, Buy, Love.</p>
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
                
                <div class="footer-links">
                    <h3>Layanan Pelanggan</h3>
                    <ul>
                        <li><a href="#">Hubungi Kami</a></li>
                        <li><a href="#">Status Pesanan</a></li>
                        <li><a href="#">Pengembalian</a></li>
                        <li><a href="#">Garansi Produk</a></li>
                        <li><a href="#">Pusat Bantuan</a></li>
                    </ul>
                </div>
                
                <div class="footer-contact">
                    <h3>Kontak Kami</h3>
                    <div class="contact-info">
                        <p><i class="fab fa-instagram"></i> falldbarn</p>
                        <p><i class="fab fa-instagram"></i> aldhnx_</p>
                        <p><i class="fab fa-instagram"></i> l4nnwastaken</p>
                        <p><i class="fab fa-instagram"></i> jostarsky_</p>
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

    <!-- Quick View Modal -->
    <div class="modal" id="quickViewModal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="modal-body" id="modalBody">
                <!-- Content will be loaded by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Back to Top Button -->
    <button class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </button>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script>
    // Initialize Carousels
    $(document).ready(function(){
        // Hero Carousel
        $("#heroCarousel").owlCarousel({
            items: 1,
            loop: true,
            nav: true,
            dots: true,
            autoplay: true,
            autoplayTimeout: 5000,
            smartSpeed: 1000,
            navText: ['<i class="fas fa-chevron-left"></i>', '<i class="fas fa-chevron-right"></i>']
        });
        
        // Brands Carousel
        $(".brands-carousel").owlCarousel({
            loop: true,
            margin: 30,
            nav: false,
            dots: false,
            autoplay: true,
            responsive: {
                0: { items: 2 },
                600: { items: 3 },
                1000: { items: 6 }
            }
        });
        
        // Testimonials Carousel
        $(".testimonials-carousel").owlCarousel({
            loop: true,
            margin: 30,
            nav: true,
            dots: false,
            autoplay: true,
            responsive: {
                0: { items: 1 },
                768: { items: 2 },
                1200: { items: 3 }
            }
        });
    });
    
    // Countdown Timer
    function updateCountdown() {
        const targetDate = new Date('December 31, 2024 23:59:59').getTime();
        const now = new Date().getTime();
        const distance = targetDate - now;
        
        if (distance < 0) {
            clearInterval(countdownInterval);
            return;
        }
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        document.getElementById('days').innerText = days.toString().padStart(2, '0');
        document.getElementById('hours').innerText = hours.toString().padStart(2, '0');
        document.getElementById('minutes').innerText = minutes.toString().padStart(2, '0');
        document.getElementById('seconds').innerText = seconds.toString().padStart(2, '0');
    }
    
    const countdownInterval = setInterval(updateCountdown, 1000);
    updateCountdown();
    
    // Product Filter Tabs
    document.querySelectorAll('.tab-btn').forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            const filter = this.getAttribute('data-filter');
            const products = document.querySelectorAll('.product-card');
            
            products.forEach(product => {
                if (filter === 'all' || product.getAttribute('data-category') === filter) {
                    product.style.display = 'block';
                } else {
                    product.style.display = 'none';
                }
            });
        });
    });
    
    // Quick View Modal
    document.querySelectorAll('.quick-view').forEach(button => {
        button.addEventListener('click', function() {
            const productId = this.getAttribute('data-id');
            // In a real application, you would fetch product details via AJAX
            // For now, we'll show a placeholder
            document.getElementById('modalBody').innerHTML = `
                <div class="quick-view-content">
                    <div class="quick-view-image">
                        <img src="assets/images/produk/sepatu1.jpg" alt="Product">
                    </div>
                    <div class="quick-view-details">
                        <h2>Sepatu Sneakers Premium</h2>
                        <div class="product-rating">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span class="rating-count">(4.5) 128 reviews</span>
                        </div>
                        <div class="product-price">
                            <span class="current-price">Rp 382.500</span>
                            <span class="old-price">Rp 450.000</span>
                            <span class="discount">-15%</span>
                        </div>
                        <p class="product-description">
                            Sepatu sneakers dengan bahan premium, nyaman digunakan seharian. 
                            Sol karet yang tahan lama dan desain yang stylish.
                        </p>
                        <div class="product-options">
                            <div class="option-group">
                                <label>Ukuran:</label>
                                <div class="size-options">
                                    <button class="size-option">38</button>
                                    <button class="size-option active">39</button>
                                    <button class="size-option">40</button>
                                    <button class="size-option">41</button>
                                    <button class="size-option">42</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('quickViewModal').style.display = 'block';
        });
    });
    
    // Close Modal
    document.querySelector('.close-modal').addEventListener('click', function() {
        document.getElementById('quickViewModal').style.display = 'none';
    });
    
    // Login Modal Functions
    function showLoginModal(event) {
        event.preventDefault();
        document.getElementById('loginModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    function closeLoginModal() {
        document.getElementById('loginModal').classList.remove('active');
        document.body.style.overflow = 'auto';
    }
    
    // Close modal when clicking outside
    document.getElementById('loginModal').addEventListener('click', function(event) {
        if (event.target === this) {
            closeLoginModal();
        }
    });
    
    // Close modal with ESC key
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeLoginModal();
        }
    });
    </script>
</body>
</html>