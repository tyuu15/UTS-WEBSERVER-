-- Database: inventaris_toko
CREATE DATABASE IF NOT EXISTS inventaris_toko;
USE inventaris_toko;

-- Tabel produk (parent)
CREATE TABLE IF NOT EXISTS produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jenis ENUM('Laptop', 'Smartphone') NOT NULL,
    harga DECIMAL(15,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel transaksi (pengurangan stok)
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    keterangan VARCHAR(255),
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Data dummy
INSERT INTO produk (nama, jenis, harga, stok) VALUES
('Laptop ASUS VivoBook 15', 'Laptop', 8500000, 12),
('Laptop Lenovo IdeaPad Slim 3', 'Laptop', 7200000, 3),
('Laptop HP Pavilion 14', 'Laptop', 9100000, 8),
('Samsung Galaxy A55', 'Smartphone', 4500000, 2),
('iPhone 15', 'Smartphone', 15000000, 6),
('Xiaomi Redmi Note 13', 'Smartphone', 2800000, 20);
