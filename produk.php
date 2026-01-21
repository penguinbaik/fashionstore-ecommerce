<?php
// produk.php
// Halaman produk FashionStore - Menampilkan produk fashion dari database

session_start();

// Koneksi database
require_once 'config/database.php'; // File konfigurasi database

// Inisialisasi variabel
$products = [];
$categories = [];

try {
    // Ambil semua kategori untuk filter
    $category_query = "SELECT id, name FROM categories WHERE status = 'active' ORDER BY name";
    $category_stmt = $pdo->query($category_query);
    $categories = $category_stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get filter parameters
    $selected_category = isset($_GET['category']) ? intval($_GET['category']) : 'all';
    $min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
    $max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 2000000;
    
    // Query produk dengan filter
    $query = "SELECT 
                p.*, 
                c.name as category_name,
                s.name as seller_name
              FROM products p
              JOIN categories c ON p.category_id = c.id
              JOIN sellers s ON p.seller_id = s.id
              WHERE p.status = 'active' 
                AND s.status = 'active'";
    
    $params = [];
    
    // Filter by category
    if ($selected_category !== 'all' && is_numeric($selected_category)) {
        $query .= " AND p.category_id = :category_id";
        $params[':category_id'] = $selected_category;
    }
    
    // Filter by price range
    $query .= " AND p.price >= :min_price AND p.price <= :max_price";
    $params[':min_price'] = $min_price;
    $params[':max_price'] = $max_price;
    
    // Order by latest
    $query .= " ORDER BY p.created_at DESC";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Log error
    error_log("Database error: " . $e->getMessage());
    $error = "Terjadi kesalahan saat mengambil data produk.";
}

// Data produk (dalam kasus nyata, ini akan berasal dari database)
$products = [
    [
        'id' => 1,
        'nama' => 'Kemeja Casual Modern',
        'kategori' => 'Pakaian Pria',
        'harga' => 249000,
        'gambar' => 'https://via.placeholder.com/300x400/e83e8c/ffffff?text=Fashion+1',
    ],
    [
        'id' => 2,
        'nama' => 'Dress Midi Elegant',
        'kategori' => 'Pakaian Wanita',
        'harga' => 389000,
        'harga_asli' => 486000,
        'gambar' => 'https://via.placeholder.com/300x400/6c757d/ffffff?text=Fashion+2',
    ],
    [
        'id' => 3,
        'nama' => 'Sneakers Sporty',
        'kategori' => 'Sepatu',
        'harga' => 549000,
        'gambar' => 'https://via.placeholder.com/300x400/28a745/ffffff?text=Fashion+3'
    ],
    [
        'id' => 4,
        'nama' => 'Tas Ransel Minimalis',
        'kategori' => 'Tas',
        'harga' => 429000,
        'gambar' => 'https://via.placeholder.com/300x400/007bff/ffffff?text=Fashion+4',
    ],
    [
        'id' => 5,
        'nama' => 'Jaket Hoodie Streetwear',
        'kategori' => 'Pakaian Pria',
        'harga' => 329000,
        'gambar' => 'https://via.placeholder.com/300x400/17a2b8/ffffff?text=Fashion+5'
    ],
    [
        'id' => 6,
        'nama' => 'Celana Chino Slim Fit',
        'kategori' => 'Pakaian Pria',
        'harga' => 289000,
        'harga_asli' => 340000,
        'gambar' => 'https://via.placeholder.com/300x400/6610f2/ffffff?text=Fashion+6',
    ],
    [
        'id' => 7,
        'nama' => 'Blouse Formal Kantoran',
        'kategori' => 'Pakaian Wanita',
        'harga' => 199000,
        'gambar' => 'https://via.placeholder.com/300x400/f8f9fa/333333?text=Fashion+7'
    ],
    [
        'id' => 8,
        'nama' => 'Jam Tangan Minimalis',
        'kategori' => 'Aksesoris',
        'harga' => 789000,
        'gambar' => 'https://via.placeholder.com/300x400/ffc107/333333?text=Fashion+8',
    ],
    [
        'id' => 9,
        'nama' => 'Kemeja Flanel Pria',
        'kategori' => 'Pakaian Pria',
        'harga' => 179000,
        'gambar' => 'https://via.placeholder.com/300x400/dc3545/ffffff?text=Fashion+9'
    ],
    [
        'id' => 10,
        'nama' => 'Sepatu Formal Pria',
        'kategori' => 'Sepatu',
        'harga' => 899000,
        'gambar' => 'https://via.placeholder.com/300x400/20c997/ffffff?text=Fashion+10',
    ],
    [
        'id' => 11,
        'nama' => 'Gaun Pesta Wanita',
        'kategori' => 'Pakaian Wanita',
        'harga' => 1299000,
        'gambar' => 'https://via.placeholder.com/300x400/f8f9fa/333333?text=Fashion+11',
    ],
    [
        'id' => 12,
        'nama' => 'Tas Selempang Wanita',
        'kategori' => 'Tas',
        'harga' => 359000,
        'gambar' => 'https://via.placeholder.com/300x400/6f42c1/ffffff?text=Fashion+12'
    ]
];

