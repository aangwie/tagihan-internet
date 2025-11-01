-- SQL untuk tabel WhatsApp Gateway
-- Jalankan SQL ini di database db_tagihan

-- Tabel konfigurasi WhatsApp Gateway
CREATE TABLE IF NOT EXISTS `whatsapp_config` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `api_key` varchar(255) NOT NULL,
  `api_url` varchar(255) NOT NULL,
  `nomor_pengirim` varchar(20) NOT NULL,
  `status` tinyint(1) DEFAULT 1 COMMENT '1=Aktif, 0=Nonaktif',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel log riwayat pengiriman WhatsApp
CREATE TABLE IF NOT EXISTS `whatsapp_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomor_tujuan` varchar(20) NOT NULL,
  `pesan` text NOT NULL,
  `status` enum('success','failed') NOT NULL,
  `response` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`),
  KEY `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample config (opsional)
INSERT INTO `whatsapp_config` (`api_key`, `api_url`, `nomor_pengirim`, `status`, `created_at`, `updated_at`) 
VALUES ('YOUR_API_KEY_HERE', 'https://api.whatsapp.com/send', '628123456789', 1, NOW(), NOW());
