-- Tabel perusahaan untuk menyimpan data perusahaan
CREATE TABLE IF NOT EXISTS perusahaan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_perusahaan VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    telepon VARCHAR(20),
    email VARCHAR(100),
    nama_pengelola VARCHAR(100) NOT NULL,
    jabatan_pengelola VARCHAR(50),
    logo VARCHAR(255),
    ttd VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert data default perusahaan
INSERT INTO perusahaan (nama_perusahaan, alamat, telepon, email, nama_pengelola, jabatan_pengelola) 
VALUES ('PT. Internet Provider Indonesia', 'Jl. Merdeka No. 123, Jakarta Pusat', '021-12345678', 'info@internetprovider.id', 'Budi Santoso', 'Direktur Utama');