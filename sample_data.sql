-- ========================================
-- SAMPLE DATA LENGKAP
-- Sistem Manajemen Peternakan
-- ========================================

USE peternakan_db;

-- ========================================
-- 1. DATA TERNAK (50 ternak)
-- ========================================

INSERT INTO ternak (kode_ternak, jenis_ternak_id, jenis_kelamin, tanggal_lahir, berat_awal, berat_sekarang, status_kesehatan, status_ternak, harga_beli, tanggal_masuk, kandang, keterangan) VALUES
-- Ayam Kampung (10 ekor)
('AK-001', 1, 'betina', '2024-01-15', 0.8, 1.2, 'sehat', 'aktif', 50000, '2024-02-01', 'KA-001', 'Ayam kampung produktif'),
('AK-002', 1, 'betina', '2024-01-20', 0.9, 1.3, 'sehat', 'aktif', 50000, '2024-02-01', 'KA-001', 'Ayam kampung produktif'),
('AK-003', 1, 'jantan', '2024-01-10', 1.2, 1.8, 'sehat', 'aktif', 75000, '2024-02-01', 'KA-001', 'Pejantan unggul'),
('AK-004', 1, 'betina', '2024-01-25', 0.85, 1.25, 'sehat', 'aktif', 50000, '2024-02-05', 'KA-001', 'Ayam kampung produktif'),
('AK-005', 1, 'betina', '2024-02-01', 0.7, 1.1, 'sehat', 'aktif', 50000, '2024-02-15', 'KA-001', 'Ayam kampung muda'),
('AK-006', 1, 'betina', '2024-01-18', 0.9, 1.3, 'sakit', 'aktif', 50000, '2024-02-01', 'KU-001', 'Isolasi - flu burung ringan'),
('AK-007', 1, 'betina', '2024-01-22', 0.8, 1.2, 'sehat', 'aktif', 50000, '2024-02-08', 'KA-001', 'Ayam kampung produktif'),
('AK-008', 1, 'jantan', '2024-01-12', 1.1, 1.7, 'sehat', 'aktif', 75000, '2024-02-01', 'KA-001', 'Pejantan cadangan'),
('AK-009', 1, 'betina', '2024-02-05', 0.75, 1.05, 'sehat', 'aktif', 50000, '2024-02-20', 'KA-001', 'Ayam kampung muda'),
('AK-010', 1, 'betina', '2024-01-28', 0.82, 1.22, 'sehat', 'aktif', 50000, '2024-02-10', 'KA-001', 'Ayam kampung produktif'),

