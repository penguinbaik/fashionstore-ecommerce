<?php
session_start();

// Cek apakah user sudah login sebagai seller
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'seller') {
    header('Location: login_seller.php');
    exit();
}

// Data dummy produk penjual
$seller_products = [
    ['id' => 101, 'nama' => 'Kemeja Batik Modern', 'harga' => 350000, 'kategori' => 'baju', 'stok' => 45, 'terjual' => 12, 'gambar' => 'produk1.jpg'],
    ['id' => 102, 'nama' => 'Sepatu Sneakers Premium', 'harga' => 450000, 'kategori' => 'sepatu', 'stok' => 30, 'terjual' => 8, 'gambar' => 'produk2.jpg'],
    ['id' => 103, 'nama' => 'Celana Jeans Slim Fit', 'harga' => 280000, 'kategori' => 'celana', 'stok' => 60, 'terjual' => 15, 'gambar' => 'produk3.jpg'],
    ['id' => 104, 'nama' => 'Jaket Bomber Pria', 'harga' => 550000, 'kategori' => 'jaket', 'stok' => 25, 'terjual' => 5, 'gambar' => 'produk4.jpg'],
];

// Proses tambah produk baru
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tambah_produk'])) {
    $nama = $_POST['nama'] ?? '';
    $harga = $_POST['harga'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $stok = $_POST['stok'] ?? '';
    $deskripsi = $_POST['deskripsi'] ?? '';
    
    // Handle upload gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        // Simpan gambar
        $gambar = 'produk_' . time() . '.jpg';
        // move_uploaded_file($_FILES['gambar']['tmp_name'], 'assets/images/produk/' . $gambar);
    }
    
    // Tambah ke array produk (dalam real app, simpan ke database)
    $new_product = [
        'id' => count($seller_products) + 101,
        'nama' => $nama,
        'harga' => $harga,
        'kategori' => $kategori,
        'stok' => $stok,
        'terjual' => 0,
        'gambar' => $gambar ?: 'default.jpg'
    ];
    array_unshift($seller_products, $new_product);
    
    $success = "Produk berhasil ditambahkan!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Penjual - FashionStore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        :root {
            --seller-primary: #11998e;
            --seller-secondary: #38ef7d;
            --seller-dark: #0a6e6a;
            --seller-light: #f0f9f8;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #333;
        }
        
        .seller-sidebar {
            background: linear-gradient(180deg, var(--seller-primary) 0%, var(--seller-dark) 100%);
            color: white;
            min-height: 100vh;
            padding: 0;
            position: fixed;
            width: 250px;
        }
        
        .seller-logo {
            padding: 25px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .seller-logo h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
        }
        
        .seller-logo p {
            font-size: 0.9rem;
            opacity: 0.8;
            margin: 5px 0 0 0;
        }
        
        .seller-menu {
            padding: 20px 0;
        }
        
        .seller-menu a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .seller-menu a:hover,
        .seller-menu a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 3px solid var(--seller-secondary);
        }
        
        .seller-menu i {
            width: 25px;
            text-align: center;
            margin-right: 10px;
        }
        
        .seller-main {
            margin-left: 250px;
            padding: 20px;
            min-height: 100vh;
        }
        
        .seller-header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .seller-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background: var(--seller-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 20px;
            font-size: 1.5rem;
            color: var(--seller-primary);
        }
        
        .stat-info h3 {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
            color: var(--seller-dark);
        }
        
        .stat-info p {
            color: #666;
            margin: 5px 0 0 0;
        }
        
        .products-table {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 30px;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .btn-primary-seller {
            background: linear-gradient(135deg, var(--seller-primary) 0%, var(--seller-secondary) 100%);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary-seller:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(17, 153, 142, 0.2);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: var(--seller-light);
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: var(--seller-dark);
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .product-image {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
        }
        
        .btn-action {
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-right: 5px;
            font-size: 0.9rem;
        }
        
        .btn-edit {
            background: #ffc107;
            color: #333;
        }
        
        .btn-delete {
            background: #dc3545;
            color: white;
        }
        
        /* Modal Tambah Produk */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 15px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }
        
        .btn-logout {
            background: rgba(255,255,255,0.1);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: rgba(255,255,255,0.2);
        }
        
        @media (max-width: 768px) {
            .seller-sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }
            
            .seller-main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="seller-sidebar">
        <div class="seller-logo">
            <h2><i class="fas fa-store"></i> Dashboard Penjual</h2>
            <p>FashionStore</p>
        </div>
        
        <div class="seller-menu">
            <a href="seller_dashboard.php" class="active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="seller_products.php">
                <i class="fas fa-box"></i> Produk
            </a>
            <a href="seller_orders.php">
                <i class="fas fa-shopping-cart"></i> Pesanan
            </a>
            <a href="seller_analytics.php">
                <i class="fas fa-chart-line"></i> Analisis
            </a>
            <a href="seller_settings.php">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="seller-main">
        <!-- Header -->
        <div class="seller-header">
            <h1>Selamat Datang, <?php echo $_SESSION['user_name']; ?>!</h1>
            <div>
                <a href="index.php" class="btn btn-primary-seller me-2">
                    <i class="fas fa-home"></i> Kunjungi Toko
                </a>
                <a href="logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Stats -->
        <div class="seller-stats">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <h3><?php echo count($seller_products); ?></h3>
                    <p>Total Produk</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stat-info">
                    <h3>28</h3>
                    <p>Pesanan Hari Ini</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stat-info">
                    <h3>Rp 12.5jt</h3>
                    <p>Pendapatan Bulan Ini</p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-info">
                    <h3>4.8</h3>
                    <p>Rating Toko</p>
                </div>
            </div>
        </div>
        
        <!-- Products Table -->
        <div class="products-table">
            <div class="table-header">
                <h2>Produk Anda</h2>
                <button class="btn btn-primary-seller" onclick="openAddProductModal()">
                    <i class="fas fa-plus"></i> Tambah Produk Baru
                </button>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Terjual</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($seller_products as $product): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center;">
                                <img src="https://via.placeholder.com/60x60/11998e/ffffff?text=P<?php echo $product['id']; ?>" 
                                     alt="<?php echo $product['nama']; ?>" class="product-image me-3">
                                <div>
                                    <strong><?php echo $product['nama']; ?></strong><br>
                                    <small>ID: <?php echo $product['id']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?php echo $product['kategori']; ?></td>
                        <td>Rp <?php echo number_format($product['harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $product['stok']; ?></td>
                        <td><?php echo $product['terjual']; ?></td>
                        <td>
                            <button class="btn-action btn-edit">Edit</button>
                            <button class="btn-action btn-delete">Hapus</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Modal Tambah Produk -->
    <div class="modal" id="addProductModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus-circle"></i> Tambah Produk Baru</h3>
                <button onclick="closeAddProductModal()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
            </div>
            <div class="modal-body">
                <?php if (isset($success)): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                    <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="nama">Nama Produk</label>
                        <input type="text" id="nama" name="nama" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <select id="kategori" name="kategori" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="sepatu">Sepatu</option>
                            <option value="baju">Baju & Atasan</option>
                            <option value="celana">Celana</option>
                            <option value="sendal">Sendal & Sandal</option>
                            <option value="topi">Topi & Aksesoris</option>
                            <option value="hoodie">Hoodie & Sweater</option>
                            <option value="jaket">Jaket & Outerwear</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" name="stok" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="gambar">Gambar Produk</label>
                        <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
                        <small>Format: JPG, PNG. Maksimal 2MB</small>
                    </div>
                    
                    <div style="display: flex; gap: 10px; margin-top: 30px;">
                        <button type="submit" name="tambah_produk" class="btn btn-primary-seller" style="flex: 1;">
                            <i class="fas fa-save"></i> Simpan Produk
                        </button>
                        <button type="button" onclick="closeAddProductModal()" class="btn btn-secondary" style="flex: 1; background: #6c757d; color: white; border: none; padding: 10px; border-radius: 8px;">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script>
        function openAddProductModal() {
            document.getElementById('addProductModal').style.display = 'flex';
        }
        
        function closeAddProductModal() {
            document.getElementById('addProductModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        document.getElementById('addProductModal').addEventListener('click', function(event) {
            if (event.target === this) {
                closeAddProductModal();
            }
        });
        
        // Format currency input
        document.getElementById('harga').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = new Intl.NumberFormat('id-ID').format(value);
        });
    </script>
</body>
</html>