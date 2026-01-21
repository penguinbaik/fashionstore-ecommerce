<?php
// profile.php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$is_seller = isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'seller';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - FashionStore</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
            color: #333;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            background: white;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #667eea;
        }
        
        .profile-name {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .profile-email {
            opacity: 0.9;
            margin-bottom: 20px;
        }
        
        .profile-nav {
            background: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .profile-nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 30px;
        }
        
        .profile-nav a {
            color: #666;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .profile-nav a:hover,
        .profile-nav a.active {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }
        
        .profile-content {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 25px;
            color: #333;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            margin-bottom: 15px;
        }
        
        .info-label {
            font-weight: 500;
            color: #666;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            color: #333;
        }
        
        .btn-edit {
            background: #667eea;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-edit:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }
        
        .order-item {
            border: 1px solid #eee;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        
        .order-item:hover {
            border-color: #667eea;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.1);
        }
        
        .order-status {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .status-processing {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-shipped {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-delivered {
            background: #d4edda;
            color: #155724;
        }
        
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        
        .back-home i {
            margin-right: 8px;
        }
        
        @media (max-width: 768px) {
            .profile-nav ul {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <a href="index.php" class="back-home">
        <i class="fas fa-arrow-left"></i> Kembali ke Beranda
    </a>
    
    <div class="profile-header">
        <div class="profile-avatar">
            <i class="fas fa-user"></i>
        </div>
        <h1 class="profile-name"><?php echo $_SESSION['user_name'] ?? 'Pengguna'; ?></h1>
        <p class="profile-email"><?php echo $_SESSION['user_email'] ?? ''; ?></p>
        <?php if ($is_seller): ?>
        <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px;">
            <i class="fas fa-store"></i> Akun Penjual
        </span>
        <?php else: ?>
        <span style="background: rgba(255,255,255,0.2); padding: 5px 15px; border-radius: 20px;">
            <i class="fas fa-shopping-bag"></i> Akun Pembeli
        </span>
        <?php endif; ?>
    </div>
    
    <nav class="profile-nav">
        <ul>
            <li><a href="profile.php" class="active"><i class="fas fa-user-circle"></i> Profil</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Pesanan Saya</a></li>
            <li><a href="wishlist.php"><i class="fas fa-heart"></i> Wishlist</a></li>
            <li><a href="addresses.php"><i class="fas fa-map-marker-alt"></i> Alamat</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> Pengaturan</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </nav>
    
    <div class="profile-content">
        <div class="profile-card">
            <h2 class="card-title"><i class="fas fa-info-circle"></i> Informasi Akun</h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Nama Lengkap</div>
                    <div class="info-value"><?php echo $_SESSION['user_name'] ?? 'Belum diisi'; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo $_SESSION['user_email'] ?? ''; ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Jenis Akun</div>
                    <div class="info-value">
                        <?php 
                        if ($is_seller) {
                            echo 'Penjual (Seller)';
                        } else {
                            echo 'Pembeli (Customer)';
                        }
                        ?>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-label">Tanggal Bergabung</div>
                    <div class="info-value"><?php echo date('d F Y'); ?></div>
                </div>
            </div>
            <button class="btn-edit mt-3">
                <i class="fas fa-edit"></i> Edit Profil
            </button>
        </div>
        
        <div class="profile-card">
            <h2 class="card-title"><i class="fas fa-clock"></i> Aktivitas Terbaru</h2>
            <div class="order-item">
                <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                    <h3 style="font-size: 1.1rem;">Pesanan #ORD001</h3>
                    <span class="order-status status-delivered">Selesai</span>
                </div>
                <p>Tanggal: 15 Desember 2024</p>
                <p>Total: Rp 450.000</p>
                <button class="btn-edit" style="margin-top: 10px;">
                    <i class="fas fa-eye"></i> Lihat Detail
                </button>
            </div>
        </div>
    </div>
</body>
</html>