-- Ayam Broiler (10 ekor)
('AB-001', 2, 'jantan', '2025-12-01', 0.05, 2.1, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler siap panen'),
('AB-002', 2, 'betina', '2025-12-01', 0.05, 1.9, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler siap panen'),
('AB-003', 2, 'jantan', '2025-12-01', 0.05, 2.2, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler grade A'),
('AB-004', 2, 'betina', '2025-12-01', 0.05, 1.95, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler siap panen'),
('AB-005', 2, 'jantan', '2025-12-01', 0.05, 2.15, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler siap panen'),
('AB-006', 2, 'betina', '2025-12-01', 0.05, 1.85, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler normal'),
('AB-007', 2, 'jantan', '2025-12-01', 0.05, 2.0, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler siap panen'),
('AB-008', 2, 'betina', '2025-12-01', 0.05, 1.88, 'sehat', 'dijual', 8000, '2025-12-05', 'KA-002', 'Sudah dijual 25 Jan 2026'),
('AB-009', 2, 'jantan', '2025-12-01', 0.05, 2.18, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler grade A'),
('AB-010', 2, 'betina', '2025-12-01', 0.05, 1.92, 'sehat', 'aktif', 8000, '2025-12-05', 'KA-002', 'Broiler siap panen'),

-- Ayam Petelur (10 ekor)
('AP-001', 3, 'betina', '2024-06-15', 0.05, 1.5, 'sehat', 'aktif', 25000, '2024-10-01', 'KA-001', 'Petelur produktif'),
('AP-002', 3, 'betina', '2024-06-15', 0.05, 1.48, 'sehat', 'aktif', 25000, '2024-10-01', 'KA-001', 'Petelur produktif'),
('AP-003', 3, 'betina', '2024-06-20', 0.05, 1.52, 'sehat', 'aktif', 25000, '2024-10-05', 'KA-001', 'Petelur grade A'),
('AP-004', 3, 'betina', '2024-06-18', 0.05, 1.49, 'sehat', 'aktif', 25000, '2024-10-03', 'KA-001', 'Petelur produktif'),
('AP-005', 3, 'betina', '2024-06-22', 0.05, 1.51, 'sehat', 'aktif', 25000, '2024-10-07', 'KA-001', 'Petelur produktif'),
('AP-006', 3, 'betina', '2024-06-17', 0.05, 1.47, 'sehat', 'aktif', 25000, '2024-10-02', 'KA-001', 'Petelur normal'),
('AP-007', 3, 'betina', '2024-06-19', 0.05, 1.5, 'sakit', 'aktif', 25000, '2024-10-04', 'KU-001', 'Isolasi - produksi turun'),
('AP-008', 3, 'betina', '2024-06-21', 0.05, 1.53, 'sehat', 'aktif', 25000, '2024-10-06', 'KA-001', 'Petelur grade A'),
('AP-009', 3, 'betina', '2024-06-16', 0.05, 1.48, 'sehat', 'aktif', 25000, '2024-10-01', 'KA-001', 'Petelur produktif'),
('AP-010', 3, 'betina', '2024-06-23', 0.05, 1.49, 'sehat', 'aktif', 25000, '2024-10-08', 'KA-001', 'Petelur produktif'),

-- Sapi Limosin (5 ekor)
('SL-001', 4, 'jantan', '2023-03-15', 150, 380, 'sehat', 'aktif', 15000000, '2023-06-01', 'KS-001', 'Sapi potong unggul'),
('SL-002', 4, 'betina', '2023-04-10', 140, 350, 'sehat', 'aktif', 14000000, '2023-06-15', 'KS-001', 'Sapi potong produktif'),
('SL-003', 4, 'jantan', '2023-03-20', 155, 390, 'sehat', 'aktif', 15500000, '2023-06-05', 'KS-001', 'Sapi potong grade A'),
('SL-004', 4, 'betina', '2023-04-05', 145, 360, 'sehat', 'aktif', 14500000, '2023-06-10', 'KS-001', 'Sapi potong produktif'),
('SL-005', 4, 'jantan', '2023-03-25', 152, 385, 'sehat', 'dijual', 15200000, '2023-06-08', 'KS-001', 'Sudah dijual 20 Jan 2026'),

-- Sapi Perah (5 ekor)
('SP-001', 5, 'betina', '2022-05-10', 180, 450, 'sehat', 'aktif', 20000000, '2023-01-15', 'KS-002', 'Sapi perah produktif - 15L/hari'),
('SP-002', 5, 'betina', '2022-06-15', 175, 440, 'sehat', 'aktif', 19000000, '2023-02-01', 'KS-002', 'Sapi perah produktif - 14L/hari'),
('SP-003', 5, 'betina', '2022-05-20', 182, 455, 'sehat', 'aktif', 21000000, '2023-01-20', 'KS-002', 'Sapi perah grade A - 16L/hari'),
('SP-004', 5, 'betina', '2022-06-05', 178, 445, 'sehat', 'aktif', 19500000, '2023-01-25', 'KS-002', 'Sapi perah produktif - 14.5L/hari'),
('SP-005', 5, 'betina', '2022-05-25', 180, 448, 'karantina', 'aktif', 20000000, '2023-01-28', 'KU-001', 'Mastitis - dalam perawatan'),

-- Kambing Etawa (5 ekor)
('KE-001', 6, 'betina', '2023-08-10', 25, 45, 'sehat', 'aktif', 3500000, '2024-01-15', 'KK-001', 'Kambing perah produktif - 2L/hari'),
('KE-002', 6, 'betina', '2023-08-15', 24, 43, 'sehat', 'aktif', 3200000, '2024-01-20', 'KK-001', 'Kambing perah produktif - 1.8L/hari'),
('KE-003', 6, 'jantan', '2023-08-05', 28, 52, 'sehat', 'aktif', 4500000, '2024-01-10', 'KK-001', 'Pejantan unggul'),
('KE-004', 6, 'betina', '2023-08-20', 23, 42, 'sehat', 'aktif', 3000000, '2024-01-25', 'KK-001', 'Kambing perah muda - 1.5L/hari'),
('KE-005', 6, 'betina', '2023-08-12', 25, 44, 'sehat', 'aktif', 3400000, '2024-01-18', 'KK-001', 'Kambing perah produktif - 1.9L/hari'),

-- Bebek Petelur (5 ekor)
('BE-001', 9, 'betina', '2024-05-10', 0.05, 1.8, 'sehat', 'aktif', 35000, '2024-09-01', 'KB-001', 'Bebek petelur produktif'),
('BE-002', 9, 'betina', '2024-05-12', 0.05, 1.75, 'sehat', 'aktif', 35000, '2024-09-03', 'KB-001', 'Bebek petelur produktif'),
('BE-003', 9, 'betina', '2024-05-15', 0.05, 1.82, 'sehat', 'aktif', 35000, '2024-09-05', 'KB-001', 'Bebek petelur grade A'),
('BE-004', 9, 'betina', '2024-05-08', 0.05, 1.78, 'sehat', 'aktif', 35000, '2024-08-30', 'KB-001', 'Bebek petelur produktif'),
('BE-005', 9, 'betina', '2024-05-18', 0.05, 1.76, 'sehat', 'aktif', 35000, '2024-09-08', 'KB-001', 'Bebek petelur produktif');

-- ========================================
-- 2. PEMBELIAN PAKAN (20 transaksi)
-- ========================================

INSERT INTO pembelian_pakan (jenis_pakan_id, jumlah, harga_satuan, total_harga, supplier, tanggal_beli, petugas_id, keterangan) VALUES
(1, 50, 250000, 12500000, 'PT Pakan Jaya', '2025-12-15', 1, 'Stok konsentrat ayam bulan Desember'),
(2, 100, 180000, 18000000, 'CV Jagung Makmur', '2025-12-15', 1, 'Stok jagung giling'),
(3, 80, 120000, 9600000, 'Toko Pakan Sejahtera', '2025-12-18', 2, 'Stok dedak padi'),
(4, 60, 300000, 18000000, 'PT Nutrisi Sapi', '2025-12-20', 1, 'Pakan sapi komplit'),
(5, 500, 500, 250000, 'Petani Rumput Lokal', '2025-12-22', 2, 'Rumput gajah segar 500kg'),
(6, 30, 280000, 8400000, 'PT Pakan Ternak', '2025-12-25', 1, 'Konsentrat kambing'),
(7, 50, 50000, 2500000, 'Apotek Hewan Sehat', '2025-12-28', 2, 'Vitamin ternak berbagai jenis'),
(8, 40, 240000, 9600000, 'CV Bebek Sukses', '2026-01-02', 1, 'Konsentrat bebek petelur'),
(1, 30, 250000, 7500000, 'PT Pakan Jaya', '2026-01-05', 2, 'Tambah stok konsentrat ayam'),
(2, 50, 180000, 9000000, 'CV Jagung Makmur', '2026-01-08', 1, 'Tambah stok jagung'),
(3, 40, 120000, 4800000, 'Toko Pakan Sejahtera', '2026-01-10', 2, 'Tambah dedak padi'),
(4, 40, 300000, 12000000, 'PT Nutrisi Sapi', '2026-01-12', 1, 'Tambah pakan sapi'),
(5, 300, 500, 150000, 'Petani Rumput Lokal', '2026-01-15', 2, 'Rumput gajah 300kg'),
(6, 20, 280000, 5600000, 'PT Pakan Ternak', '2026-01-18', 1, 'Tambah konsentrat kambing'),
(1, 25, 250000, 6250000, 'PT Pakan Jaya', '2026-01-20', 2, 'Stok konsentrat ayam'),
(2, 30, 180000, 5400000, 'CV Jagung Makmur', '2026-01-22', 1, 'Jagung giling'),
(8, 25, 240000, 6000000, 'CV Bebek Sukses', '2026-01-25', 2, 'Konsentrat bebek'),
(5, 250, 500, 125000, 'Petani Rumput Lokal', '2026-01-27', 1, 'Rumput segar'),
(7, 30, 50000, 1500000, 'Apotek Hewan Sehat', '2026-01-28', 2, 'Vitamin & suplemen'),
(4, 30, 300000, 9000000, 'PT Nutrisi Sapi', '2026-01-30', 1, 'Pakan sapi');

-- Update stok pakan berdasarkan pembelian
UPDATE stok_pakan SET jumlah = 135 WHERE jenis_pakan_id = 1; -- Konsentrat Ayam
UPDATE stok_pakan SET jumlah = 180 WHERE jenis_pakan_id = 2; -- Jagung Giling
UPDATE stok_pakan SET jumlah = 120 WHERE jenis_pakan_id = 3; -- Dedak Padi
UPDATE stok_pakan SET jumlah = 130 WHERE jenis_pakan_id = 4; -- Pakan Sapi
UPDATE stok_pakan SET jumlah = 1050 WHERE jenis_pakan_id = 5; -- Rumput Gajah
UPDATE stok_pakan SET jumlah = 50 WHERE jenis_pakan_id = 6; -- Konsentrat Kambing
UPDATE stok_pakan SET jumlah = 80 WHERE jenis_pakan_id = 7; -- Vitamin
UPDATE stok_pakan SET jumlah = 65 WHERE jenis_pakan_id = 8; -- Konsentrat Bebek

-- ========================================
-- 3. PEMBERIAN PAKAN (30 transaksi)
-- ========================================

INSERT INTO pemberian_pakan (ternak_id, jenis_pakan_id, jumlah, tanggal_pemberian, petugas_id, keterangan) VALUES
-- Pemberian pakan Januari 2026
(1, 1, 0.5, '2026-01-15 07:00:00', 2, 'Pakan pagi ayam kampung'),
(2, 1, 0.5, '2026-01-15 07:00:00', 2, 'Pakan pagi ayam kampung'),
(11, 1, 2, '2026-01-15 08:00:00', 2, 'Pakan broiler pagi'),
(12, 1, 2, '2026-01-15 08:00:00', 2, 'Pakan broiler pagi'),
(21, 1, 1, '2026-01-15 07:30:00', 2, 'Pakan petelur pagi'),
(22, 1, 1, '2026-01-15 07:30:00', 2, 'Pakan petelur pagi'),
(31, 4, 10, '2026-01-15 09:00:00', 1, 'Pakan sapi pagi'),
(32, 5, 25, '2026-01-15 09:30:00', 1, 'Rumput sapi pagi'),
(36, 4, 10, '2026-01-15 09:00:00', 1, 'Pakan sapi perah'),
(37, 5, 25, '2026-01-15 09:30:00', 1, 'Rumput sapi perah'),
(41, 6, 2, '2026-01-15 10:00:00', 2, 'Pakan kambing pagi'),
(42, 6, 2, '2026-01-15 10:00:00', 2, 'Pakan kambing pagi'),
(46, 8, 1.5, '2026-01-15 11:00:00', 2, 'Pakan bebek pagi'),
(47, 8, 1.5, '2026-01-15 11:00:00', 2, 'Pakan bebek pagi'),
-- Hari kedua
(1, 1, 0.5, '2026-01-20 07:00:00', 2, 'Pakan pagi'),
(2, 1, 0.5, '2026-01-20 07:00:00', 2, 'Pakan pagi'),
(11, 1, 2, '2026-01-20 08:00:00', 2, 'Pakan broiler'),
(21, 1, 1, '2026-01-20 07:30:00', 2, 'Pakan petelur'),
(31, 4, 10, '2026-01-20 09:00:00', 1, 'Pakan sapi'),
(32, 5, 25, '2026-01-20 09:30:00', 1, 'Rumput sapi'),
-- Hari ketiga
(1, 1, 0.5, '2026-01-25 07:00:00', 2, 'Pakan pagi'),
(11, 1, 2, '2026-01-25 08:00:00', 2, 'Pakan broiler'),
(21, 1, 1, '2026-01-25 07:30:00', 2, 'Pakan petelur'),
(31, 4, 10, '2026-01-25 09:00:00', 1, 'Pakan sapi'),
(36, 4, 10, '2026-01-25 09:00:00', 1, 'Pakan sapi perah'),
(41, 6, 2, '2026-01-25 10:00:00', 2, 'Pakan kambing'),
(46, 8, 1.5, '2026-01-25 11:00:00', 2, 'Pakan bebek'),
-- Hari keempat
(1, 1, 0.5, '2026-01-30 07:00:00', 2, 'Pakan pagi'),
(11, 1, 2, '2026-01-30 08:00:00', 2, 'Pakan broiler'),
(21, 1, 1, '2026-01-30 07:30:00', 2, 'Pakan petelur');

-- Update stok setelah pemberian (kurangi stok)
UPDATE stok_pakan SET jumlah = jumlah - 25 WHERE jenis_pakan_id = 1; -- Konsentrat Ayam
UPDATE stok_pakan SET jumlah = jumlah - 40 WHERE jenis_pakan_id = 4; -- Pakan Sapi
UPDATE stok_pakan SET jumlah = jumlah - 100 WHERE jenis_pakan_id = 5; -- Rumput
UPDATE stok_pakan SET jumlah = jumlah - 8 WHERE jenis_pakan_id = 6; -- Konsentrat Kambing
UPDATE stok_pakan SET jumlah = jumlah - 6 WHERE jenis_pakan_id = 8; -- Konsentrat Bebek

-- ========================================
-- 4. KESEHATAN TERNAK (15 kasus)
-- ========================================

INSERT INTO kesehatan_ternak (ternak_id, tanggal_pemeriksaan, diagnosis, pengobatan, biaya, status_kesehatan, petugas_id, keterangan) VALUES
(6, '2026-01-10 10:00:00', 'Flu burung ringan (IB)', 'Antibiotik + vitamin + isolasi', 150000, 'karantina', 1, 'Ternak diisolasi di kandang KU-001'),
(6, '2026-01-20 10:00:00', 'Kondisi membaik', 'Lanjut vitamin + monitoring', 75000, 'sembuh', 1, 'Sudah sembuh, siap kembali kandang utama'),
(27, '2026-01-12 11:00:00', 'Penurunan produksi telur', 'Vitamin E + perbaikan nutrisi', 100000, 'sakit', 2, 'Produksi turun dari 1 butir jadi 0'),
(27, '2026-01-25 11:00:00', 'Produksi normal kembali', 'Vitamin + pakan bernutrisi', 50000, 'sehat', 2, 'Produksi telur kembali normal'),
(40, '2026-01-08 14:00:00', 'Mastitis (radang ambing)', 'Antibiotik intramammary + anti inflamasi', 500000, 'karantina', 1, 'Sapi perah isolasi, produksi susu dihentikan sementara'),
(35, '2026-01-15 09:00:00', 'Cacingan', 'Obat cacing (Albendazole)', 80000, 'sehat', 2, 'Pencegahan cacingan rutin'),
(33, '2026-01-15 09:30:00', 'Cacingan', 'Obat cacing (Albendazole)', 80000, 'sehat', 2, 'Pencegahan cacingan rutin'),
(11, '2026-01-18 08:00:00', 'CRD (Chronic Respiratory Disease)', 'Antibiotik + multivitamin', 120000, 'sembuh', 1, 'Sudah sembuh setelah 5 hari pengobatan'),
(42, '2026-01-22 15:00:00', 'Scabies (kudis)', 'Ivermectin + sulfur ointment', 150000, 'sehat', 2, 'Pengobatan scabies berhasil'),
(21, '2026-01-05 07:00:00', 'Vaksinasi ND (Newcastle Disease)', 'Vaksin ND + booster', 25000, 'sehat', 1, 'Vaksinasi rutin pencegahan ND'),
(22, '2026-01-05 07:00:00', 'Vaksinasi ND', 'Vaksin ND + booster', 25000, 'sehat', 1, 'Vaksinasi rutin'),
(23, '2026-01-05 07:00:00', 'Vaksinasi ND', 'Vaksin ND + booster', 25000, 'sehat', 1, 'Vaksinasi rutin'),
(31, '2026-01-28 10:00:00', 'Pemeriksaan kesehatan rutin', 'Vitamin B complex + mineral', 200000, 'sehat', 1, 'Kondisi sehat, berat naik normal'),
(36, '2026-01-28 10:30:00', 'Pemeriksaan kesehatan rutin', 'Vitamin + mineral perah', 200000, 'sehat', 1, 'Produksi susu optimal'),
(46, '2026-01-29 12:00:00', 'Diare ringan', 'Antibiotik + elektrolit', 75000, 'sehat', 2, 'Sudah sembuh setelah 2 hari');

-- ========================================
-- 5. PRODUKSI (40 transaksi)
-- ========================================

INSERT INTO produksi (ternak_id, jenis_produksi, jumlah, satuan, tanggal_produksi, kualitas, petugas_id, keterangan) VALUES
-- Produksi Telur Ayam Kampung (10 hari)
(1, 'telur', 1, 'butir', '2026-01-15', 'A', 2, 'Telur ayam kampung grade A'),
(2, 'telur', 1, 'butir', '2026-01-15', 'A', 2, 'Telur ayam kampung'),
(4, 'telur', 1, 'butir', '2026-01-15', 'B', 2, 'Telur ayam kampung'),
(1, 'telur', 1, 'butir', '2026-01-20', 'A', 2, 'Telur ayam kampung'),
(2, 'telur', 1, 'butir', '2026-01-20', 'A', 2, 'Telur ayam kampung'),
(1, 'telur', 1, 'butir', '2026-01-25', 'A', 2, 'Telur ayam kampung'),
(2, 'telur', 1, 'butir', '2026-01-25', 'A', 2, 'Telur ayam kampung'),
(4, 'telur', 1, 'butir', '2026-01-25', 'A', 2, 'Telur ayam kampung'),
(1, 'telur', 1, 'butir', '2026-01-30', 'A', 2, 'Telur ayam kampung'),
(2, 'telur', 1, 'butir', '2026-01-30', 'A', 2, 'Telur ayam kampung'),

-- Produksi Telur Ayam Petelur (10 hari)
(21, 'telur', 1, 'butir', '2026-01-15', 'A', 2, 'Telur ayam petelur'),
(22, 'telur', 1, 'butir', '2026-01-15', 'A', 2, 'Telur ayam petelur'),
(23, 'telur', 1, 'butir', '2026-01-15', 'A', 2, 'Telur ayam petelur'),
(21, 'telur', 1, 'butir', '2026-01-20', 'A', 2, 'Telur ayam petelur'),
(22, 'telur', 1, 'butir', '2026-01-20', 'A', 2, 'Telur ayam petelur'),
(23, 'telur', 1, 'butir', '2026-01-20', 'A', 2, 'Telur ayam petelur'),
(21, 'telur', 1, 'butir', '2026-01-25', 'A', 2, 'Telur ayam petelur'),
(22, 'telur', 1, 'butir', '2026-01-25', 'A', 2, 'Telur ayam petelur'),
(21, 'telur', 1, 'butir', '2026-01-30', 'A', 2, 'Telur ayam petelur'),
(22, 'telur', 1, 'butir', '2026-01-30', 'A', 2, 'Telur ayam petelur'),

-- Produksi Susu Sapi (8 hari)
(36, 'susu', 15, 'liter', '2026-01-15', 'A', 1, 'Susu sapi segar pagi'),
(37, 'susu', 14, 'liter', '2026-01-15', 'A', 1, 'Susu sapi segar pagi'),
(38, 'susu', 16, 'liter', '2026-01-15', 'A', 1, 'Susu sapi segar pagi'),
(36, 'susu', 15, 'liter', '2026-01-20', 'A', 1, 'Susu sapi segar'),
(37, 'susu', 14, 'liter', '2026-01-20', 'A', 1, 'Susu sapi segar'),
(36, 'susu', 15, 'liter', '2026-01-25', 'A', 1, 'Susu sapi segar'),
(37, 'susu', 14, 'liter', '2026-01-25', 'A', 1, 'Susu sapi segar'),
(38, 'susu', 16, 'liter', '2026-01-25', 'A', 1, 'Susu sapi segar'),

-- Produksi Susu Kambing (6 hari)
(41, 'susu', 2, 'liter', '2026-01-15', 'A', 2, 'Susu kambing segar'),
(42, 'susu', 1.8, 'liter', '2026-01-15', 'A', 2, 'Susu kambing segar'),
(41, 'susu', 2, 'liter', '2026-01-20', 'A', 2, 'Susu kambing segar'),
(42, 'susu', 1.8, 'liter', '2026-01-20', 'A', 2, 'Susu kambing segar'),
(41, 'susu', 2, 'liter', '2026-01-25', 'A', 2, 'Susu kambing segar'),
(45, 'susu', 1.9, 'liter', '2026-01-25', 'A', 2, 'Susu kambing segar'),

-- Produksi Telur Bebek (4 hari)
(46, 'telur', 1, 'butir', '2026-01-15', 'A', 2, 'Telur bebek'),
(47, 'telur', 1, 'butir', '2026-01-15', 'A', 2, 'Telur bebek'),
(46, 'telur', 1, 'butir', '2026-01-25', 'A', 2, 'Telur bebek'),
(47, 'telur', 1, 'butir', '2026-01-25', 'A', 2, 'Telur bebek');

-- ========================================
-- 6. PENJUALAN (15 transaksi)
-- ========================================

INSERT INTO penjualan (jenis_penjualan, referensi_id, pembeli, jumlah, harga_satuan, total_harga, tanggal_jual, metode_pembayaran, petugas_id, keterangan) VALUES
-- Penjualan Ternak
(18, 35, 'Pak Budi - Peternak Lokal', 1, 25000000, 25000000, '2026-01-20', 'transfer', 1, 'Penjualan sapi limosin jantan'),
(18, 18, 'Bu Siti - Pedagang Ayam', 1, 45000, 45000, '2026-01-25', 'tunai', 2, 'Penjualan ayam broiler'),

-- Penjualan Telur Ayam Kampung
('produksi', 1, 'Pasar Tradisional Sentosa', 30, 3000, 90000, '2026-01-16', 'tunai', 2, 'Telur ayam kampung 30 butir'),
('produksi', 5, 'Toko Sumber Rejeki', 50, 3000, 150000, '2026-01-22', 'tunai', 2, 'Telur ayam kampung 50 butir'),

-- Penjualan Telur Ayam Petelur
('produksi', 11, 'Pasar Induk Kramat Jati', 100, 2500, 250000, '2026-01-16', 'transfer', 2, 'Telur ayam petelur 100 butir'),
('produksi', 15, 'Toko Berkah', 150, 2500, 375000, '2026-01-23', 'tunai', 2, 'Telur ayam petelur 150 butir'),

-- Penjualan Susu Sapi
('produksi', 21, 'Koperasi Susu Makmur', 45, 8000, 360000, '2026-01-16', 'transfer', 1, 'Susu sapi segar 45 liter'),
('produksi', 24, 'Koperasi Susu Makmur', 43, 8000, 344000, '2026-01-21', 'transfer', 1, 'Susu sapi segar 43 liter'),
('produksi', 26, 'Koperasi Susu Makmur', 45, 8000, 360000, '2026-01-26', 'transfer', 1, 'Susu sapi segar 45 liter'),

-- Penjualan Susu Kambing
('produksi', 29, 'Warung Susu Sehat', 3.8, 25000, 95000, '2026-01-16', 'tunai', 2, 'Susu kambing 3.8 liter'),
('produksi', 31, 'Warung Susu Sehat', 3.8, 25000, 95000, '2026-01-21', 'tunai', 2, 'Susu kambing 3.8 liter'),

-- Penjualan Telur Bebek
('produksi', 37, 'Pasar Tradisional', 20, 3500, 70000, '2026-01-16', 'tunai', 2, 'Telur bebek 20 butir'),
('produksi', 39, 'Toko Rejeki', 30, 3500, 105000, '2026-01-26', 'tunai', 2, 'Telur bebek 30 butir'),

-- Penjualan Broiler
(18, 11, 'Rumah Makan Sederhana', 5, 55000, 275000, '2026-01-28', 'tunai', 2, '5 ekor ayam broiler hidup'),
(18, 12, 'Pak Ahmad - Pembeli Langsung', 3, 55000, 165000, '2026-01-29', 'tunai', 2, '3 ekor ayam broiler');

-- ========================================
-- 7. PENGELUARAN (20 transaksi)
-- ========================================

INSERT INTO pengeluaran (kategori, deskripsi, jumlah, tanggal_pengeluaran, petugas_id) VALUES
-- Pembelian Pakan (dari data pembelian_pakan)
('pakan', 'Pembelian konsentrat ayam 50 karung - PT Pakan Jaya', 12500000, '2025-12-15', 1),
('pakan', 'Pembelian jagung giling 100 karung - CV Jagung Makmur', 18000000, '2025-12-15', 1),
('pakan', 'Pembelian dedak padi 80 karung - Toko Pakan Sejahtera', 9600000, '2025-12-18', 2),
('pakan', 'Pembelian pakan sapi 60 karung - PT Nutrisi Sapi', 18000000, '2025-12-20', 1),
('pakan', 'Pembelian rumput gajah 500kg', 250000, '2025-12-22', 2),

-- Kesehatan (dari biaya kesehatan_ternak)
('kesehatan', 'Pengobatan flu burung - ayam AK-006', 150000, '2026-01-10', 1),
('kesehatan', 'Follow up pengobatan AK-006', 75000, '2026-01-20', 1),
('kesehatan', 'Pengobatan penurunan produksi telur - AP-007', 100000, '2026-01-12', 2),
('kesehatan', 'Pengobatan mastitis sapi SP-005', 500000, '2026-01-08', 1),
('kesehatan', 'Obat cacing untuk sapi SL-005 dan SL-003', 160000, '2026-01-15', 2),

-- Operasional
('operasional', 'Perbaikan atap kandang KA-002 yang bocor', 2500000, '2026-01-05', 1),
('operasional', 'Pembelian peralatan kandang (ember, sapu, dll)', 450000, '2026-01-07', 2),
('operasional', 'Biaya listrik dan air bulan Desember 2025', 1200000, '2026-01-10', 1),
('operasional', 'Service pompa air kandang', 350000, '2026-01-15', 2),
('operasional', 'Pembelian tempat pakan baru (20 buah)', 800000, '2026-01-18', 1),

-- Gaji
('gaji', 'Gaji petugas bulan Desember 2025 - 2 orang', 8000000, '2026-01-05', 1),
('gaji', 'Bonus akhir tahun petugas', 2000000, '2026-01-05', 1),

-- Lainnya
('lainnya', 'Biaya administrasi dan perizinan', 500000, '2026-01-12', 1),
('lainnya', 'Transportasi pengangkutan pakan', 300000, '2026-01-20', 2),
('lainnya', 'Pembelian alat tulis dan administrasi', 150000, '2026-01-25', 2);

-- ========================================
-- SUMMARY SAMPLE DATA
-- ========================================
-- Total Ternak: 50 ekor
--   - Ayam Kampung: 10
--   - Ayam Broiler: 10  
--   - Ayam Petelur: 10
--   - Sapi Limosin: 5
--   - Sapi Perah: 5
--   - Kambing Etawa: 5
--   - Bebek Petelur: 5
--
-- Total Pembelian Pakan: 20 transaksi
-- Total Pemberian Pakan: 30 transaksi
-- Total Kasus Kesehatan: 15 kasus
-- Total Produksi: 40 transaksi
-- Total Penjualan: 15 transaksi
-- Total Pengeluaran: 20 transaksi
-- ========================================

SELECT 'Sample data berhasil diimport!' as status;
