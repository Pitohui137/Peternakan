-- Database: peternakan_db
-- Sistem Manajemen Peternakan

CREATE DATABASE IF NOT EXISTS peternakan_db;
USE peternakan_db;

-- Tabel Petugas
CREATE TABLE petugas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    no_telepon VARCHAR(20),
    alamat TEXT,
    foto_profile VARCHAR(255) DEFAULT 'default.jpg',
    role ENUM('admin', 'petugas') DEFAULT 'petugas',
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Kandang/Tempat Ternak
CREATE TABLE kandang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_kandang VARCHAR(50) UNIQUE NOT NULL,
    nama_kandang VARCHAR(100) NOT NULL,
    jenis_kandang ENUM('kandang_ayam', 'kandang_sapi', 'kandang_kambing', 'kandang_domba', 'kandang_bebek', 'kandang_umum') DEFAULT 'kandang_umum',
    kapasitas INT DEFAULT 0,
    lokasi VARCHAR(255),
    ukuran VARCHAR(50),
    kondisi ENUM('baik', 'rusak_ringan', 'rusak_berat', 'renovasi') DEFAULT 'baik',
    status ENUM('aktif', 'nonaktif', 'penuh') DEFAULT 'aktif',
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Jenis Ternak
CREATE TABLE jenis_ternak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_jenis VARCHAR(50) NOT NULL,
    kategori ENUM('unggas', 'ruminansia', 'lainnya') DEFAULT 'lainnya',
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Data Ternak
CREATE TABLE ternak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_ternak VARCHAR(50) UNIQUE NOT NULL,
    jenis_ternak_id INT NOT NULL,
    jenis_kelamin ENUM('jantan', 'betina') NOT NULL,
    tanggal_lahir DATE,
    berat_awal DECIMAL(10,2),
    berat_sekarang DECIMAL(10,2),
    status_kesehatan ENUM('sehat', 'sakit', 'karantina', 'mati') DEFAULT 'sehat',
    status_ternak ENUM('aktif', 'dijual', 'mati') DEFAULT 'aktif',
    harga_beli DECIMAL(15,2),
    tanggal_masuk DATE NOT NULL,
    kandang VARCHAR(50),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (jenis_ternak_id) REFERENCES jenis_ternak(id)
);

-- Tabel Jenis Pakan
CREATE TABLE jenis_pakan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pakan VARCHAR(100) NOT NULL,
    satuan ENUM('kg', 'karung', 'liter', 'pcs') DEFAULT 'kg',
    stok_minimal INT DEFAULT 10,
    harga_per_satuan DECIMAL(15,2),
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Stok Pakan
CREATE TABLE stok_pakan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_pakan_id INT NOT NULL,
    jumlah DECIMAL(10,2) DEFAULT 0,
    tanggal_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (jenis_pakan_id) REFERENCES jenis_pakan(id)
);

-- Tabel Pembelian Pakan
CREATE TABLE pembelian_pakan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_pakan_id INT NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    total_harga DECIMAL(15,2) NOT NULL,
    supplier VARCHAR(100),
    tanggal_beli DATE NOT NULL,
    petugas_id INT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (jenis_pakan_id) REFERENCES jenis_pakan(id),
    FOREIGN KEY (petugas_id) REFERENCES petugas(id)
);

-- Tabel Pemberian Pakan
CREATE TABLE pemberian_pakan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ternak_id INT NOT NULL,
    jenis_pakan_id INT NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    tanggal_pemberian DATETIME NOT NULL,
    petugas_id INT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ternak_id) REFERENCES ternak(id),
    FOREIGN KEY (jenis_pakan_id) REFERENCES jenis_pakan(id),
    FOREIGN KEY (petugas_id) REFERENCES petugas(id)
);

-- Tabel Kesehatan Ternak
CREATE TABLE kesehatan_ternak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ternak_id INT NOT NULL,
    tanggal_pemeriksaan DATETIME NOT NULL,
    diagnosis TEXT,
    pengobatan TEXT,
    biaya DECIMAL(15,2) DEFAULT 0,
    status_kesehatan ENUM('sehat', 'sakit', 'karantina', 'sembuh', 'mati') NOT NULL,
    petugas_id INT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ternak_id) REFERENCES ternak(id),
    FOREIGN KEY (petugas_id) REFERENCES petugas(id)
);

-- Tabel Produksi
CREATE TABLE produksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ternak_id INT NOT NULL,
    jenis_produksi ENUM('telur', 'susu', 'daging', 'lainnya') NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    satuan VARCHAR(20) NOT NULL,
    tanggal_produksi DATE NOT NULL,
    kualitas ENUM('A', 'B', 'C') DEFAULT 'A',
    petugas_id INT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ternak_id) REFERENCES ternak(id),
    FOREIGN KEY (petugas_id) REFERENCES petugas(id)
);

