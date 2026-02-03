<?php
require_once 'config.php';
check_login();

$periode = $_GET['periode'] ?? date('Y-m');
$jenis_laporan = $_GET['jenis'] ?? 'keuangan';
$bulan = date('m', strtotime($periode . '-01'));
$tahun = date('Y', strtotime($periode . '-01'));

// LAPORAN KEUANGAN
$penjualan = $conn->query("SELECT COALESCE(SUM(total_harga), 0) as total FROM penjualan WHERE MONTH(tanggal_jual) = $bulan AND YEAR(tanggal_jual) = $tahun")->fetch_assoc()['total'];

$pengeluaran_data = $conn->query("SELECT kategori, COALESCE(SUM(jumlah), 0) as total FROM pengeluaran WHERE MONTH(tanggal_pengeluaran) = $bulan AND YEAR(tanggal_pengeluaran) = $tahun GROUP BY kategori");
$pengeluaran_total = 0;
$pengeluaran_detail = [];
while($p = $pengeluaran_data->fetch_assoc()) {
    $pengeluaran_total += $p['total'];
    $pengeluaran_detail[$p['kategori']] = $p['total'];
}

$laba_rugi = $penjualan - $pengeluaran_total;

// LAPORAN PRODUKSI
$produksi_data = $conn->query("SELECT jenis_produksi, COUNT(*) as jumlah_transaksi, SUM(jumlah) as total_produksi FROM produksi WHERE MONTH(tanggal_produksi) = $bulan AND YEAR(tanggal_produksi) = $tahun GROUP BY jenis_produksi");

