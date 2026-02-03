<?php require_once 'config.php'; check_login();
// Handle delete
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    // Get data to restore stock
    $data=$conn->query("SELECT jenis_pakan_id,jumlah FROM pemberian_pakan WHERE id=$id")->fetch_assoc();
    // Restore stock
    $conn->query("UPDATE stok_pakan SET jumlah=jumlah+{$data['jumlah']} WHERE jenis_pakan_id={$data['jenis_pakan_id']}");
    // Delete record
    $conn->query("DELETE FROM pemberian_pakan WHERE id=$id");
    alert('Data berhasil dihapus dan stok dikembalikan!','success');
    redirect('pemberian_pakan.php');
}
// Handle add/edit
if($_SERVER['REQUEST_METHOD']=='POST'){
    $id=$_POST['id']??null;
    $ternak_id=$_POST['ternak_id'];
    $jenis_pakan_id=$_POST['jenis_pakan_id'];
    $jumlah=$_POST['jumlah'];
    $tanggal=$_POST['tanggal_pemberian'];
    $ket=$_POST['keterangan'];
    
    $stok=$conn->query("SELECT jumlah FROM stok_pakan WHERE jenis_pakan_id=$jenis_pakan_id")->fetch_assoc()['jumlah'];
    
    if($id){
        // Edit mode - restore old stock first
        $old=$conn->query("SELECT jenis_pakan_id,jumlah FROM pemberian_pakan WHERE id=$id")->fetch_assoc();
        $conn->query("UPDATE stok_pakan SET jumlah=jumlah+{$old['jumlah']} WHERE jenis_pakan_id={$old['jenis_pakan_id']}");
        
        // Check new stock
        $stok=$conn->query("SELECT jumlah FROM stok_pakan WHERE jenis_pakan_id=$jenis_pakan_id")->fetch_assoc()['jumlah'];
        if($jumlah>$stok){alert('Stok pakan tidak cukup!','error');redirect('pemberian_pakan.php');}
        
        // Update record
        $stmt=$conn->prepare("UPDATE pemberian_pakan SET ternak_id=?,jenis_pakan_id=?,jumlah=?,tanggal_pemberian=?,keterangan=? WHERE id=?");
        $stmt->bind_param("iidssi",$ternak_id,$jenis_pakan_id,$jumlah,$tanggal,$ket,$id);
        $stmt->execute();
        
        // Update stock
        $conn->query("UPDATE stok_pakan SET jumlah=jumlah-$jumlah WHERE jenis_pakan_id=$jenis_pakan_id");
        alert('Data berhasil diperbarui!','success');
    }else{
        // Add mode
        if($jumlah>$stok){alert('Stok pakan tidak cukup!','error');}else{
            $stmt=$conn->prepare("INSERT INTO pemberian_pakan(ternak_id,jenis_pakan_id,jumlah,tanggal_pemberian,petugas_id,keterangan)VALUES(?,?,?,?,?,?)");
            $stmt->bind_param("iidsis",$ternak_id,$jenis_pakan_id,$jumlah,$tanggal,$_SESSION['user_id'],$ket);
            $stmt->execute();
            $conn->query("UPDATE stok_pakan SET jumlah=jumlah-$jumlah WHERE jenis_pakan_id=$jenis_pakan_id");
            alert('Pemberian pakan berhasil dicatat!','success');
        }
    }
    redirect('pemberian_pakan.php');
}
$ternak=$conn->query("SELECT t.id,t.kode_ternak,jt.nama_jenis FROM ternak t JOIN jenis_ternak jt ON t.jenis_ternak_id=jt.id WHERE t.status_ternak='aktif' ORDER BY t.kode_ternak");
$pakan=$conn->query("SELECT jp.id,jp.nama_pakan,jp.satuan,COALESCE(sp.jumlah,0)as stok FROM jenis_pakan jp LEFT JOIN stok_pakan sp ON jp.id=sp.jenis_pakan_id ORDER BY jp.nama_pakan");
$data=$conn->query("SELECT pp.*,t.kode_ternak,jt.nama_jenis,jp.nama_pakan,jp.satuan,p.nama_lengkap FROM pemberian_pakan pp JOIN ternak t ON pp.ternak_id=t.id JOIN jenis_ternak jt ON t.jenis_ternak_id=jt.id JOIN jenis_pakan jp ON pp.jenis_pakan_id=jp.id JOIN petugas p ON pp.petugas_id=p.id ORDER BY pp.tanggal_pemberian DESC LIMIT 50");
?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><title>Pemberian Pakan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"><link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css"><style>:root{--sidebar-width:250px}body{font-family:'Segoe UI';background:#f8f9fa}.sidebar{position:fixed;top:0;left:0;height:100vh;width:var(--sidebar-width);background:linear-gradient(180deg,#667eea,#764ba2);color:white;overflow-y:auto;z-index:1000}.sidebar-header{padding:20px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.1)}.sidebar-menu{list-style:none;padding:0;margin:20px 0}.sidebar-menu li a{display:block;padding:15px 25px;color:white;text-decoration:none;transition:all 0.3s}.sidebar-menu li a:hover,.sidebar-menu li a.active{background:rgba(255,255,255,0.2);border-left:4px solid white}.sidebar-menu li a i{margin-right:10px;width:20px}.main-content{margin-left:var(--sidebar-width);padding:20px}.content-card{background:white;border-radius:10px;padding:25px;box-shadow:0 2px 10px rgba(0,0,0,0.1)}@media(max-width:768px){.sidebar{margin-left:calc(-1*var(--sidebar-width))}.main-content{margin-left:0}}</style></head><body><div class="sidebar"><div class="sidebar-header"><i class="fas fa-horse-head fa-3x"></i><h5>Peternakan</h5></div><ul class="sidebar-menu"><li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li><li><a href="profile.php"><i class="fas fa-user"></i>Profile</a></li><li><a href="ternak.php"><i class="fas fa-cow"></i>Data Ternak</a></li><li><a href="kandang.php"><i class="fas fa-warehouse"></i>Kelola Kandang</a></li><li><a href="pakan.php"><i class="fas fa-box"></i>Kelola Pakan</a></li><li><a href="pemberian_pakan.php" class="active"><i class="fas fa-utensils"></i>Pemberian Pakan</a></li><li><a href="kesehatan.php"><i class="fas fa-heartbeat"></i>Kesehatan</a></li><li><a href="produksi.php"><i class="fas fa-egg"></i>Produksi</a></li><li><a href="penjualan.php"><i class="fas fa-cash-register"></i>Penjualan</a></li><li><a href="pengeluaran.php"><i class="fas fa-money-bill-wave"></i>Pengeluaran</a></li><li><a href="laporan.php"><i class="fas fa-chart-line"></i>Laporan</a></li><li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li></ul></div><div class="main-content"><div class="d-flex justify-content-between mb-4"><h2><i class="fas fa-utensils me-2"></i>Pemberian Pakan</h2><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fas fa-plus me-2"></i>Beri Pakan</button></div><?php show_alert();?><div class="content-card"><div class="table-responsive"><table id="dataTable" class="table table-hover"><thead><tr><th>Tanggal</th><th>Kode Ternak</th><th>Jenis</th><th>Pakan</th><th>Jumlah</th><th>Petugas</th><th>Aksi</th></tr></thead><tbody><?php while($r=$data->fetch_assoc()):?><tr><td><?php echo date('d/m/Y H:i',strtotime($r['tanggal_pemberian']));?></td><td><strong><?php echo $r['kode_ternak'];?></strong></td><td><?php echo $r['nama_jenis'];?></td><td><?php echo $r['nama_pakan'];?></td><td><?php echo $r['jumlah'].' '.$r['satuan'];?></td><td><?php echo $r['nama_lengkap'];?></td><td><button class="btn btn-sm btn-info" onclick='editData(<?php echo json_encode($r);?>)'><i class="fas fa-edit"></i></button> <a href="?delete=<?php echo $r['id'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus? Stok akan dikembalikan.')"><i class="fas fa-trash"></i></a></td></tr><?php endwhile;?></tbody></table></div></div></div><div class="modal fade" id="addModal"><div class="modal-dialog"><div class="modal-content"><form method="POST"><div class="modal-header"><h5>Pemberian Pakan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="id" id="id"><div class="mb-3"><label>Ternak *</label><select name="ternak_id" id="ternak_id" class="form-select" required><?php $ternak->data_seek(0);while($t=$ternak->fetch_assoc()):?><option value="<?php echo $t['id'];?>"><?php echo $t['kode_ternak'].' - '.$t['nama_jenis'];?></option><?php endwhile;?></select></div><div class="mb-3"><label>Jenis Pakan *</label><select name="jenis_pakan_id" id="pakan_select" class="form-select" required onchange="updateStok()"><?php $pakan->data_seek(0);while($p=$pakan->fetch_assoc()):?><option value="<?php echo $p['id'];?>" data-stok="<?php echo $p['stok'];?>" data-satuan="<?php echo $p['satuan'];?>"><?php echo $p['nama_pakan'].' (Stok: '.$p['stok'].' '.$p['satuan'].')';?></option><?php endwhile;?></select><small class="text-muted" id="stok_info"></small></div><div class="mb-3"><label>Jumlah *</label><input type="number" step="0.01" name="jumlah" id="jumlah" class="form-control" required onchange="cekStok()"></div><div class="mb-3"><label>Tanggal & Waktu *</label><input type="datetime-local" name="tanggal_pemberian" class="form-control" value="<?php echo date('Y-m-d\TH:i');?>" required></div><div class="mb-3"><label>Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button></div></form></div></div></div><script src="https://code.jquery.com/jquery-3.7.0.min.js"></script><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script><script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script><script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script><script>$(document).ready(function(){$('#dataTable').DataTable({language:{url:'//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'},order:[[0,'desc']]});updateStok()});function updateStok(){var sel=$('#pakan_select option:selected');var stok=sel.data('stok');var satuan=sel.data('satuan');$('#stok_info').html('Stok tersedia: <strong>'+stok+' '+satuan+'</strong>')}function cekStok(){var stok=$('#pakan_select option:selected').data('stok');var jml=$('#jumlah').val();if(parseFloat(jml)>parseFloat(stok)){alert('Jumlah melebihi stok tersedia!');$('#jumlah').val('')}}function editData(data){$('#id').val(data.id);$('#ternak_id').val(data.ternak_id);$('#pakan_select').val(data.jenis_pakan_id);$('#jumlah').val(data.jumlah);$('#tanggal_pemberian').val(data.tanggal_pemberian.replace(' ','T').substring(0,16));$('#keterangan').val(data.keterangan);$('.modal-title').text('Edit Pemberian Pakan');updateStok();$('#addModal').modal('show')}$('#addModal').on('hidden.bs.modal',function(){$('form')[0].reset();$('#id').val('');$('.modal-title').text('Pemberian Pakan');updateStok()})</script></body></html>