// Get filter parameters
$selected_category = isset($_GET['category']) ? $_GET['category'] : 'all';
$min_price = isset($_GET['min_price']) ? intval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? intval($_GET['max_price']) : 2000000;

// Filter products
$filtered_products = array_filter($products, function($product) use ($selected_category, $min_price, $max_price) {
    // Filter by category
    if ($selected_category !== 'all' && $product['kategori'] !== $selected_category) {
        return false;
    }
    
    // Filter by price range
    if ($product['harga'] < $min_price || $product['harga'] > $max_price) {
        return false;
    }
    
    return true;
});

// Get unique categories for filter
$categories = array_unique(array_column($products, 'kategori'));
sort($categories);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk - FashionStore | Premium Fashion Shop</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #e83e8c;
            --secondary-color: #6c757d;
            --dark-color: #343a40;
            --light-color: #f8f9fa;
            --success-color: #28a745;
            --border-radius: 8px;
            --box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark-color);
            background-color: #fff;
            line-height: 1.6;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
        }
        
        /* Header Styles */
        .main-header {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .brand-logo {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .brand-tagline {
            font-size: 0.9rem;
            color: var(--secondary-color);
            margin-top: -5px;
        }
        
        .search-container {
            max-width: 500px;
            margin: 0 auto;
        }
        
        .search-box {
            border-radius: 30px;
            border: 1px solid #ddd;
            padding: 10px 20px;
            transition: var(--transition);
        }
        
        .search-box:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(232, 62, 140, 0.25);
        }
        
        .nav-link {
            color: var(--dark-color);
            font-weight: 500;
            margin: 0 5px;
            transition: var(--transition);
            border-radius: var(--border-radius);
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--primary-color);
            background-color: rgba(232, 62, 140, 0.05);
        }
        
        .cart-icon, .account-icon {
            font-size: 1.2rem;
            color: var(--dark-color);
            transition: var(--transition);
        }
        
        .cart-icon:hover, .account-icon:hover {
            color: var(--primary-color);
        }
        
        .cart-count {
            background-color: var(--primary-color);
            color: white;
            font-size: 0.7rem;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            position: absolute;
            top: -5px;
            right: -5px;
        }
        
        /* Main Content */
        .page-header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('assets/images/product-banner.jpg') center/cover no-repeat;
            color: white;
            padding: 80px 0;
            margin-bottom: 40px;
        }
        
        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        
        .breadcrumb-item.active {
            color: white;
        }
        
        /* Filter Sidebar */
        .filter-sidebar {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 25px;
            margin-bottom: 30px;
        }
        
        .filter-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            color: var(--dark-color);
        }
        
        .filter-category {
            margin-bottom: 25px;
        }
        
        .filter-category h5 {
            font-size: 1rem;
            margin-bottom: 15px;
            color: var(--dark-color);
        }
        
        .category-radio {
            display: none;
        }
        
        .category-label {
            display: block;
            padding: 8px 12px;
            margin-bottom: 8px;
            background-color: #f8f9fa;
            border-radius: var(--border-radius);
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid transparent;
        }
        
        .category-label:hover {
            background-color: #e9ecef;
        }
        
        .category-radio:checked + .category-label {
            background-color: rgba(232, 62, 140, 0.1);
            color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
        }
        
        .price-range-slider {
            width: 100%;
            margin: 15px 0;
        }
        
        .price-values {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-weight: 500;
        }
        
        .filter-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 10px 20px;
            font-weight: 500;
            transition: var(--transition);
            width: 100%;
            margin-top: 20px;
        }
        
        .filter-btn:hover {
            background-color: #d81b60;
            transform: translateY(-2px);
        }
        
        .filter-btn:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        
        /* Product Grid */
        .product-card {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            transition: var(--transition);
            margin-bottom: 30px;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.12);
        }
        
        .product-img-container {
            position: relative;
            overflow: hidden;
            height: 250px;
        }
        
        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--success-color);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
            z-index: 2;
        }
        
        .product-badge.sale {
            background-color: var(--primary-color);
        }
        
        .product-badge.premium {
            background-color: #ffc107;
            color: #333;
        }
        
        .product-badge.limited {
            background-color: #17a2b8;
        }
        
        .product-badge.luxury {
            background-color: #6610f2;
        }
        
        .wishlist-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: white;
            color: var(--dark-color);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            z-index: 2;
            border: none;
            outline: none;
        }
        
        .wishlist-btn:hover, .wishlist-btn.active {
            background-color: var(--primary-color);
            color: white;
        }
        
        .product-info {
            padding: 20px;
        }
        
        .product-category {
            color: var(--secondary-color);
            font-size: 0.85rem;
            margin-bottom: 5px;
        }
        
        .product-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark-color);
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 2.8em;
        }
        
        .product-price {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .product-price-old {
            text-decoration: line-through;
            color: var(--secondary-color);
            font-size: 0.9rem;
            margin-left: 8px;
        }
        
        .add-to-cart-btn {
            background-color: var(--dark-color);
            color: white;
            border: none;
            border-radius: var(--border-radius);
            padding: 10px 15px;
            font-weight: 500;
            transition: var(--transition);
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .add-to-cart-btn:hover {
            background-color: var(--primary-color);
        }
        
        /* Product Sorting */
        .product-sorting {
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            padding: 15px 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .sort-select {
            border: 1px solid #ddd;
            border-radius: var(--border-radius);
            padding: 8px 15px;
            font-family: 'Poppins', sans-serif;
        }
        
        /* No products message */
        .no-products {
            text-align: center;
            padding: 50px;
            background-color: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
        }
        
        /* Pagination */
        .pagination-container {
            margin-top: 50px;
            margin-bottom: 50px;
        }
        
        .page-link {
            color: var(--dark-color);
            border: 1px solid #ddd;
            margin: 0 5px;
            border-radius: var(--border-radius);
        }
        
        .page-link:hover {
            color: var(--primary-color);
            background-color: rgba(232, 62, 140, 0.05);
            border-color: var(--primary-color);
        }
        
        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        /* Footer */
        .main-footer {
            background-color: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
        }
        
        .footer-title {
            font-size: 1.2rem;
            margin-bottom: 20px;
            color: white;
        }
        
        .footer-links {
            list-style: none;
            padding-left: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: var(--primary-color);
            padding-left: 5px;
        }
        
        .social-icons a {
            color: white;
            background-color: rgba(255,255,255,0.1);
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            transition: var(--transition);
        }
        
        .social-icons a:hover {
            background-color: var(--primary-color);
            transform: translateY(-5px);
        }
        
        .copyright {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            color: rgba(255,255,255,0.6);
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .product-sorting {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .sort-options {
                margin-top: 15px;
            }
            
            .brand-tagline {
                display: none;
            }
        }
        
        /* Loading animation */
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="main-header py-3">
        <div class="container">
            <div class="row align-items-center">
                <!-- Brand Logo -->
                <div class="col-md-3 col-6">
                    <a href="index.php" class="brand-logo">
                        FashionStore
                    </a>
                    <div class="brand-tagline">Premium Fashion Shop</div>
                </div>
                
                <!-- Search Bar -->
                <div class="col-md-5 d-none d-md-block">
                    <div class="search-container">
                        <div class="input-group">
                            <input type="text" class="form-control search-box" placeholder="Cari produk fashion..." aria-label="Cari produk fashion">
                            <button class="btn btn-outline-primary" type="button">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Navigation & Icons -->
                <div class="col-md-4 col-6">
                    <div class="d-flex justify-content-end align-items-center">
                        <!-- Navigation -->
                        <nav class="d-none d-md-flex">
                            <a href="index.php" class="nav-link px-3">Beranda</a>
                            <a href="produk.php" class="nav-link px-3 active">Belanja</a>
                        </nav>
                        
                        <!-- Cart & Account Icons -->
                        <div class="d-flex ms-4">
                            <a href="keranjang.php" class="position-relative me-4">
                                <i class="fas fa-shopping-cart cart-icon"></i>
                                <span class="cart-count">3</span>
                            </a>
                            <a href="#" onclick="showLoginModal(event)">
                                <i class="fas fa-user account-icon"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Mobile Search -->
            <div class="row mt-3 d-md-none">
                <div class="col-12">
                    <div class="input-group">
                        <input type="text" class="form-control search-box" placeholder="Cari produk fashion..." aria-label="Cari produk fashion">
                        <button class="btn btn-outline-primary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Produk</li>
                </ol>
            </nav>
            <h1 class="display-5 mb-3">Koleksi Fashion Terbaru</h1>
            <p class="lead">Temukan gaya terbaik untuk penampilan maksimal</p>
        </div>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <div class="row">
                <!-- Filter Sidebar -->
                <div class="col-lg-3 col-md-4">
                    <div class="filter-sidebar">
                        <h3 class="filter-title">Filter Produk</h3>
                        
                        <!-- Filter Form -->
                        <form id="filterForm" method="GET" action="produk.php">
                            <!-- Kategori -->
                            <div class="filter-category">
                                <h5>Kategori</h5>
                                <input type="radio" name="category" value="all" id="category_all" class="category-radio" 
                                       <?php echo ($selected_category == 'all') ? 'checked' : ''; ?>>
                                <label for="category_all" class="category-label">
                                    Semua Kategori
                                </label>
                                
                                <?php foreach ($categories as $category): ?>
                                <input type="radio" name="category" value="<?php echo htmlspecialchars($category); ?>" 
                                       id="category_<?php echo preg_replace('/[^a-zA-Z0-9]/', '_', $category); ?>" 
                                       class="category-radio"
                                       <?php echo ($selected_category == $category) ? 'checked' : ''; ?>>
                                <label for="category_<?php echo preg_replace('/[^a-zA-Z0-9]/', '_', $category); ?>" class="category-label">
                                    <?php echo htmlspecialchars($category); ?>
                                </label>
                                <?php endforeach; ?>
                            </div>
                            
                            <!-- Harga -->
                            <div class="filter-category">
                                <h5>Rentang Harga</h5>
                                <div class="price-values">
                                    <span>Rp <span id="minPriceValue"><?php echo number_format($min_price, 0, ',', '.'); ?></span></span>
                                    <span>Rp <span id="maxPriceValue"><?php echo number_format($max_price, 0, ',', '.'); ?></span></span>
                                </div>
                                <input type="range" class="form-range price-range-slider" min="0" max="2000000" step="10000" 
                                       id="minPriceSlider" value="<?php echo $min_price; ?>">
                                <input type="range" class="form-range price-range-slider" min="0" max="2000000" step="10000" 
                                       id="maxPriceSlider" value="<?php echo $max_price; ?>">
                                
                                <!-- Hidden inputs for form submission -->
                                <input type="hidden" name="min_price" id="minPriceInput" value="<?php echo $min_price; ?>">
                                <input type="hidden" name="max_price" id="maxPriceInput" value="<?php echo $max_price; ?>">
                            </div>
                            
                            <button type="submit" class="btn filter-btn">
                                <i class="fas fa-filter me-2"></i> Terapkan Filter
                            </button>
                            
                            <?php if ($selected_category != 'all' || $min_price != 0 || $max_price != 2000000): ?>
                            <a href="produk.php" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="fas fa-times me-2"></i> Reset Filter
                            </a>
                            <?php endif; ?>
                        </form>
                    </div>
                    
                    <!-- Active Filters -->
                    <?php if ($selected_category != 'all' || $min_price != 0 || $max_price != 2000000): ?>
                    <div class="filter-sidebar mt-3">
                        <h5 class="filter-title">Filter Aktif</h5>
                        <div class="active-filters">
                            <?php if ($selected_category != 'all'): ?>
                            <span class="badge bg-primary me-2 mb-2">
                                Kategori: <?php echo htmlspecialchars($selected_category); ?>
                                <a href="?<?php 
                                    $params = $_GET;
                                    unset($params['category']);
                                    echo http_build_query($params);
                                ?>" class="text-white ms-2">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($min_price > 0): ?>
                            <span class="badge bg-info me-2 mb-2">
                                Min: Rp <?php echo number_format($min_price, 0, ',', '.'); ?>
                                <a href="?<?php 
                                    $params = $_GET;
                                    $params['min_price'] = 0;
                                    echo http_build_query($params);
                                ?>" class="text-white ms-2">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                            <?php endif; ?>
                            
                            <?php if ($max_price < 2000000): ?>
                            <span class="badge bg-info me-2 mb-2">
                                Max: Rp <?php echo number_format($max_price, 0, ',', '.'); ?>
                                <a href="?<?php 
                                    $params = $_GET;
                                    $params['max_price'] = 2000000;
                                    echo http_build_query($params);
                                ?>" class="text-white ms-2">
                                    <i class="fas fa-times"></i>
                                </a>
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Product Grid -->
                <div class="col-lg-9 col-md-8">
                    <!-- Product Sorting & Info -->
                    <div class="product-sorting">
                        <div class="product-count">
                            Menampilkan <?php echo count($filtered_products); ?> dari <?php echo count($products); ?> produk
                            <?php if ($selected_category != 'all'): ?>
                            - Kategori: <strong><?php echo htmlspecialchars($selected_category); ?></strong>
                            <?php endif; ?>
                        </div>
                        <div class="sort-options">
                            <select class="sort-select" id="sortSelect">
                                <option value="default">Urutkan</option>
                                <option value="price_low">Harga: Rendah ke Tinggi</option>
                                <option value="price_high">Harga: Tinggi ke Rendah</option>
                                <option value="name_asc">Nama: A-Z</option>
                                <option value="name_desc">Nama: Z-A</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Loading Indicator -->
                    <div class="loading" id="loadingIndicator">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memfilter produk...</p>
                    </div>
                    
                    <!-- Product Grid -->
                    <div class="row" id="productGrid">
                        <?php if (empty($filtered_products)): ?>
                        <div class="col-12">
                            <div class="no-products">
                                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                                <h4>Tidak ada produk yang ditemukan</h4>
                                <p class="text-muted">Coba ubah filter atau reset filter untuk melihat semua produk.</p>
                                <a href="produk.php" class="btn btn-primary mt-3">
                                    <i class="fas fa-redo me-2"></i> Reset Filter
                                </a>
                            </div>
                        </div>
                        <?php else: ?>
                            <?php foreach ($filtered_products as $product): ?>
                            <div class="col-xl-3 col-lg-4 col-md-6 product-item" 
                                 data-price="<?php echo $product['harga']; ?>"
                                 data-name="<?php echo htmlspecialchars($product['nama']); ?>">
                                <div class="product-card">
                                    <div class="product-img-container">
                                        <img src="<?php echo $product['gambar']; ?>" class="product-img" alt="<?php echo htmlspecialchars($product['nama']); ?>">
                                        <?php if (!empty($product['badge'])): ?>
                                        <?php 
                                            $badge_class = 'product-badge';
                                            if (strpos($product['badge'], 'Sale') !== false) $badge_class .= ' sale';
                                            elseif (strpos($product['badge'], 'Premium') !== false) $badge_class .= ' premium';
                                            elseif (strpos($product['badge'], 'Limited') !== false) $badge_class .= ' limited';
                                            elseif (strpos($product['badge'], 'Luxury') !== false) $badge_class .= ' luxury';
                                        ?>
                                        <span class="<?php echo $badge_class; ?>"><?php echo $product['badge']; ?></span>
                                        <?php endif; ?>
                                        <button class="wishlist-btn">
                                            <i class="far fa-heart"></i>
                                        </button>
                                    </div>
                                    <div class="product-info">
                                        <div class="product-category"><?php echo $product['kategori']; ?></div>
                                        <h3 class="product-title"><?php echo htmlspecialchars($product['nama']); ?></h3>
                                        <div class="product-price">
                                            Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?>
                                            <?php if (isset($product['harga_asli'])): ?>
                                            <span class="product-price-old">Rp <?php echo number_format($product['harga_asli'], 0, ',', '.'); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <button class="add-to-cart-btn" data-product-id="<?php echo $product['id']; ?>">
                                            <i class="fas fa-shopping-cart me-2"></i> Tambah ke Keranjang
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h4 class="footer-title">FashionStore</h4>
                    <p>Premium Fashion Shop yang menyediakan produk fashion terbaru dan berkualitas untuk penampilan terbaik Anda.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-pinterest"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Tautan Cepat</h5>
                    <ul class="footer-links">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="produk.php">Produk</a></li>
                        <li><a href="new-arrivals.php">New Arrivals</a></li>
                        <li><a href="sale.php">Sale</a></li>
                        <li><a href="tentang-kami.php">Tentang Kami</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Bantuan</h5>
                    <ul class="footer-links">
                        <li><a href="faq.php">FAQ</a></li>
                        <li><a href="panduan-ukuran.php">Panduan Ukuran</a></li>
                        <li><a href="pengiriman.php">Pengiriman</a></li>
                        <li><a href="kebijakan-pengembalian.php">Kebijakan Pengembalian</a></li>
                        <li><a href="kontak.php">Kontak Kami</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Jl. Fashion No. 123, Jakarta</li>
                        <li><i class="fas fa-phone me-2"></i> (021) 1234-5678</li>
                        <li><i class="fas fa-envelope me-2"></i> info@fashionstore.com</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                &copy; 2023 FashionStore. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Format currency
        function formatCurrency(amount) {
            return amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        // Update price display when sliders change
        const minPriceSlider = document.getElementById('minPriceSlider');
        const maxPriceSlider = document.getElementById('maxPriceSlider');
        const minPriceValue = document.getElementById('minPriceValue');
        const maxPriceValue = document.getElementById('maxPriceValue');
        const minPriceInput = document.getElementById('minPriceInput');
        const maxPriceInput = document.getElementById('maxPriceInput');
        
        function updatePriceDisplay() {
            const minPrice = parseInt(minPriceSlider.value);
            const maxPrice = parseInt(maxPriceSlider.value);
            
            // Ensure min doesn't exceed max
            if (minPrice > maxPrice) {
                minPriceSlider.value = maxPrice;
                minPriceInput.value = maxPrice;
                minPriceValue.textContent = formatCurrency(maxPrice);
            } else {
                minPriceValue.textContent = formatCurrency(minPrice);
                minPriceInput.value = minPrice;
            }
            
            // Ensure max doesn't go below min
            if (maxPrice < minPrice) {
                maxPriceSlider.value = minPrice;
                maxPriceInput.value = minPrice;
                maxPriceValue.textContent = formatCurrency(minPrice);
            } else {
                maxPriceValue.textContent = formatCurrency(maxPrice);
                maxPriceInput.value = maxPrice;
            }
        }
        
        minPriceSlider.addEventListener('input', updatePriceDisplay);
        maxPriceSlider.addEventListener('input', updatePriceDisplay);
        
        // Auto-submit form when category changes
        document.querySelectorAll('.category-radio').forEach(radio => {
            radio.addEventListener('change', function() {
                document.getElementById('filterForm').submit();
            });
        });
        
        // Toggle wishlist button
        document.querySelectorAll('.wishlist-btn').forEach(button => {
            button.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (icon.classList.contains('far')) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.classList.add('active');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    this.classList.remove('active');
                }
            });
        });
        
        // Add to cart functionality
        document.querySelectorAll('.add-to-cart-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productTitle = productCard.querySelector('.product-title').textContent;
                const cartCount = document.querySelector('.cart-count');
                let currentCount = parseInt(cartCount.textContent);
                
                // Update cart count
                cartCount.textContent = currentCount + 1;
                
                // Show notification
                const alert = document.createElement('div');
                alert.className = 'alert alert-success position-fixed top-0 end-0 m-3';
                alert.style.zIndex = '1050';
                alert.innerHTML = `<i class="fas fa-check-circle me-2"></i> ${productTitle} telah ditambahkan ke keranjang!`;
                document.body.appendChild(alert);
                
                // Remove alert after 3 seconds
                setTimeout(() => {
                    alert.remove();
                }, 3000);
            });
        });
        
        // Sort products
        document.getElementById('sortSelect').addEventListener('change', function() {
            const sortValue = this.value;
            const productItems = Array.from(document.querySelectorAll('.product-item'));
            const productGrid = document.getElementById('productGrid');
            const loadingIndicator = document.getElementById('loadingIndicator');
            
            // Show loading
            loadingIndicator.style.display = 'block';
            productGrid.style.opacity = '0.5';
            
            setTimeout(() => {
                productItems.sort((a, b) => {
                    const priceA = parseInt(a.getAttribute('data-price'));
                    const priceB = parseInt(b.getAttribute('data-price'));
                    const nameA = a.getAttribute('data-name').toLowerCase();
                    const nameB = b.getAttribute('data-name').toLowerCase();
                    
                    switch(sortValue) {
                        case 'price_low':
                            return priceA - priceB;
                        case 'price_high':
                            return priceB - priceA;
                        case 'name_asc':
                            return nameA.localeCompare(nameB);
                        case 'name_desc':
                            return nameB.localeCompare(nameA);
                        default:
                            return 0;
                    }
                });
                
                // Clear and re-append sorted items
                productGrid.innerHTML = '';
                productItems.forEach(item => {
                    productGrid.appendChild(item);
                });
                
                // Hide loading
                loadingIndicator.style.display = 'none';
                productGrid.style.opacity = '1';
            }, 500);
        });
        
        // Show loading when form submits
        document.getElementById('filterForm').addEventListener('submit', function() {
            document.getElementById('loadingIndicator').style.display = 'block';
        });
        
        // Initialize price display
        updatePriceDisplay();
    </script>
</body>
</html>