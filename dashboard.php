<?php
require_once 'config.php';
check_login();

$user = get_user_data($_SESSION['user_id']);

// Get statistics
$stats = [];

// Total ternak aktif
$result = $conn->query("SELECT COUNT(*) as total FROM ternak WHERE status_ternak = 'aktif'");
$stats['total_ternak'] = $result->fetch_assoc()['total'];

// Total ternak sakit
$result = $conn->query("SELECT COUNT(*) as total FROM ternak WHERE status_kesehatan = 'sakit' AND status_ternak = 'aktif'");
$stats['ternak_sakit'] = $result->fetch_assoc()['total'];

// Stok pakan menipis
$result = $conn->query("SELECT COUNT(*) as total FROM stok_pakan sp 
                        JOIN jenis_pakan jp ON sp.jenis_pakan_id = jp.id 
                        WHERE sp.jumlah < jp.stok_minimal");
$stats['pakan_menipis'] = $result->fetch_assoc()['total'];

// Total penjualan bulan ini
$result = $conn->query("SELECT COALESCE(SUM(total_harga), 0) as total 
                        FROM penjualan 
                        WHERE MONTH(tanggal_jual) = MONTH(CURRENT_DATE) 
                        AND YEAR(tanggal_jual) = YEAR(CURRENT_DATE)");
$stats['penjualan_bulan_ini'] = $result->fetch_assoc()['total'];

// Total pengeluaran bulan ini
$result = $conn->query("SELECT COALESCE(SUM(jumlah), 0) as total 
                        FROM pengeluaran 
                        WHERE MONTH(tanggal_pengeluaran) = MONTH(CURRENT_DATE) 
                        AND YEAR(tanggal_pengeluaran) = YEAR(CURRENT_DATE)");
$stats['pengeluaran_bulan_ini'] = $result->fetch_assoc()['total'];

// Laba rugi bulan ini
$stats['laba_rugi'] = $stats['penjualan_bulan_ini'] - $stats['pengeluaran_bulan_ini'];

// Total produksi hari ini
$result = $conn->query("SELECT COUNT(*) as total FROM produksi WHERE tanggal_produksi = CURRENT_DATE");
$stats['produksi_hari_ini'] = $result->fetch_assoc()['total'];

// Ternak per jenis
$ternak_per_jenis = $conn->query("SELECT jt.nama_jenis, COUNT(t.id) as jumlah 
                                   FROM jenis_ternak jt 
                                   LEFT JOIN ternak t ON jt.id = t.jenis_ternak_id AND t.status_ternak = 'aktif'
                                   GROUP BY jt.id, jt.nama_jenis 
                                   ORDER BY jumlah DESC LIMIT 5");

// Recent activities
$recent_activities = $conn->query("
    (SELECT 'penjualan' as tipe, pembeli as detail, total_harga as nilai, tanggal_jual as tanggal 
     FROM penjualan ORDER BY created_at DESC LIMIT 3)
    UNION ALL
    (SELECT 'kesehatan' as tipe, diagnosis as detail, biaya as nilai, tanggal_pemeriksaan as tanggal 
     FROM kesehatan_ternak ORDER BY created_at DESC LIMIT 3)
    ORDER BY tanggal DESC LIMIT 5
");

// Stok pakan alert
$stok_alert = $conn->query("SELECT jp.nama_pakan, sp.jumlah, jp.stok_minimal, jp.satuan
                            FROM stok_pakan sp 
                            JOIN jenis_pakan jp ON sp.jenis_pakan_id = jp.id 
                            WHERE sp.jumlah < jp.stok_minimal
                            ORDER BY (sp.jumlah - jp.stok_minimal) ASC
                            LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Manajemen Peternakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --sidebar-width: 250px;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            overflow-y: auto;
            transition: all 0.3s;
            z-index: 1000;
        }
        .sidebar-header {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-header i {
            font-size: 40px;
            margin-bottom: 10px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        .sidebar-menu li a {
            display: block;
            padding: 15px 25px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li a.active {
            background: rgba(255,255,255,0.2);
            border-left: 4px solid white;
        }
        .sidebar-menu li a i {
            margin-right: 10px;
            width: 20px;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 20px;
        }
        .top-navbar {
            background: white;
            padding: 15px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            margin: 15px 0 5px 0;
        }
        .stat-label {
            color: #6c757d;
            font-size: 14px;
        }
        .alert-low-stock {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
        }
        @media (max-width: 768px) {
            .sidebar {
                margin-left: calc(-1 * var(--sidebar-width));
            }
            .sidebar.active {
                margin-left: 0;
            }
            .main-content {
                margin-left: 0;
            }
            .mobile-toggle {
                display: block !important;
            }
        }
        .mobile-toggle {
            display: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-horse-head"></i>
            <h5 class="mb-0">Peternakan</h5>
            <small>Management System</small>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="ternak.php"><i class="fas fa-cow"></i> Data Ternak</a></li>
            <li><a href="kandang.php"><i class="fas fa-warehouse"></i> Kelola Kandang</a></li>
            <li><a href="pakan.php"><i class="fas fa-box"></i> Kelola Pakan</a></li>
            <li><a href="pemberian_pakan.php"><i class="fas fa-utensils"></i> Pemberian Pakan</a></li>
            <li><a href="kesehatan.php"><i class="fas fa-heartbeat"></i> Kesehatan</a></li>
            <li><a href="produksi.php"><i class="fas fa-egg"></i> Produksi</a></li>
            <li><a href="penjualan.php"><i class="fas fa-cash-register"></i> Penjualan</a></li>
            <li><a href="pengeluaran.php"><i class="fas fa-money-bill-wave"></i> Pengeluaran</a></li>
            <li><a href="laporan.php"><i class="fas fa-chart-line"></i> Laporan</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <span class="mobile-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars fa-lg"></i>
                </span>
                <span class="ms-3">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <?php echo format_tanggal(date('Y-m-d')); ?>
                </span>
            </div>
            <div>
                <i class="fas fa-user-circle fa-lg me-2"></i>
                <strong><?php echo $user['nama_lengkap']; ?></strong>
                <span class="badge bg-primary ms-2"><?php echo ucfirst($user['role']); ?></span>
            </div>
        </div>

        <?php show_alert(); ?>

        <!-- Statistics Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Total Ternak Aktif</div>
                            <div class="stat-value"><?php echo $stats['total_ternak']; ?></div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-cow"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Ternak Sakit</div>
                            <div class="stat-value text-danger"><?php echo $stats['ternak_sakit']; ?></div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-notes-medical"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Pakan Menipis</div>
                            <div class="stat-value text-warning"><?php echo $stats['pakan_menipis']; ?></div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="stat-label">Produksi Hari Ini</div>
                            <div class="stat-value text-success"><?php echo $stats['produksi_hari_ini']; ?></div>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);">
                            <i class="fas fa-egg"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-muted mb-3"><i class="fas fa-chart-line me-2"></i>Penjualan Bulan Ini</h6>
                    <h3 class="text-success"><?php echo format_rupiah($stats['penjualan_bulan_ini']); ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-muted mb-3"><i class="fas fa-money-bill-wave me-2"></i>Pengeluaran Bulan Ini</h6>
                    <h3 class="text-danger"><?php echo format_rupiah($stats['pengeluaran_bulan_ini']); ?></h3>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <h6 class="text-muted mb-3"><i class="fas fa-wallet me-2"></i>Laba/Rugi Bulan Ini</h6>
                    <h3 class="<?php echo $stats['laba_rugi'] >= 0 ? 'text-success' : 'text-danger'; ?>">
                        <?php echo format_rupiah($stats['laba_rugi']); ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Ternak per Jenis -->
            <div class="col-md-6">
                <div class="stat-card">
                    <h5 class="mb-4"><i class="fas fa-chart-pie me-2"></i>Ternak per Jenis</h5>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Jenis Ternak</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $ternak_per_jenis->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['nama_jenis']; ?></td>
                                    <td class="text-end"><strong><?php echo $row['jumlah']; ?> ekor</strong></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Stok Pakan Alert -->
            <div class="col-md-6">
                <div class="stat-card">
                    <h5 class="mb-4"><i class="fas fa-bell me-2"></i>Alert Stok Pakan</h5>
                    <?php if($stok_alert->num_rows > 0): ?>
                        <?php while($row = $stok_alert->fetch_assoc()): ?>
                        <div class="alert-low-stock">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong><?php echo $row['nama_pakan']; ?></strong><br>
                                    <small>Stok: <?php echo $row['jumlah']; ?> <?php echo $row['satuan']; ?> 
                                    (Min: <?php echo $row['stok_minimal']; ?> <?php echo $row['satuan']; ?>)</small>
                                </div>
                                <div>
                                    <i class="fas fa-exclamation-circle fa-2x text-warning"></i>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>Semua stok pakan aman!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }
    </script>
</body>
</html>
