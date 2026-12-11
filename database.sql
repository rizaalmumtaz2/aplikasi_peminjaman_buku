-- Buat Database
CREATE DATABASE IF NOT EXISTS db_perpustakaan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_perpustakaan;

-- Tabel users (sesuai spesifikasi dokumen)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    kode VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabel buku (mewakili satu eksemplar fisik per baris)
CREATE TABLE IF NOT EXISTS buku (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    penulis VARCHAR(100) NOT NULL,
    id_petugas INT NOT NULL,
    FOREIGN KEY (id_petugas) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Tabel peminjaman (transaksi peminjaman & riwayat)
CREATE TABLE IF NOT EXISTS peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_buku INT NOT NULL,
    id_peminjam INT NOT NULL,
    tanggal_pinjam DATE NOT NULL,
    tanggal_kembali DATE DEFAULT NULL,
    INDEX idx_buku_kembali (id_buku, tanggal_kembali),
    FOREIGN KEY (id_buku) REFERENCES buku(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (id_peminjam) REFERENCES users(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data Awal (Dummy Data untuk pengujian sesuai skenario di PDF)
-- Password semua akun: 123456
-- Catatan: Hak akses Petugas dikonfigurasi di config.php (contoh: username 'rina' atau kode diawali 'PTG')
INSERT INTO users (id, nama, username, email, kode, password) VALUES
(1, 'Admin Perpustakaan', 'admin', 'admin@perpus.local', 'PTG-001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(2, 'Rina Petugas', 'rina', 'rina@perpus.local', 'PTG-002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(5, 'Andi Peminjam', 'andi', 'andi@perpus.local', 'ANG-005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
(6, 'Budi Santoso', 'budi', 'budi@perpus.local', 'ANG-006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Contoh eksemplar buku
INSERT INTO buku (id, judul, penulis, id_petugas) VALUES
(1, 'Clean Code', 'Robert C. Martin', 2),
(2, 'Clean Code', 'Robert C. Martin', 2),
(3, 'Pemrograman PHP 8 & MySQL', 'Budi Raharjo', 1),
(7, 'Dasar Laravel', 'Taylor Otwell', 2);