// LAPORAN TERNAK
$ternak_stats = $conn->query("SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status_ternak='aktif' THEN 1 ELSE 0 END) as aktif,
    SUM(CASE WHEN status_ternak='dijual' THEN 1 ELSE 0 END) as dijual,
    SUM(CASE WHEN status_ternak='mati' THEN 1 ELSE 0 END) as mati,
    SUM(CASE WHEN status_kesehatan='sehat' THEN 1 ELSE 0 END) as sehat,
    SUM(CASE WHEN status_kesehatan='sakit' THEN 1 ELSE 0 END) as sakit
    FROM ternak")->fetch_assoc();

$ternak_jenis = $conn->query("SELECT jt.nama_jenis, jt.kategori, COUNT(t.id) as jumlah FROM jenis_ternak jt LEFT JOIN ternak t ON jt.id = t.jenis_ternak_id AND t.status_ternak = 'aktif' GROUP BY jt.id ORDER BY jumlah DESC");

// LAPORAN KESEHATAN
$kesehatan_stats = $conn->query("SELECT 
    COUNT(*) as total_pemeriksaan,
    SUM(biaya) as total_biaya,
    AVG(biaya) as rata_biaya
    FROM kesehatan_ternak 
    WHERE MONTH(tanggal_pemeriksaan) = $bulan AND YEAR(tanggal_pemeriksaan) = $tahun")->fetch_assoc();

$kesehatan_detail = $conn->query("SELECT status_kesehatan, COUNT(*) as jumlah FROM kesehatan_ternak WHERE MONTH(tanggal_pemeriksaan) = $bulan AND YEAR(tanggal_pemeriksaan) = $tahun GROUP BY status_kesehatan");

// LAPORAN STOK PAKAN
$stok_pakan = $conn->query("SELECT jp.nama_pakan, jp.satuan, sp.jumlah, jp.stok_minimal, jp.harga_per_satuan, (sp.jumlah * jp.harga_per_satuan) as nilai_stok FROM jenis_pakan jp LEFT JOIN stok_pakan sp ON jp.id = sp.jenis_pakan_id ORDER BY jp.nama_pakan");

$total_nilai_stok = 0;

// Detail transaksi
$detail_penjualan = $conn->query("SELECT * FROM penjualan WHERE MONTH(tanggal_jual) = $bulan AND YEAR(tanggal_jual) = $tahun ORDER BY tanggal_jual DESC LIMIT 50");
$detail_pengeluaran = $conn->query("SELECT * FROM pengeluaran WHERE MONTH(tanggal_pengeluaran) = $bulan AND YEAR(tanggal_pengeluaran) = $tahun ORDER BY tanggal_pengeluaran DESC LIMIT 50");
$detail_produksi = $conn->query("SELECT pr.*, t.kode_ternak FROM produksi pr JOIN ternak t ON pr.ternak_id = t.id WHERE MONTH(pr.tanggal_produksi) = $bulan AND YEAR(pr.tanggal_produksi) = $tahun ORDER BY pr.tanggal_produksi DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Sistem Peternakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root{--primary-color:#667eea;--sidebar-width:250px}
        body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background-color:#f8f9fa}
        .sidebar{position:fixed;top:0;left:0;height:100vh;width:var(--sidebar-width);background:linear-gradient(180deg,#667eea 0%,#764ba2 100%);color:white;overflow-y:auto;z-index:1000}
        .sidebar-header{padding:20px;text-align:center;border-bottom:1px solid rgba(255,255,255,0.1)}
        .sidebar-menu{list-style:none;padding:0;margin:20px 0}
        .sidebar-menu li a{display:block;padding:15px 25px;color:white;text-decoration:none;transition:all 0.3s}
        .sidebar-menu li a:hover,.sidebar-menu li a.active{background:rgba(255,255,255,0.2);border-left:4px solid white}
        .sidebar-menu li a i{margin-right:10px;width:20px}
        .main-content{margin-left:var(--sidebar-width);padding:20px}
        .content-card{background:white;border-radius:10px;padding:25px;box-shadow:0 2px 10px rgba(0,0,0,0.1);margin-bottom:20px}
        .summary-box{padding:20px;border-radius:10px;margin-bottom:15px;color:white}
        .summary-box h3{font-size:36px;margin:10px 0}
        .tab-content{padding-top:20px}
        @media(max-width:768px){.sidebar{margin-left:calc(-1*var(--sidebar-width))}.main-content{margin-left:0}}
        @media print{.no-print{display:none !important}.sidebar{display:none}.main-content{margin-left:0;padding:10px}.content-card{box-shadow:none;page-break-inside:avoid}}
    </style>
</head>
<body>
    <div class="sidebar no-print">
        <div class="sidebar-header"><i class="fas fa-horse-head fa-3x"></i><h5>Peternakan</h5></div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
            <li><a href="profile.php"><i class="fas fa-user"></i>Profile</a></li>
            <li><a href="ternak.php"><i class="fas fa-cow"></i>Data Ternak</a></li>
            <li><a href="kandang.php"><i class="fas fa-warehouse"></i>Kelola Kandang</a></li><li><a href="pakan.php"><i class="fas fa-box"></i>Kelola Pakan</a></li>
            <li><a href="pemberian_pakan.php"><i class="fas fa-utensils"></i>Pemberian Pakan</a></li>
            <li><a href="kesehatan.php"><i class="fas fa-heartbeat"></i>Kesehatan</a></li>
            <li><a href="produksi.php"><i class="fas fa-egg"></i>Produksi</a></li>
            <li><a href="penjualan.php"><i class="fas fa-cash-register"></i>Penjualan</a></li>
            <li><a href="pengeluaran.php"><i class="fas fa-money-bill-wave"></i>Pengeluaran</a></li>
            <li><a href="laporan.php" class="active"><i class="fas fa-chart-line"></i>Laporan</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <h2><i class="fas fa-chart-line me-2"></i>Laporan Lengkap</h2>
            <div>
                <input type="month" class="form-control d-inline-block" style="width:auto" value="<?php echo $periode;?>" onchange="changePeriod(this.value)">
                <button class="btn btn-primary ms-2" onclick="window.print()"><i class="fas fa-print me-2"></i>Cetak</button>
            </div>
        </div>

        <!-- Tab Navigation -->
        <ul class="nav nav-tabs no-print" role="tablist">
            <li class="nav-item"><a class="nav-link <?php echo $jenis_laporan=='keuangan'?'active':'';?>" href="?periode=<?php echo $periode;?>&jenis=keuangan"><i class="fas fa-dollar-sign me-2"></i>Keuangan</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $jenis_laporan=='produksi'?'active':'';?>" href="?periode=<?php echo $periode;?>&jenis=produksi"><i class="fas fa-egg me-2"></i>Produksi</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $jenis_laporan=='ternak'?'active':'';?>" href="?periode=<?php echo $periode;?>&jenis=ternak"><i class="fas fa-cow me-2"></i>Ternak</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $jenis_laporan=='kesehatan'?'active':'';?>" href="?periode=<?php echo $periode;?>&jenis=kesehatan"><i class="fas fa-heartbeat me-2"></i>Kesehatan</a></li>
            <li class="nav-item"><a class="nav-link <?php echo $jenis_laporan=='stok'?'active':'';?>" href="?periode=<?php echo $periode;?>&jenis=stok"><i class="fas fa-box me-2"></i>Stok Pakan</a></li>
        </ul>

        <div class="tab-content">
            <?php if($jenis_laporan == 'keuangan'): ?>
            <!-- LAPORAN KEUANGAN -->
            <div class="content-card">
                <div class="text-center mb-4">
                    <h3>LAPORAN LABA/RUGI</h3>
                    <h5>Periode: <?php echo date('F Y', strtotime($periode . '-01'));?></h5>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="summary-box" style="background:linear-gradient(135deg,#11998e 0%,#38ef7d 100%)">
                            <div><i class="fas fa-arrow-up me-2"></i>Total Penjualan</div>
                            <h3><?php echo format_rupiah($penjualan);?></h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box" style="background:linear-gradient(135deg,#ee0979 0%,#ff6a00 100%)">
                            <div><i class="fas fa-arrow-down me-2"></i>Total Pengeluaran</div>
                            <h3><?php echo format_rupiah($pengeluaran_total);?></h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box" style="background:linear-gradient(135deg,<?php echo $laba_rugi>=0?'#667eea 0%,#764ba2':'#fc4a1a 0%,#f7b733';?> 100%)">
                            <div><i class="fas fa-wallet me-2"></i>Laba/Rugi</div>
                            <h3><?php echo format_rupiah($laba_rugi);?></h3>
                        </div>
                    </div>
                </div>

                <h5 class="mb-3"><i class="fas fa-chart-pie me-2"></i>Rincian Pengeluaran</h5>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr><th>Kategori</th><th class="text-end">Jumlah</th><th class="text-end">%</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($pengeluaran_detail as $kat => $jml): ?>
                        <tr>
                            <td><?php echo ucfirst($kat);?></td>
                            <td class="text-end"><?php echo format_rupiah($jml);?></td>
                            <td class="text-end"><?php echo $pengeluaran_total>0?round(($jml/$pengeluaran_total)*100,1):0;?>%</td>
                        </tr>
                        <?php endforeach;?>
                        <tr class="table-secondary fw-bold">
                            <td>TOTAL</td>
                            <td class="text-end"><?php echo format_rupiah($pengeluaran_total);?></td>
                            <td class="text-end">100%</td>
                        </tr>
                    </tbody>
                </table>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="fas fa-shopping-cart me-2"></i>Detail Penjualan</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead><tr><th>Tanggal</th><th>Jenis</th><th>Pembeli</th><th class="text-end">Total</th></tr></thead>
                                <tbody>
                                    <?php $detail_penjualan->data_seek(0); while($d=$detail_penjualan->fetch_assoc()):?>
                                    <tr>
                                        <td><?php echo date('d/m/Y',strtotime($d['tanggal_jual']));?></td>
                                        <td><span class="badge bg-<?php echo $d['jenis_penjualan']=='ternak'?'primary':'success';?>"><?php echo ucfirst($d['jenis_penjualan']);?></span></td>
                                        <td><?php echo $d['pembeli'];?></td>
                                        <td class="text-end"><?php echo format_rupiah($d['total_harga']);?></td>
                                    </tr>
                                    <?php endwhile;?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="fas fa-money-bill-wave me-2"></i>Detail Pengeluaran</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead><tr><th>Tanggal</th><th>Kategori</th><th>Deskripsi</th><th class="text-end">Jumlah</th></tr></thead>
                                <tbody>
                                    <?php $detail_pengeluaran->data_seek(0); while($d=$detail_pengeluaran->fetch_assoc()):?>
                                    <tr>
                                        <td><?php echo date('d/m/Y',strtotime($d['tanggal_pengeluaran']));?></td>
                                        <td><?php echo ucfirst($d['kategori']);?></td>
                                        <td><?php echo substr($d['deskripsi'],0,30);?></td>
                                        <td class="text-end"><?php echo format_rupiah($d['jumlah']);?></td>
                                    </tr>
                                    <?php endwhile;?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <?php elseif($jenis_laporan == 'produksi'): ?>
            <!-- LAPORAN PRODUKSI -->
            <div class="content-card">
                <div class="text-center mb-4">
                    <h3>LAPORAN PRODUKSI</h3>
                    <h5>Periode: <?php echo date('F Y', strtotime($periode . '-01'));?></h5>
                </div>

                <h5 class="mb-3"><i class="fas fa-chart-bar me-2"></i>Ringkasan Produksi per Jenis</h5>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr><th>Jenis Produksi</th><th class="text-center">Jumlah Transaksi</th><th class="text-center">Total Produksi</th></tr>
                    </thead>
                    <tbody>
                        <?php $produksi_data->data_seek(0); while($p=$produksi_data->fetch_assoc()):?>
                        <tr>
                            <td><?php echo ucfirst($p['jenis_produksi']);?></td>
                            <td class="text-center"><?php echo $p['jumlah_transaksi'];?> kali</td>
                            <td class="text-center"><strong><?php echo $p['total_produksi'];?></strong></td>
                        </tr>
                        <?php endwhile;?>
                    </tbody>
                </table>

                <h5 class="mb-3 mt-4"><i class="fas fa-list me-2"></i>Detail Produksi</h5>
                <table class="table table-sm table-hover">
                    <thead><tr><th>Tanggal</th><th>Kode Ternak</th><th>Jenis</th><th>Jumlah</th><th>Kualitas</th></tr></thead>
                    <tbody>
                        <?php $detail_produksi->data_seek(0); while($d=$detail_produksi->fetch_assoc()):?>
                        <tr>
                            <td><?php echo date('d/m/Y',strtotime($d['tanggal_produksi']));?></td>
                            <td><?php echo $d['kode_ternak'];?></td>
                            <td><?php echo ucfirst($d['jenis_produksi']);?></td>
                            <td><?php echo $d['jumlah'].' '.$d['satuan'];?></td>
                            <td><span class="badge bg-<?php echo['A'=>'success','B'=>'info','C'=>'warning'][$d['kualitas']];?>">Kualitas <?php echo $d['kualitas'];?></span></td>
                        </tr>
                        <?php endwhile;?>
                    </tbody>
                </table>
            </div>

            <?php elseif($jenis_laporan == 'ternak'): ?>
            <!-- LAPORAN TERNAK -->
            <div class="content-card">
                <div class="text-center mb-4">
                    <h3>LAPORAN DATA TERNAK</h3>
                    <h5>Per Tanggal: <?php echo date('d F Y');?></h5>
                </div>

                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="summary-box" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%)">
                            <div>Total Ternak</div>
                            <h3><?php echo $ternak_stats['total'];?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-box" style="background:linear-gradient(135deg,#11998e 0%,#38ef7d 100%)">
                            <div>Ternak Aktif</div>
                            <h3><?php echo $ternak_stats['aktif'];?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-box" style="background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%)">
                            <div>Ternak Sakit</div>
                            <h3><?php echo $ternak_stats['sakit'];?></h3>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="summary-box" style="background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%)">
                            <div>Ternak Sehat</div>
                            <h3><?php echo $ternak_stats['sehat'];?></h3>
                        </div>
                    </div>
                </div>

                <h5 class="mb-3"><i class="fas fa-chart-pie me-2"></i>Ternak per Jenis & Kategori</h5>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr><th>Jenis Ternak</th><th>Kategori</th><th class="text-center">Jumlah Aktif</th></tr>
                    </thead>
                    <tbody>
                        <?php $ternak_jenis->data_seek(0); while($t=$ternak_jenis->fetch_assoc()):?>
                        <tr>
                            <td><?php echo $t['nama_jenis'];?></td>
                            <td><span class="badge bg-info"><?php echo ucfirst($t['kategori']);?></span></td>
                            <td class="text-center"><strong><?php echo $t['jumlah'];?> ekor</strong></td>
                        </tr>
                        <?php endwhile;?>
                    </tbody>
                </table>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <h5>Status Ternak</h5>
                        <table class="table table-sm">
                            <tr><td>Aktif</td><td class="text-end"><strong><?php echo $ternak_stats['aktif'];?> ekor</strong></td></tr>
                            <tr><td>Dijual</td><td class="text-end"><strong><?php echo $ternak_stats['dijual'];?> ekor</strong></td></tr>
                            <tr><td>Mati</td><td class="text-end"><strong><?php echo $ternak_stats['mati'];?> ekor</strong></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Status Kesehatan</h5>
                        <table class="table table-sm">
                            <tr><td>Sehat</td><td class="text-end"><strong><?php echo $ternak_stats['sehat'];?> ekor</strong></td></tr>
                            <tr><td>Sakit</td><td class="text-end"><strong><?php echo $ternak_stats['sakit'];?> ekor</strong></td></tr>
                        </table>
                    </div>
                </div>
            </div>

            <?php elseif($jenis_laporan == 'kesehatan'): ?>
            <!-- LAPORAN KESEHATAN -->
            <div class="content-card">
                <div class="text-center mb-4">
                    <h3>LAPORAN KESEHATAN TERNAK</h3>
                    <h5>Periode: <?php echo date('F Y', strtotime($periode . '-01'));?></h5>
                </div>

                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="summary-box" style="background:linear-gradient(135deg,#667eea 0%,#764ba2 100%)">
                            <div>Total Pemeriksaan</div>
                            <h3><?php echo $kesehatan_stats['total_pemeriksaan']??0;?></h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box" style="background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%)">
                            <div>Total Biaya</div>
                            <h3><?php echo format_rupiah($kesehatan_stats['total_biaya']??0);?></h3>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="summary-box" style="background:linear-gradient(135deg,#4facfe 0%,#00f2fe 100%)">
                            <div>Rata-rata Biaya</div>
                            <h3><?php echo format_rupiah($kesehatan_stats['rata_biaya']??0);?></h3>
                        </div>
                    </div>
                </div>

                <h5 class="mb-3"><i class="fas fa-chart-pie me-2"></i>Status Kesehatan</h5>
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr><th>Status</th><th class="text-center">Jumlah Kasus</th></tr>
                    </thead>
                    <tbody>
                        <?php $kesehatan_detail->data_seek(0); while($k=$kesehatan_detail->fetch_assoc()):?>
                        <tr>
                            <td><?php echo ucfirst($k['status_kesehatan']);?></td>
                            <td class="text-center"><strong><?php echo $k['jumlah'];?> kasus</strong></td>
                        </tr>
                        <?php endwhile;?>
                    </tbody>
                </table>
            </div>

            <?php elseif($jenis_laporan == 'stok'): ?>
            <!-- LAPORAN STOK PAKAN -->
            <div class="content-card">
                <div class="text-center mb-4">
                    <h3>LAPORAN STOK PAKAN</h3>
                    <h5>Per Tanggal: <?php echo date('d F Y');?></h5>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Pakan</th>
                            <th class="text-center">Stok Saat Ini</th>
                            <th class="text-center">Stok Minimal</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Harga/Satuan</th>
                            <th class="text-end">Nilai Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $stok_pakan->data_seek(0); while($s=$stok_pakan->fetch_assoc()): 
                            $total_nilai_stok += $s['nilai_stok'];
                        ?>
                        <tr>
                            <td><?php echo $s['nama_pakan'];?></td>
                            <td class="text-center"><strong><?php echo $s['jumlah'].' '.$s['satuan'];?></strong></td>
                            <td class="text-center"><?php echo $s['stok_minimal'].' '.$s['satuan'];?></td>
                            <td class="text-center">
                                <?php if($s['jumlah']<$s['stok_minimal']):?>
                                <span class="badge bg-danger">Menipis</span>
                                <?php else:?>
                                <span class="badge bg-success">Aman</span>
                                <?php endif;?>
                            </td>
                            <td class="text-end"><?php echo format_rupiah($s['harga_per_satuan']);?></td>
                            <td class="text-end"><?php echo format_rupiah($s['nilai_stok']);?></td>
                        </tr>
                        <?php endwhile;?>
                        <tr class="table-secondary fw-bold">
                            <td colspan="5" class="text-end">TOTAL NILAI STOK:</td>
                            <td class="text-end"><?php echo format_rupiah($total_nilai_stok);?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <?php endif;?>

            <div class="mt-4 pt-3 border-top text-center text-muted">
                <small>Dicetak pada: <?php echo date('d F Y H:i');?> WIB | Sistem Manajemen Peternakan</small>
            </div>
        </div>
    </div>

    <script>
        function changePeriod(val) {
            window.location.href = '?periode=' + val + '&jenis=<?php echo $jenis_laporan;?>';
        }
    </script>
</body>
</html>
