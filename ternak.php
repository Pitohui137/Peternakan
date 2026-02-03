<?php
require_once 'config.php';
check_login();

$user = get_user_data($_SESSION['user_id']);

// Handle delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM ternak WHERE id = $id");
    alert('Data ternak berhasil dihapus!', 'success');
    redirect('ternak.php');
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? null;
    $kode_ternak = $_POST['kode_ternak'];
    $jenis_ternak_id = $_POST['jenis_ternak_id'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $tanggal_lahir = $_POST['tanggal_lahir'] ?: null;
    $berat_awal = $_POST['berat_awal'] ?: null;
    $berat_sekarang = $_POST['berat_sekarang'] ?: null;
    $status_kesehatan = $_POST['status_kesehatan'];
    $status_ternak = $_POST['status_ternak'];
    $harga_beli = $_POST['harga_beli'] ?: 0;
    $tanggal_masuk = $_POST['tanggal_masuk'];
    $kandang = $_POST['kandang'];
    $keterangan = $_POST['keterangan'];
    
    if ($id) {
        $stmt = $conn->prepare("UPDATE ternak SET kode_ternak=?, jenis_ternak_id=?, jenis_kelamin=?, tanggal_lahir=?, berat_awal=?, berat_sekarang=?, status_kesehatan=?, status_ternak=?, harga_beli=?, tanggal_masuk=?, kandang=?, keterangan=? WHERE id=?");
        $stmt->bind_param("sissddssdsssi", $kode_ternak, $jenis_ternak_id, $jenis_kelamin, $tanggal_lahir, $berat_awal, $berat_sekarang, $status_kesehatan, $status_ternak, $harga_beli, $tanggal_masuk, $kandang, $keterangan, $id);
        $msg = 'Data ternak berhasil diperbarui!';
    } else {
        $stmt = $conn->prepare("INSERT INTO ternak (kode_ternak, jenis_ternak_id, jenis_kelamin, tanggal_lahir, berat_awal, berat_sekarang, status_kesehatan, status_ternak, harga_beli, tanggal_masuk, kandang, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sissddssdsss", $kode_ternak, $jenis_ternak_id, $jenis_kelamin, $tanggal_lahir, $berat_awal, $berat_sekarang, $status_kesehatan, $status_ternak, $harga_beli, $tanggal_masuk, $kandang, $keterangan);
        $msg = 'Data ternak berhasil ditambahkan!';
    }
    
    if ($stmt->execute()) {
        alert($msg, 'success');
    } else {
        alert('Gagal menyimpan data!', 'error');
    }
    redirect('ternak.php');
}