-- Tabel Penjualan
CREATE TABLE penjualan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_penjualan ENUM('ternak', 'produksi') NOT NULL,
    referensi_id INT NOT NULL, -- ID ternak atau produksi
    pembeli VARCHAR(100) NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    harga_satuan DECIMAL(15,2) NOT NULL,
    total_harga DECIMAL(15,2) NOT NULL,
    tanggal_jual DATE NOT NULL,
    metode_pembayaran ENUM('tunai', 'transfer', 'kredit') DEFAULT 'tunai',
    petugas_id INT,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (petugas_id) REFERENCES petugas(id)
);

-- Tabel Pengeluaran
CREATE TABLE pengeluaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori ENUM('pakan', 'kesehatan', 'operasional', 'gaji', 'lainnya') NOT NULL,
    deskripsi TEXT NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    tanggal_pengeluaran DATE NOT NULL,
    petugas_id INT,
    bukti_pembayaran VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (petugas_id) REFERENCES petugas(id)
);

-- Insert data default
INSERT INTO petugas (username, password, nama_lengkap, email, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin@peternakan.com', 'admin'),
('petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petugas Kandang', 'petugas@peternakan.com', 'petugas');
-- Password default: password

INSERT INTO jenis_ternak (nama_jenis, kategori, deskripsi) VALUES
('Ayam Kampung', 'unggas', 'Ayam lokal Indonesia'),
('Ayam Broiler', 'unggas', 'Ayam pedaging'),
('Ayam Petelur', 'unggas', 'Ayam penghasil telur'),
('Sapi Limosin', 'ruminansia', 'Sapi potong'),
('Sapi Perah', 'ruminansia', 'Sapi penghasil susu'),
('Kambing Etawa', 'ruminansia', 'Kambing perah'),
('Kambing Kacang', 'ruminansia', 'Kambing lokal'),
('Domba Garut', 'ruminansia', 'Domba lokal'),
('Bebek Petelur', 'unggas', 'Bebek penghasil telur'),
('Bebek Pedaging', 'unggas', 'Bebek pedaging');

INSERT INTO jenis_pakan (nama_pakan, satuan, stok_minimal, harga_per_satuan, deskripsi) VALUES
('Konsentrat Ayam', 'karung', 20, 250000, 'Pakan konsentrat untuk ayam'),
('Jagung Giling', 'karung', 30, 180000, 'Jagung halus untuk pakan'),
('Dedak Padi', 'karung', 25, 120000, 'Dedak halus'),
('Pakan Sapi Komplit', 'karung', 50, 300000, 'Pakan lengkap sapi'),
('Rumput Gajah', 'kg', 100, 500, 'Rumput segar untuk ternak'),
('Konsentrat Kambing', 'karung', 15, 280000, 'Pakan konsentrat kambing'),
('Vitamin Ternak', 'pcs', 10, 50000, 'Suplemen vitamin'),
('Konsentrat Bebek', 'karung', 20, 240000, 'Pakan konsentrat bebek');

-- Initialize stock for each pakan
INSERT INTO stok_pakan (jenis_pakan_id, jumlah)
SELECT id, 0 FROM jenis_pakan;

-- Insert default kandang
INSERT INTO kandang (kode_kandang, nama_kandang, jenis_kandang, kapasitas, lokasi, ukuran, kondisi, status, keterangan) VALUES
('KA-001', 'Kandang Ayam Petelur 1', 'kandang_ayam', 500, 'Blok A', '10x20 meter', 'baik', 'aktif', 'Kandang battery untuk ayam petelur'),
('KA-002', 'Kandang Ayam Broiler 1', 'kandang_ayam', 300, 'Blok A', '8x15 meter', 'baik', 'aktif', 'Kandang postal untuk ayam pedaging'),
('KS-001', 'Kandang Sapi Potong 1', 'kandang_sapi', 20, 'Blok B', '15x25 meter', 'baik', 'aktif', 'Kandang individu sapi potong'),
('KS-002', 'Kandang Sapi Perah 1', 'kandang_sapi', 15, 'Blok B', '12x20 meter', 'baik', 'aktif', 'Kandang sapi perah dengan milking parlor'),
('KK-001', 'Kandang Kambing 1', 'kandang_kambing', 40, 'Blok C', '10x12 meter', 'baik', 'aktif', 'Kandang panggung untuk kambing'),
('KD-001', 'Kandang Domba 1', 'kandang_domba', 50, 'Blok C', '12x15 meter', 'baik', 'aktif', 'Kandang kolektif untuk domba'),
('KB-001', 'Kandang Bebek 1', 'kandang_bebek', 200, 'Blok D', '8x12 meter', 'baik', 'aktif', 'Kandang bebek dengan kolam'),
('KU-001', 'Kandang Isolasi', 'kandang_umum', 10, 'Blok E', '5x8 meter', 'baik', 'aktif', 'Kandang untuk hewan sakit/karantina');
