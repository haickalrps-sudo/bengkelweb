CREATE DATABASE IF NOT EXISTS bengkel_db;
USE bengkel_db;

-- 1. Tabel Users (Admin & Pelanggan)
CREATE TABLE IF NOT EXISTS users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telepon VARCHAR(20) NOT NULL,
    role ENUM('admin', 'pelanggan') DEFAULT 'pelanggan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Layanan Bengkel
CREATE TABLE IF NOT EXISTS layanan (
    id_layanan INT AUTO_INCREMENT PRIMARY KEY,
    nama_layanan VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10,2) NOT NULL,
    estimasi_waktu VARCHAR(50)
);

-- 3. Tabel Transaksi / Booking Servis
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_layanan INT NOT NULL,
    plat_nomor VARCHAR(20) NOT NULL,
    merek_kendaraan VARCHAR(100) NOT NULL,
    tanggal_booking DATE NOT NULL,
    status ENUM('Pending', 'Diproses', 'Selesai', 'Dibatalkan') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan) ON DELETE CASCADE
);

-- Masukkan 1 Data Admin Default (Password: admin123 yang sudah di-hash atau plaintext untuk contoh sederhana)
INSERT INTO users (nama, email, password, telepon, role) VALUES 
('Administrator Bengkel', 'admin@bengkel.com', 'admin123', '081234567890', 'admin');

-- Masukkan Contoh Layanan Servis
INSERT INTO layanan (nama_layanan, deskripsi, harga, estimasi_waktu) VALUES 
('Ganti Oli Mesin', 'Penggantian oli mesin berkala menggunakan oli berkualitas.', 75000.00, '30 Menit'),
('Tune Up & Pembersihan Karbu/Injeksi', 'Pembersihan komponen pembakaran agar tarikan mesin enteng.', 150000.00, '60 Menit'),
('Service CVT / Matic', 'Pembersihan dan pengecekan komponen CVT motor matic.', 100000.00, '45 Menit');