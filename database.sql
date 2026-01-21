-- Database untuk E-Commerce Fashion Store

CREATE DATABASE IF NOT EXISTS fashion_store;
USE fashion_store;

-- Tabel Kategori
CREATE TABLE kategori (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    ikon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Produk
CREATE TABLE produk (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    stok INT DEFAULT 0,
    kategori_id INT,
    gambar VARCHAR(255),
    diskon DECIMAL(5,2) DEFAULT 0,
    rating DECIMAL(3,2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Tabel Pelanggan
CREATE TABLE pelanggan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telepon VARCHAR(20),
    alamat TEXT,
    kota VARCHAR(50),
    provinsi VARCHAR(50),
    kodepos VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pesanan
CREATE TABLE pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    no_pesanan VARCHAR(20) UNIQUE NOT NULL,
    pelanggan_id INT,
    tanggal_pesan DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'diproses', 'dikirim', 'selesai', 'dibatalkan') DEFAULT 'pending',
    metode_pembayaran VARCHAR(50),
    status_pembayaran ENUM('pending', 'lunas', 'gagal') DEFAULT 'pending',
    alamat_pengiriman TEXT,
    kota_pengiriman VARCHAR(50),
    ongkir DECIMAL(10,2) DEFAULT 0,
    catatan TEXT,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE SET NULL
);

-- Tabel Detail Pesanan
CREATE TABLE detail_pesanan (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pesanan_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Tabel Keranjang (untuk pelanggan yang login)
CREATE TABLE keranjang (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pelanggan_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE,
    UNIQUE KEY unique_keranjang (pelanggan_id, produk_id)
);

-- Insert data kategori
INSERT INTO kategori (nama, deskripsi, ikon) VALUES
('Sepatu', 'Berbagai macam sepatu fashion dan olahraga', 'fa-shoe-prints'),
('Baju', 'Pakaian untuk pria dan wanita', 'fa-tshirt'),
('Celana', 'Celana jeans, chino, dan lainnya', 'fa-user'),
('Sendal', 'Sendal untuk berbagai kegiatan', 'fa-socks'),
('Topi', 'Topi fashion dan aksesoris kepala', 'fa-hat-cowboy'),
('Hoodie', 'Hoodie dan sweatshirt', 'fa-hoodie'),
('Jaket', 'Jaket untuk berbagai musim', 'fa-vest');

-- Insert data produk
INSERT INTO produk (nama, deskripsi, harga, stok, kategori_id, gambar, rating) VALUES
('Sepatu Sneakers Premium', 'Sepatu sneakers dengan bahan premium, nyaman digunakan seharian', 450000, 50, 1, 'sepatu1.jpg', 4.5),
('Sepatu Running Sport', 'Sepatu khusus lari dengan teknologi cushioning terbaru', 380000, 45, 1, 'sepatu2.jpg', 4.3),
('Kemeja Casual Pria', 'Kemeja casual untuk pria, cocok untuk acara formal dan informal', 250000, 60, 2, 'baju1.jpg', 4.2),
('Kaos Graphic Oversize', 'Kaos dengan desain graphic dan potongan oversize', 180000, 75, 2, 'baju2.jpg', 4.0),
('Celana Jeans Slim Fit', 'Celana jeans dengan potongan slim fit, bahan denim premium', 350000, 40, 3, 'celana1.jpg', 4.4),
('Celana Chino Pria', 'Celana chino untuk pria, cocok untuk berbagai acara', 280000, 55, 3, 'celana2.jpg', 4.1),
('Sendal Gunung Outdoor', 'Sendal outdoor untuk kegiatan alam, anti slip', 150000, 80, 4, 'sendal1.jpg', 4.3),
('Sendal Jepit Pantai', 'Sendal jepit dengan desain pantai yang nyaman', 80000, 100, 4, 'sendal2.jpg', 4.0),
('Topi Baseball Fashion', 'Topi baseball dengan desain fashionable dan bahan berkualitas', 120000, 65, 5, 'topi1.jpg', 4.2),
('Topi Bucket Streetwear', 'Topi bucket dengan gaya streetwear yang trendy', 150000, 45, 5, 'topi2.jpg', 4.3),
('Hoodie Oversize Streetwear', 'Hoodie oversize dengan gaya streetwear, bahan katun premium', 320000, 35, 6, 'hoodie1.jpg', 4.5),
('Hoodie Zip Premium', 'Hoodie dengan resleting, bahan premium dan nyaman', 380000, 30, 6, 'hoodie2.jpg', 4.4),
('Jaket Bomber Pria', 'Jaket bomber dengan bahan berkualitas, desain klasik', 550000, 25, 7, 'jaket1.jpg', 4.6),
('Jaket Denim Casual', 'Jaket denim dengan model casual, cocok untuk sehari-hari', 420000, 40, 7, 'jaket2.jpg', 4.3);

-- Insert data pelanggan contoh
INSERT INTO pelanggan (nama, email, password, telepon, alamat, kota, provinsi, kodepos) VALUES
('Budi Santoso', 'budi@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081234567890', 'Jl. Merdeka No. 123', 'Jakarta', 'DKI Jakarta', '10110'),
('Siti Rahayu', 'siti@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '081298765432', 'Jl. Sudirman No. 456', 'Bandung', 'Jawa Barat', '40115'),
('Ahmad Wijaya', 'ahmad@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '082112345678', 'Jl. Gatot Subroto No. 789', 'Surabaya', 'Jawa Timur', '60264');

-- Insert data pesanan contoh
INSERT INTO pesanan (no_pesanan, pelanggan_id, total, status, metode_pembayaran, status_pembayaran, alamat_pengiriman, kota_pengiriman, ongkir) VALUES
('ORD20231215001', 1, 830000, 'selesai', 'Transfer Bank', 'lunas', 'Jl. Merdeka No. 123', 'Jakarta', 25000),
('ORD20231216001', 2, 570000, 'dikirim', 'E-Wallet', 'lunas', 'Jl. Sudirman No. 456', 'Bandung', 25000);

-- Insert data detail pesanan contoh
INSERT INTO detail_pesanan (pesanan_id, produk_id, jumlah, harga, subtotal) VALUES
(1, 1, 1, 450000, 450000),
(1, 5, 1, 350000, 350000),
(2, 3, 2, 250000, 500000);

-- Insert data keranjang contoh
INSERT INTO keranjang (pelanggan_id, produk_id, jumlah) VALUES
(1, 2, 1),
(1, 4, 2),
(2, 7, 1),
(3, 11, 1),
(3, 13, 1);