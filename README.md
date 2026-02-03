# 🐄 SISTEM MANAJEMEN PETERNAKAN
### Sistem Lengkap untuk Mengelola Peternakan Multi-Jenis

---

## 📋 FITUR LENGKAP

### ✅ 8 Modul Utama:

1. **Dashboard Real-time** 
   - Statistik ternak aktif, sakit, dan produksi
   - Laporan keuangan (penjualan, pengeluaran, laba/rugi)
   - Alert stok pakan menipis
   - Grafik ternak per jenis

2. **Login & Profile Petugas**
   - Sistem autentikasi aman
   - Manajemen profile petugas
   - Ubah password
   - Role-based access (Admin/Petugas)

3. **Manajemen Data Ternak**
   - Tambah/Edit/Hapus data ternak
   - Tracking kode ternak unik
   - Status kesehatan (sehat, sakit, karantina, mati)
   - Status ternak (aktif, dijual, mati)
   - Multi-jenis: ayam, sapi, kambing, domba, bebek, dll
   - Tracking berat ternak

4. **Kelola Pakan & Stok**
   - Manajemen jenis pakan
   - Tracking stok real-time
   - Alert stok di bawah minimal
   - Harga per satuan
   - Multiple satuan (kg, karung, liter, pcs)

5. **Pemberian Pakan**
   - Pencatatan pemberian pakan
   - Auto update stok pakan
   - Tracking per ternak
   - Histori pemberian

6. **Kesehatan Ternak**
   - Pencatatan pemeriksaan kesehatan
   - Diagnosis dan pengobatan
   - Tracking biaya kesehatan
   - Update status kesehatan otomatis

7. **Produksi**
   - Pencatatan produksi (telur, susu, daging, dll)
   - Klasifikasi kualitas (A, B, C)
   - Tracking per ternak
   - Laporan produksi

8. **Penjualan**
   - Penjualan ternak
   - Penjualan produksi
   - Multiple metode pembayaran
   - Tracking pembeli

9. **Pengeluaran**
   - Kategori lengkap (pakan, kesehatan, operasional, gaji)
   - Upload bukti pembayaran
   - Tracking per kategori

10. **Laporan Keuangan & Analisis**
    - Laporan laba/rugi
    - Laporan per periode
    - **Cetak laporan PDF/Print**
    - Export data
    - Analisis keuangan

---

## 🚀 INSTALASI

### Persyaratan Sistem:
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Apache/Nginx Web Server
- Browser modern (Chrome, Firefox, Edge)

### Langkah Instalasi:

#### 1. Persiapan Database

```bash
# Login ke MySQL
mysql -u root -p

# Atau gunakan phpMyAdmin
```

```sql
# Import database.sql yang disediakan
source database.sql;

# Atau via phpMyAdmin:
# - Buka phpMyAdmin
# - Klik "Import"
# - Pilih file database.sql
# - Klik "Go"
```

#### 2. Konfigurasi Database

Edit file `config.php`:

```php
define('DB_HOST', 'localhost');  // Host database
define('DB_USER', 'root');       // Username database
define('DB_PASS', '');           // Password database
define('DB_NAME', 'peternakan_db'); // Nama database
```

#### 3. Upload Files

**Untuk Localhost (XAMPP/WAMP/LAMP):**
```bash
# Copy semua file ke folder:
# Windows: C:/xampp/htdocs/peternakan/
# Linux: /var/www/html/peternakan/
# Mac: /Applications/XAMPP/htdocs/peternakan/
```

**Untuk Hosting:**
```bash
# Upload semua file ke folder public_html atau www
# Via FTP/File Manager
```

#### 4. Set Permissions (Linux/Mac)

```bash
chmod 755 /path/to/peternakan/
chmod 644 /path/to/peternakan/*.php
```

#### 5. Akses Sistem

```
http://localhost/peternakan/login.php
# Atau
http://yourdomain.com/login.php
```

**Login Default:**
- Username: `admin`
- Password: `password`

**⚠️ PENTING:** Segera ubah password default setelah login pertama!

---

## 📁 STRUKTUR FILE

```
peternakan/
├── config.php              # Konfigurasi database & helper functions
├── database.sql            # SQL database schema
├── login.php              # Halaman login
├── logout.php             # Logout handler
├── dashboard.php          # Dashboard utama
├── profile.php            # Profile & ubah password
├── ternak.php             # Manajemen data ternak
├── pakan.php              # Manajemen pakan
├── stok_pakan.php         # Update stok pakan
├── pemberian_pakan.php    # Pemberian pakan ke ternak
├── kesehatan.php          # Kesehatan ternak
├── produksi.php           # Produksi ternak
├── penjualan.php          # Penjualan
├── pengeluaran.php        # Pengeluaran
├── laporan.php            # Laporan & analisis
└── README.md              # Dokumentasi ini
```

---

## 🎯 CARA PENGGUNAAN

### 1. Login Pertama Kali
- Akses `login.php`
- Login dengan akun default
- Langsung diarahkan ke Dashboard

### 2. Update Profile
- Klik menu "Profile"
- Update data lengkap Anda
- Ubah password default

### 3. Setup Data Master

**a. Jenis Ternak** (sudah tersedia default):
- Ayam Kampung, Broiler, Petelur
- Sapi Limosin, Perah
- Kambing Etawa, Kacang
- Domba Garut
- Bebek Petelur, Pedaging