// Get data
$jenis_ternak = $conn->query("SELECT * FROM jenis_ternak ORDER BY nama_jenis");
$kandang_list = $conn->query("SELECT kode_kandang, nama_kandang FROM kandang WHERE status='aktif' ORDER BY kode_kandang");
$ternak = $conn->query("SELECT t.*, jt.nama_jenis FROM ternak t JOIN jenis_ternak jt ON t.jenis_ternak_id = jt.id ORDER BY t.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ternak - Sistem Manajemen Peternakan</title>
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
        @media (max-width: 768px) { .sidebar { margin-left: calc(-1 * var(--sidebar-width)); } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header"><i class="fas fa-horse-head fa-3x"></i><h5>Peternakan</h5></div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i> Profile</a></li>
            <li><a href="ternak.php" class="active"><i class="fas fa-cow"></i> Data Ternak</a></li>
            <li><a href="kandang.php"><i class="fas fa-warehouse"></i>Kelola Kandang</a></li><li><a href="pakan.php"><i class="fas fa-box"></i> Kelola Pakan</a></li>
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
            <h2><i class="fas fa-cow me-2"></i>Data Ternak</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fas fa-plus me-2"></i>Tambah Ternak
            </button>
        </div>

        <?php show_alert(); ?>

        <div class="content-card">
            <div class="table-responsive">
                <table id="ternakTable" class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Jenis</th>
                            <th>Kelamin</th>
                            <th>Berat</th>
                            <th>Status Kesehatan</th>
                            <th>Status</th>
                            <th>Kandang</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $ternak->fetch_assoc()): ?>
                        <tr>
                            <td><strong><?php echo $row['kode_ternak']; ?></strong></td>
                            <td><?php echo $row['nama_jenis']; ?></td>
                            <td><?php echo ucfirst($row['jenis_kelamin']); ?></td>
                            <td><?php echo $row['berat_sekarang'] ? $row['berat_sekarang'] . ' kg' : '-'; ?></td>
                            <td>
                                <?php 
                                $badge_class = ['sehat' => 'success', 'sakit' => 'danger', 'karantina' => 'warning', 'mati' => 'dark'];
                                echo "<span class='badge bg-{$badge_class[$row['status_kesehatan']]}'>" . ucfirst($row['status_kesehatan']) . "</span>";
                                ?>
                            </td>
                            <td>
                                <?php 
                                $badge_class = ['aktif' => 'success', 'dijual' => 'info', 'mati' => 'dark'];
                                echo "<span class='badge bg-{$badge_class[$row['status_ternak']]}'>" . ucfirst($row['status_ternak']) . "</span>";
                                ?>
                            </td>
                            <td><?php echo $row['kandang']; ?></td>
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
                        <h5 class="modal-title">Tambah Data Ternak</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kode Ternak *</label>
                                <input type="text" name="kode_ternak" id="kode_ternak" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Ternak *</label>
                                <select name="jenis_ternak_id" id="jenis_ternak_id" class="form-select" required>
                                    <?php $jenis_ternak->data_seek(0); while($j = $jenis_ternak->fetch_assoc()): ?>
                                    <option value="<?php echo $j['id']; ?>"><?php echo $j['nama_jenis']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin *</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                                    <option value="jantan">Jantan</option>
                                    <option value="betina">Betina</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Berat Awal (kg)</label>
                                <input type="number" step="0.01" name="berat_awal" id="berat_awal" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Berat Sekarang (kg)</label>
                                <input type="number" step="0.01" name="berat_sekarang" id="berat_sekarang" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Kesehatan *</label>
                                <select name="status_kesehatan" id="status_kesehatan" class="form-select" required>
                                    <option value="sehat">Sehat</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="karantina">Karantina</option>
                                    <option value="mati">Mati</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Ternak *</label>
                                <select name="status_ternak" id="status_ternak" class="form-select" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="dijual">Dijual</option>
                                    <option value="mati">Mati</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga Beli</label>
                                <input type="number" name="harga_beli" id="harga_beli" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Masuk *</label>
                                <input type="date" name="tanggal_masuk" id="tanggal_masuk" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kandang</label>
                                <select name="kandang" id="kandang" class="form-select">
                                    <option value="">- Pilih Kandang -</option>
                                    <?php $kandang_list->data_seek(0); while($k = $kandang_list->fetch_assoc()): ?>
                                    <option value="<?php echo $k['kode_kandang']; ?>"><?php echo $k['kode_kandang'] . ' - ' . $k['nama_kandang']; ?></option>
                                    <?php endwhile; ?>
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
            $('#ternakTable').DataTable({
                language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' }
            });
        });

        function editData(data) {
            $('#id').val(data.id);
            $('#kode_ternak').val(data.kode_ternak);
            $('#jenis_ternak_id').val(data.jenis_ternak_id);
            $('#jenis_kelamin').val(data.jenis_kelamin);
            $('#tanggal_lahir').val(data.tanggal_lahir);
            $('#berat_awal').val(data.berat_awal);
            $('#berat_sekarang').val(data.berat_sekarang);
            $('#status_kesehatan').val(data.status_kesehatan);
            $('#status_ternak').val(data.status_ternak);
            $('#harga_beli').val(data.harga_beli);
            $('#tanggal_masuk').val(data.tanggal_masuk);
            $('#kandang').val(data.kandang);
            $('#keterangan').val(data.keterangan);
            $('.modal-title').text('Edit Data Ternak');
            $('#addModal').modal('show');
        }

        $('#addModal').on('hidden.bs.modal', function () {
            $('form')[0].reset();
            $('#id').val('');
            $('.modal-title').text('Tambah Data Ternak');
        });
    </script>
</body>
</html>
