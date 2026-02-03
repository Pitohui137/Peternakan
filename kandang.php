<?php
require_once 'config.php';
check_login();

// Handle delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM kandang WHERE id = $id");
    alert('Data kandang berhasil dihapus!', 'success');
    redirect('kandang.php');
}

// Handle add/edit
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $id = $_POST['id'] ?? null;
    $kode_kandang = $_POST['kode_kandang'];
    $nama_kandang = $_POST['nama_kandang'];
    $jenis_kandang = $_POST['jenis_kandang'];
    $kapasitas = $_POST['kapasitas'];
    $lokasi = $_POST['lokasi'];
    $ukuran = $_POST['ukuran'];
    $kondisi = $_POST['kondisi'];
    $status = $_POST['status'];
    $keterangan = $_POST['keterangan'];
    
    if($id){
        $stmt = $conn->prepare("UPDATE kandang SET kode_kandang=?, nama_kandang=?, jenis_kandang=?, kapasitas=?, lokasi=?, ukuran=?, kondisi=?, status=?, keterangan=? WHERE id=?");
        $stmt->bind_param("sssississi", $kode_kandang, $nama_kandang, $jenis_kandang, $kapasitas, $lokasi, $ukuran, $kondisi, $status, $keterangan, $id);
        $msg = 'Data kandang berhasil diperbarui!';
    }else{
        $stmt = $conn->prepare("INSERT INTO kandang (kode_kandang, nama_kandang, jenis_kandang, kapasitas, lokasi, ukuran, kondisi, status, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $kode_kandang, $nama_kandang, $jenis_kandang, $kapasitas, $lokasi, $ukuran, $kondisi, $status, $keterangan);
        $msg = 'Data kandang berhasil ditambahkan!';
    }
    
    if($stmt->execute()){
        alert($msg, 'success');
    }else{
        alert('Gagal menyimpan data!', 'error');
    }
    redirect('kandang.php');
}

// Get statistics
$stats = [];
$stats['total_kandang'] = $conn->query("SELECT COUNT(*) as total FROM kandang")->fetch_assoc()['total'];
$stats['kandang_aktif'] = $conn->query("SELECT COUNT(*) as total FROM kandang WHERE status='aktif'")->fetch_assoc()['total'];
$stats['total_kapasitas'] = $conn->query("SELECT SUM(kapasitas) as total FROM kandang WHERE status='aktif'")->fetch_assoc()['total'];

