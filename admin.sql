-- Insert admin default (username: admin, password: admin123)
-- Catatan: Jalankan file generate_password.php untuk mendapatkan hash password baru
-- Atau gunakan query di bawah ini, lalu update password melalui phpMyAdmin

INSERT INTO admin (username, password, nama_lengkap) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator');

-- Password default: admin123
-- Untuk keamanan, segera ubah password setelah login pertama kali