<?php
require_once 'config.php';
check_login();

$id = $_GET['id'] ?? 0;
$pakan = $conn->query("SELECT jp.*, COALESCE(sp.jumlah, 0) as stok 
                       FROM jenis_pakan jp 
                       LEFT JOIN stok_pakan sp ON jp.id = sp.jenis_pakan_id 
                       WHERE jp.id = $id")->fetch_assoc();

if (!$pakan) {
    alert('Data tidak ditemukan!', 'error');
    redirect('pakan.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = $_POST['aksi'];
    $jumlah = $_POST['jumlah'];
    $supplier = $_POST['supplier'] ?? '';
    $harga_satuan = $_POST['harga_satuan'] ?? $pakan['harga_per_satuan'];
    $keterangan = $_POST['keterangan'] ?? '';
    
    if ($aksi == 'tambah') {
        // Update stok
        $conn->query("UPDATE stok_pakan SET jumlah = jumlah + $jumlah WHERE jenis_pakan_id = $id");
        
        // Catat pembelian
        $total = $jumlah * $harga_satuan;
        $stmt = $conn->prepare("INSERT INTO pembelian_pakan (jenis_pakan_id, jumlah, harga_satuan, total_harga, supplier, tanggal_beli, petugas_id, keterangan) VALUES (?, ?, ?, ?, ?, CURRENT_DATE, ?, ?)");
        $stmt->bind_param("idddsss", $id, $jumlah, $harga_satuan, $total, $supplier, $_SESSION['user_id'], $keterangan);
        $stmt->execute();
        
        alert('Stok berhasil ditambah!', 'success');
    } else {
        // Kurangi stok
        if ($jumlah > $pakan['stok']) {
            alert('Stok tidak cukup!', 'error');
        } else {
            $conn->query("UPDATE stok_pakan SET jumlah = jumlah - $jumlah WHERE jenis_pakan_id = $id");
            alert('Stok berhasil dikurangi!', 'success');
        }
    }
    redirect("stok_pakan.php?id=$id");
}

$riwayat = $conn->query("SELECT * FROM pembelian_pakan WHERE jenis_pakan_id = $id ORDER BY tanggal_beli DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Stok - <?php echo $pakan['nama_pakan']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .container { max-width: 800px; }
        .card { border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.3); margin-bottom: 20px; }
        .card-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0 !important; }
        .stok-display { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; padding: 30px; border-radius: 15px; text-align: center; margin-bottom: 20px; }
        .stok-number { font-size: 48px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white"><i class="fas fa-box-open me-2"></i>Update Stok Pakan</h2>
            <a href="pakan.php" class="btn btn-light"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
        </div>
        
        <?php show_alert(); ?>
        
        <div class="stok-display">
            <h4><?php echo $pakan['nama_pakan']; ?></h4>
            <div class="stok-number"><?php echo $pakan['stok']; ?> <small><?php echo $pakan['satuan']; ?></small></div>
            <?php if($pakan['stok'] < $pakan['stok_minimal']): ?>
            <div class="mt-3"><span class="badge bg-warning"><i class="fas fa-exclamation-triangle"></i> Stok di bawah minimal</span></div>
            <?php endif; ?>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Tambah/Kurangi Stok</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aksi *</label>
                            <select name="aksi" class="form-select" required onchange="toggleFields(this.value)">
                                <option value="tambah">Tambah Stok</option>
                                <option value="kurangi">Kurangi Stok</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah (<?php echo $pakan['satuan']; ?>) *</label>
                            <input type="number" step="0.01" name="jumlah" class="form-control" required>
                        </div>
                    </div>
                    <div id="purchaseFields">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Supplier</label>
                                <input type="text" name="supplier" class="form-control">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Harga per <?php echo $pakan['satuan']; ?></label>
                                <input type="number" name="harga_satuan" class="form-control" value="<?php echo $pakan['harga_per_satuan']; ?>">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-save me-2"></i>Simpan</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Pembelian</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th>Supplier</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($r = $riwayat->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo format_tanggal($r['tanggal_beli']); ?></td>
                                <td><?php echo $r['jumlah'] . ' ' . $pakan['satuan']; ?></td>
                                <td><?php echo $r['supplier']; ?></td>
                                <td><?php echo format_rupiah($r['total_harga']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function toggleFields(aksi) {
            document.getElementById('purchaseFields').style.display = aksi == 'tambah' ? 'block' : 'none';
        }
    </script>
</body>
</html>