// Hitung ternak per kandang
$ternak_per_kandang = $conn->query("
    SELECT kandang, COUNT(*) as jumlah 
    FROM ternak 
    WHERE status_ternak='aktif' AND kandang IS NOT NULL AND kandang != ''
    GROUP BY kandang
");
$ternak_count = [];
while($t = $ternak_per_kandang->fetch_assoc()){
    $ternak_count[$t['kandang']] = $t['jumlah'];
}

// Get data
$kandang = $conn->query("SELECT * FROM kandang ORDER BY kode_kandang");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kandang - Sistem Peternakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        :root { --primary-color: #667eea; --secondary-color: #764ba2; --sidebar-width: 250px; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; }
        .sidebar { position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-width); background: linear-gradient(180deg, var(--primary-color) 0%, var(--secondary-color) 100%); color: white; overflow-y: auto; z-index: 1000; }
        .sidebar-header { padding: 20px; text-align: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-menu { list-style: none; padding: 0; margin: 20px 0; }
        .sidebar-menu li a { display: block; padding: 15px 25px; color: white; text-decoration: none; transition: all 0.3s; }
        .sidebar-menu li a:hover, .sidebar-menu li a.active { background: rgba(255,255,255,0.2); border-left: 4px solid white; }
        .sidebar-menu li a i { margin-right: 10px; width: 20px; }
        .main-content { margin-left: var(--sidebar-width); padding: 20px; }
        .content-card { background: white; border-radius: 10px; padding: 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat-card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 24px; color: white; }
        @media (max-width: 768px) { .sidebar { margin-left: calc(-1 * var(--sidebar-width)); } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-horse-head fa-3x"></i><h5>Peternakan</h5></div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="ternak.php"><i class="fas fa-cow"></i> Data Ternak</a></li>
            <li><a href="kandang.php" class="active"><i class="fas fa-warehouse"></i> Kelola Kandang</a></li>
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

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-warehouse me-2"></i>Kelola Kandang / Tempat Ternak</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i>Tambah Kandang
            </button>
        </div>

        <?php show_alert(); ?>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted">Total Kandang</div>
                            <h3 class="mt-2"><?php echo $stats['total_kandang']; ?></h3>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-warehouse"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted">Kandang Aktif</div>
                            <h3 class="mt-2"><?php echo $stats['kandang_aktif']; ?></h3>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted">Total Kapasitas</div>
                            <h3 class="mt-2"><?php echo number_format($stats['total_kapasitas']); ?> Ekor</h3>
                        </div>
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="table-responsive">
                <table id="kandangTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kandang</th>
                            <th>Jenis</th>
                            <th>Kapasitas</th>
                            <th>Terisi</th>
                            <th>Lokasi</th>
                            <th>Ukuran</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $kandang->fetch_assoc()): ?>
                        <?php 
                            $terisi = isset($ternak_count[$row['kode_kandang']]) ? $ternak_count[$row['kode_kandang']] : 0;
                            $persen_isi = $row['kapasitas'] > 0 ? round(($terisi / $row['kapasitas']) * 100) : 0;
                        ?>
                        <tr>
                            <td><strong><?php echo $row['kode_kandang']; ?></strong></td>
                            <td><?php echo $row['nama_kandang']; ?></td>
                            <td><span class="badge bg-info"><?php echo str_replace('kandang_', '', $row['jenis_kandang']); ?></span></td>
                            <td><?php echo $row['kapasitas']; ?> ekor</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="me-2"><?php echo $terisi; ?></span>
                                    <div class="progress" style="width: 80px; height: 8px;">
                                        <div class="progress-bar <?php echo $persen_isi >= 90 ? 'bg-danger' : ($persen_isi >= 70 ? 'bg-warning' : 'bg-success'); ?>" 
                                             style="width: <?php echo $persen_isi; ?>%"></div>
                                    </div>
                                    <small class="ms-2 text-muted"><?php echo $persen_isi; ?>%</small>
                                </div>
                            </td>
                            <td><?php echo $row['lokasi']; ?></td>
                            <td><?php echo $row['ukuran']; ?></td>
                            <td>
                                <?php 
                                $badge_kondisi = ['baik' => 'success', 'rusak_ringan' => 'warning', 'rusak_berat' => 'danger', 'renovasi' => 'info'];
                                echo "<span class='badge bg-{$badge_kondisi[$row['kondisi']]}'>" . str_replace('_', ' ', ucfirst($row['kondisi'])) . "</span>";
                                ?>
                            </td>
                            <td>
                                <?php 
                                $badge_status = ['aktif' => 'success', 'nonaktif' => 'secondary', 'penuh' => 'danger'];
                                echo "<span class='badge bg-{$badge_status[$row['status']]}'>" . ucfirst($row['status']) . "</span>";
                                ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick='editData(<?php echo json_encode($row); ?>)'>
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" id="addModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kandang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Kandang *</label>
                                <input type="text" name="kode_kandang" id="kode_kandang" class="form-control" placeholder="KA-001" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Kandang *</label>
                                <input type="text" name="nama_kandang" id="nama_kandang" class="form-control" placeholder="Kandang Ayam Petelur 1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kandang *</label>
                                <select name="jenis_kandang" id="jenis_kandang" class="form-select" required>
                                    <option value="kandang_ayam">Kandang Ayam</option>
                                    <option value="kandang_sapi">Kandang Sapi</option>
                                    <option value="kandang_kambing">Kandang Kambing</option>
                                    <option value="kandang_domba">Kandang Domba</option>
                                    <option value="kandang_bebek">Kandang Bebek</option>
                                    <option value="kandang_umum">Kandang Umum</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kapasitas (ekor) *</label>
                                <input type="number" name="kapasitas" id="kapasitas" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lokasi *</label>
                                <input type="text" name="lokasi" id="lokasi" class="form-control" placeholder="Blok A" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ukuran</label>
                                <input type="text" name="ukuran" id="ukuran" class="form-control" placeholder="10x20 meter">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kondisi *</label>
                                <select name="kondisi" id="kondisi" class="form-select" required>
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                    <option value="renovasi">Renovasi</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status *</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                    <option value="penuh">Penuh</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" id="keterangan" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#kandangTable').DataTable({
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' }
            });
        });

        function editData(data) {
            $('#id').val(data.id);
            $('#kode_kandang').val(data.kode_kandang);
            $('#nama_kandang').val(data.nama_kandang);
            $('#jenis_kandang').val(data.jenis_kandang);
            $('#kapasitas').val(data.kapasitas);
            $('#lokasi').val(data.lokasi);
            $('#ukuran').val(data.ukuran);
            $('#kondisi').val(data.kondisi);
            $('#status').val(data.status);
            $('#keterangan').val(data.keterangan);
            $('.modal-title').text('Edit Data Kandang');
            $('#addModal').modal('show');
        }

        $('#addModal').on('hidden.bs.modal', function () {
            $('form')[0].reset();
            $('#id').val('');
            $('.modal-title').text('Tambah Kandang');
        });
    </script>
</body>
</html>
