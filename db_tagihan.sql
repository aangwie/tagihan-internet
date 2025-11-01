-- ============================================================================
-- Database: db_tagihan
-- Sistem Manajemen Tagihan Internet Provider
-- Versi: 2.0
-- Tanggal: 16 Oktober 2025
-- ============================================================================

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS db_tagihan;
USE db_tagihan;

-- Set character set dan collation
SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- ============================================================================
-- TABEL: paket_internet
-- Deskripsi: Menyimpan data paket internet yang tersedia
-- ============================================================================
CREATE TABLE IF NOT EXISTS `paket_internet` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_paket` VARCHAR(50) NOT NULL,
    `kecepatan_bandwidth` VARCHAR(50) NOT NULL,
    `harga` DECIMAL(10,2) NOT NULL,
    `keterangan` TEXT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_nama_paket` (`nama_paket`),
    INDEX `idx_harga` (`harga`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABEL: pelanggan
-- Deskripsi: Menyimpan data pelanggan internet
-- ============================================================================
CREATE TABLE IF NOT EXISTS `pelanggan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nomor_internet` VARCHAR(20) NOT NULL UNIQUE,
    `nama_pelanggan` VARCHAR(100) NOT NULL,
    `alamat` TEXT NOT NULL,
    `nomor_hp` VARCHAR(15) NOT NULL,
    `paket_id` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_nomor_internet` (`nomor_internet`),
    INDEX `idx_nama_pelanggan` (`nama_pelanggan`),
    FOREIGN KEY (`paket_id`) REFERENCES `paket_internet`(`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABEL: tagihan
-- Deskripsi: Menyimpan data tagihan bulanan pelanggan
-- ============================================================================
CREATE TABLE IF NOT EXISTS `tagihan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nomor_internet` VARCHAR(20) NOT NULL,
    `nama_pelanggan` VARCHAR(100) NOT NULL,
    `periode` DATE NOT NULL,
    `jumlah_tagihan` DECIMAL(10,2) NOT NULL,
    `status_pembayaran` BOOLEAN DEFAULT FALSE,
    `tanggal_pembayaran` DATE,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_nomor_internet` (`nomor_internet`),
    INDEX `idx_periode` (`periode`),
    INDEX `idx_status` (`status_pembayaran`),
    FOREIGN KEY (`nomor_internet`) REFERENCES `pelanggan`(`nomor_internet`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABEL: admin
-- Deskripsi: Menyimpan data administrator sistem
-- ============================================================================
CREATE TABLE IF NOT EXISTS `admin` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama_lengkap` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABEL: perusahaan
-- Deskripsi: Menyimpan data perusahaan/provider internet
-- ============================================================================
CREATE TABLE IF NOT EXISTS `perusahaan` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nama_perusahaan` VARCHAR(100) NOT NULL,
    `alamat` TEXT NOT NULL,
    `telepon` VARCHAR(20),
    `email` VARCHAR(100),
    `nama_pengelola` VARCHAR(100) NOT NULL,
    `jabatan_pengelola` VARCHAR(50),
    `logo` VARCHAR(255),
    `ttd` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABEL: whatsapp_config
-- Deskripsi: Menyimpan konfigurasi WhatsApp Gateway API
-- ============================================================================
CREATE TABLE IF NOT EXISTS `whatsapp_config` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `api_key` VARCHAR(255) NOT NULL,
    `api_url` VARCHAR(255) NOT NULL,
    `nomor_pengirim` VARCHAR(20) NOT NULL,
    `status` TINYINT(1) DEFAULT 1 COMMENT '1=Aktif, 0=Nonaktif',
    `created_at` DATETIME DEFAULT NULL,
    `updated_at` DATETIME DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- TABEL: whatsapp_log
-- Deskripsi: Menyimpan riwayat pengiriman pesan WhatsApp
-- ============================================================================
CREATE TABLE IF NOT EXISTS `whatsapp_log` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `nomor_tujuan` VARCHAR(20) NOT NULL,
    `pesan` TEXT NOT NULL,
    `status` ENUM('success','failed') NOT NULL,
    `response` TEXT DEFAULT NULL,
    `created_at` DATETIME DEFAULT NULL,
    INDEX `idx_status` (`status`),
    INDEX `idx_created` (`created_at`),
    INDEX `idx_nomor_tujuan` (`nomor_tujuan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================================
-- DATA SAMPLE: paket_internet
-- ============================================================================
INSERT INTO `paket_internet` (`nama_paket`, `kecepatan_bandwidth`, `harga`, `keterangan`) VALUES
('Paket Basic', '10 Mbps', 199000.00, 'Paket internet untuk kebutuhan browsing ringan'),
('Paket Silver', '20 Mbps', 299000.00, 'Paket internet untuk streaming dan browsing'),
('Paket Gold', '50 Mbps', 399000.00, 'Paket internet untuk gaming dan streaming HD'),
('Paket Platinum', '100 Mbps', 599000.00, 'Paket internet untuk kebutuhan profesional');

-- ============================================================================
-- DATA SAMPLE: pelanggan
-- ============================================================================
INSERT INTO `pelanggan` (`nomor_internet`, `nama_pelanggan`, `alamat`, `nomor_hp`, `paket_id`) VALUES
('INT001', 'John Doe', 'Jl. Merdeka No. 123, Jakarta', '081234567890', 2),
('INT002', 'Jane Smith', 'Jl. Sudirman No. 456, Bandung', '082345678901', 3),
('INT003', 'Ahmad Rizki', 'Jl. Gatot Subroto No. 789, Surabaya', '083456789012', 1),
('INT004', 'Siti Nurhaliza', 'Jl. Diponegoro No. 321, Yogyakarta', '084567890123', 4);

-- ============================================================================
-- DATA SAMPLE: tagihan
-- ============================================================================
INSERT INTO `tagihan` (`nomor_internet`, `nama_pelanggan`, `periode`, `jumlah_tagihan`, `status_pembayaran`, `tanggal_pembayaran`) VALUES
('INT001', 'John Doe', '2025-10-01', 299000.00, 1, '2025-10-05'),
('INT002', 'Jane Smith', '2025-10-01', 399000.00, 0, NULL),
('INT003', 'Ahmad Rizki', '2025-10-01', 199000.00, 1, '2025-10-03'),
('INT004', 'Siti Nurhaliza', '2025-10-01', 599000.00, 0, NULL),
('INT001', 'John Doe', '2025-09-01', 299000.00, 1, '2025-09-05'),
('INT002', 'Jane Smith', '2025-09-01', 399000.00, 1, '2025-09-10');

-- ============================================================================
-- DATA SAMPLE: admin
-- Username: admin | Password: admin123
-- ============================================================================
INSERT INTO `admin` (`username`, `password`, `nama_lengkap`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- ============================================================================
-- DATA SAMPLE: perusahaan
-- ============================================================================
INSERT INTO `perusahaan` (`nama_perusahaan`, `alamat`, `telepon`, `email`, `nama_pengelola`, `jabatan_pengelola`) VALUES 
('PT. Internet Provider Indonesia', 'Jl. Merdeka No. 123, Jakarta Pusat', '021-12345678', 'info@internetprovider.id', 'Budi Santoso', 'Direktur Utama');

-- ============================================================================
-- DATA SAMPLE: whatsapp_config (Opsional - Konfigurasi Awal)
-- ============================================================================
INSERT INTO `whatsapp_config` (`api_key`, `api_url`, `nomor_pengirim`, `status`, `created_at`, `updated_at`) VALUES 
('YOUR_API_KEY_HERE', 'https://api.fonnte.com/send', '628123456789', 1, NOW(), NOW());

-- ============================================================================
-- SELESAI
-- Database db_tagihan berhasil dibuat dengan 7 tabel dan data sample
-- ============================================================================