**b. Jenis Pakan** (sudah tersedia default):
- Konsentrat Ayam/Sapi/Kambing/Bebek
- Jagung Giling
- Dedak Padi
- Rumput Gajah
- Vitamin Ternak

### 4. Input Data Ternak
- Menu "Data Ternak" → "Tambah Ternak"
- Isi semua data (kode unik, jenis, kelamin, berat, dll)
- Klik "Simpan"

### 5. Kelola Stok Pakan
- Menu "Kelola Pakan"
- Lihat stok dan alert
- Klik "Stok" untuk update stok pakan
- Sistem akan otomatis alert jika stok menipis

### 6. Pemberian Pakan
- Menu "Pemberian Pakan"
- Pilih ternak dan jenis pakan
- Input jumlah
- **Stok otomatis berkurang**

### 7. Monitoring Kesehatan
- Menu "Kesehatan"
- Input pemeriksaan kesehatan
- Status kesehatan ternak otomatis update

### 8. Pencatatan Produksi
- Menu "Produksi"
- Catat produksi harian (telur, susu, dll)
- Tentukan kualitas produk

### 9. Penjualan
- Menu "Penjualan"
- Jual ternak atau produksi
- Input data pembeli dan harga

### 10. Pengeluaran
- Menu "Pengeluaran"
- Catat semua pengeluaran
- Kategorikan untuk analisis

### 11. Laporan & Cetak
- Menu "Laporan"
- Pilih periode
- Lihat laba/rugi
- **Klik "Cetak Laporan" untuk print/save PDF**

---

## 🔧 TROUBLESHOOTING

### Error: "Cannot connect to database"
**Solusi:**
```php
// Periksa config.php
// Pastikan MySQL running
// Cek username/password database
```

### Error: "Table doesn't exist"
**Solusi:**
```sql
-- Import ulang database.sql
-- Atau jalankan query manual dari database.sql
```

### Alert stok tidak muncul
**Solusi:**
```sql
-- Cek tabel stok_pakan
SELECT * FROM stok_pakan;
-- Pastikan ada data di jenis_pakan
```

### Laporan tidak bisa dicetak
**Solusi:**
- Pastikan browser mengizinkan pop-up
- Update browser ke versi terbaru
- Cek JavaScript tidak terblock

### Password lupa
**Solusi:**
```sql
-- Reset password via MySQL
UPDATE petugas SET password='$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username='admin';
-- Password akan kembali ke: password
```

---

## 🎨 FITUR UNGGULAN

✅ **Responsive Design** - Tampil sempurna di HP, Tablet, Desktop
✅ **Real-time Updates** - Data selalu update otomatis
✅ **Auto Stock Management** - Stok pakan update otomatis saat pemberian
✅ **Smart Alerts** - Notifikasi stok menipis & ternak sakit
✅ **Multi-User** - Support banyak petugas dengan role berbeda
✅ **Financial Reports** - Laporan keuangan lengkap dengan laba/rugi
✅ **Print Ready** - Semua laporan bisa dicetak
✅ **Easy to Use** - Interface intuitif dan mudah digunakan

---

## 📊 DATABASE SCHEMA

### Tabel Utama:

1. **petugas** - Data petugas/user
2. **jenis_ternak** - Jenis ternak (ayam, sapi, dll)
3. **ternak** - Data ternak individu
4. **jenis_pakan** - Master jenis pakan
5. **stok_pakan** - Stok pakan real-time
6. **pembelian_pakan** - History pembelian pakan
7. **pemberian_pakan** - Pemberian pakan ke ternak
8. **kesehatan_ternak** - Riwayat kesehatan
9. **produksi** - Data produksi
10. **penjualan** - Transaksi penjualan
11. **pengeluaran** - Semua pengeluaran

---

## 🔐 KEAMANAN

- Password di-hash dengan bcrypt
- Session-based authentication
- SQL Injection protection (prepared statements)
- XSS protection
- Role-based access control

---

## 🆘 SUPPORT & KONTAK

Jika ada pertanyaan atau butuh bantuan:
- 📧 Email: support@peternakan.com
- 📱 WhatsApp: +62 xxx-xxxx-xxxx
- 🌐 Website: www.peternakan.com

---

## 📝 CHANGELOG

**Version 1.0.0** (2024)
- ✅ Initial release
- ✅ 8 modul lengkap
- ✅ Responsive design
- ✅ Print laporan
- ✅ Auto stock management
- ✅ Multi-user support

---

## 📜 LICENSE

Copyright © 2024 Sistem Manajemen Peternakan
All rights reserved.

---

## 🎉 SELAMAT MENGGUNAKAN!

Sistem ini dirancang untuk mempermudah pengelolaan peternakan Anda.
Dengan fitur lengkap dan mudah digunakan, semoga usaha peternakan Anda semakin maju!

**Happy Farming! 🐄🐔🐑**

---

## ⚡ QUICK START GUIDE

```bash
# 1. Import database
mysql -u root -p peternakan_db < database.sql

# 2. Edit config.php (sesuaikan dengan database Anda)

# 3. Akses browser
http://localhost/peternakan/login.php

# 4. Login
Username: admin
Password: password

# 5. Mulai gunakan sistem!
```

---

**Developed with ❤️ for Indonesian Farmers**
