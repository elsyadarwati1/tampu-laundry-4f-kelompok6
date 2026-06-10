<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("location:index.php");
    exit;
}

/* ================= HARI INI ================= */
$harian = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total 
    FROM transaksi 
    WHERE DATE(tgl)=CURDATE()
"));

/* ================= KEMARIN ================= */
$kemarin = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total 
    FROM transaksi 
    WHERE DATE(tgl)=DATE_SUB(CURDATE(),INTERVAL 1 DAY)
"));

/* ================= MINGGU INI ================= */
$mingguan = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total
    FROM transaksi
    WHERE YEARWEEK(tgl,1)=YEARWEEK(CURDATE(),1)
"));

/* ================= MINGGU LALU ================= */
$minggu_lalu = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total
    FROM transaksi
    WHERE YEARWEEK(tgl,1)=YEARWEEK(DATE_SUB(CURDATE(),INTERVAL 7 DAY),1)
"));

/* ================= BULAN INI ================= */
$bulanan = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total 
    FROM transaksi 
    WHERE MONTH(tgl)=MONTH(CURDATE())
    AND YEAR(tgl)=YEAR(CURDATE())
"));

/* ================= BULAN LALU ================= */
$bulan_lalu = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total 
    FROM transaksi 
    WHERE MONTH(tgl)=MONTH(DATE_SUB(CURDATE(),INTERVAL 1 MONTH))
    AND YEAR(tgl)=YEAR(DATE_SUB(CURDATE(),INTERVAL 1 MONTH))
"));

/* ================= TAHUN INI ================= */
$tahunan = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total 
    FROM transaksi 
    WHERE YEAR(tgl)=YEAR(CURDATE())
"));

/* ================= TAHUN LALU ================= */
$tahun_lalu = mysqli_fetch_assoc(mysqli_query($koneksi,"
    SELECT SUM(total) AS total 
    FROM transaksi 
    WHERE YEAR(tgl)=YEAR(CURDATE())-1
"));

/* ================= FUNGSI PERBANDINGAN ================= */
function persentase($sekarang, $lalu) {
    $sekarang = $sekarang ?? 0;
    $lalu     = $lalu     ?? 0;
    if ($lalu == 0) return $sekarang > 0 ? 100 : 0;
    return round((($sekarang - $lalu) / $lalu) * 100, 1);
}

/* ================= GRAFIK 7 HARI ================= */
$grafik7 = mysqli_query($koneksi,"
    SELECT DATE(tgl) as tanggal, SUM(total) as total
    FROM transaksi
    WHERE tgl >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
    GROUP BY DATE(tgl)
    ORDER BY tanggal ASC
");
$labels7 = []; $data7 = [];
while($g = mysqli_fetch_assoc($grafik7)){
    $labels7[] = date('d M', strtotime($g['tanggal']));
    $data7[]   = (int)$g['total'];
}

/* ================= GRAFIK 12 BULAN ================= */
$grafik12 = mysqli_query($koneksi,"
    SELECT MONTH(tgl) as bln, SUM(total) as total
    FROM transaksi
    WHERE YEAR(tgl)=YEAR(CURDATE())
    GROUP BY MONTH(tgl)
");
$BULAN_LABEL = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Ags','Sep','Okt','Nov','Des'];
$data12 = array_fill(0, 12, 0);
while($g = mysqli_fetch_assoc($grafik12)){
    $data12[(int)$g['bln']-1] = (int)$g['total'];
}

/* ================= TOP PELANGGAN ================= */
$topPelanggan = mysqli_query($koneksi,"
    SELECT p.nama, COUNT(t.id) AS total_transaksi, SUM(t.total) AS total_belanja
    FROM transaksi t
    JOIN pelanggan p ON t.id_pelanggan = p.id_pelanggan
    GROUP BY t.id_pelanggan
    ORDER BY total_transaksi DESC
    LIMIT 5
");

/* ================= TOP PAKET ================= */
$topPaket = mysqli_query($koneksi,"
    SELECT pk.nama, COUNT(t.id) AS total
    FROM transaksi t
    JOIN paket pk ON t.id_paket = pk.id
    GROUP BY t.id_paket
    ORDER BY total DESC
    LIMIT 5
");

/* ================= SEMUA TRANSAKSI ================= */
$allTrx = mysqli_query($koneksi,"
    SELECT t.id, p.nama AS nama_pelanggan, pk.nama AS nama_paket,
           t.jumlah, t.total, t.tgl
    FROM transaksi t
    JOIN pelanggan p  ON t.id_pelanggan = p.id_pelanggan
    JOIN paket pk     ON t.id_paket     = pk.id
    ORDER BY t.id DESC
");
$trx_array = [];
while($r = mysqli_fetch_assoc($allTrx)) $trx_array[] = $r;

$username   = $_SESSION['username'];
$pct_hari   = persentase($harian['total'],   $kemarin['total']);
$pct_minggu = persentase($mingguan['total'], $minggu_lalu['total']);
$pct_bulan  = persentase($bulanan['total'],  $bulan_lalu['total']);
$pct_tahun  = persentase($tahunan['total'],  $tahun_lalu['total']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Laporan — Tampu Laundry</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf-autotable@3.8.2/dist/jspdf.plugin.autotable.min.js"></script>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
    --bg-base:#0f172a;--bg-surface:#1e293b;--bg-card:#1e293b;
    --border:rgba(255,255,255,0.07);--border-md:rgba(255,255,255,0.12);
    --text-main:#f1f5f9;--text-muted:#64748b;--text-body:#94a3b8;
    --accent:#6366f1;--accent-2:#818cf8;
    --green:#22c55e;--green-dim:#4ade80;
    --orange:#f97316;--orange-dim:#fb923c;
    --red:#f43f5e;--yellow:#fbbf24;
    --radius-sm:8px;--radius-md:12px;--radius-lg:16px;--sidebar-w:230px;
}
html,body{height:100%;}
body{font-family:'Segoe UI',Arial,sans-serif;background:var(--bg-base);color:var(--text-body);display:flex;min-height:100vh;}
::-webkit-scrollbar{width:4px;}
::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.1);border-radius:99px;}

.sidebar{width:var(--sidebar-w);height:100vh;position:fixed;top:0;left:0;background:var(--bg-surface);border-right:0.5px solid var(--border);display:flex;flex-direction:column;padding:20px 14px;gap:4px;z-index:100;}
.sidebar-logo{display:flex;align-items:center;gap:12px;padding:6px 10px 20px;}
.logo-icon{width:38px;height:38px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-size:20px;flex-shrink:0;}
.logo-text{font-size:14px;font-weight:600;color:var(--text-main);line-height:1.3;}
.logo-sub{font-size:11px;color:var(--text-muted);}
.nav-section{font-size:10px;color:var(--text-muted);text-transform:uppercase;letter-spacing:1.2px;padding:14px 10px 5px;}
.nav-item{display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:var(--radius-sm);font-size:13px;color:var(--text-body);text-decoration:none;transition:background .15s,color .15s;}
.nav-item:hover{background:rgba(255,255,255,0.06);color:var(--text-main);}
.nav-item.active{background:rgba(99,102,241,0.18);color:var(--accent-2);}
.nav-item i{font-size:17px;width:20px;flex-shrink:0;}
.nav-badge{margin-left:auto;width:6px;height:6px;border-radius:50%;background:var(--green);}
.sidebar-footer{margin-top:auto;padding-top:14px;border-top:0.5px solid var(--border);}

.main-wrap{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;}
.topbar{background:var(--bg-surface);border-bottom:0.5px solid var(--border);padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.page-title{font-size:16px;font-weight:600;color:var(--text-main);}
.page-sub{font-size:12px;color:var(--text-muted);margin-top:2px;}
.topbar-right{display:flex;align-items:center;gap:8px;flex-wrap:wrap;}
.user-pill{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.05);border:0.5px solid var(--border);border-radius:var(--radius-sm);padding:6px 12px 6px 6px;}
.user-avatar{width:26px;height:26px;border-radius:6px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:white;}
.user-name{font-size:12px;color:var(--text-main);}

.export-btn{display:inline-flex;align-items:center;gap:6px;padding:7px 13px;border-radius:var(--radius-sm);font-size:12px;font-weight:600;cursor:pointer;border:none;transition:opacity .15s;}
.export-btn:hover{opacity:.85;}
.btn-print{background:rgba(99,102,241,0.2);color:var(--accent-2);}
.btn-pdf{background:rgba(244,63,94,0.2);color:#fb7185;}
.btn-excel{background:rgba(34,197,94,0.2);color:var(--green-dim);}
.export-btn i{font-size:15px;}

.content{padding:24px 28px;flex:1;}

.page-header{background:linear-gradient(135deg,#1e1b4b 0%,#312e81 45%,#4338ca 100%);border:0.5px solid rgba(99,102,241,0.3);border-radius:var(--radius-lg);padding:22px 28px;display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;position:relative;overflow:hidden;}
.page-header::before{content:'';position:absolute;top:-40px;right:-40px;width:160px;height:160px;background:rgba(255,255,255,0.04);border-radius:50%;}
.ph-title{font-size:20px;font-weight:600;color:white;margin-bottom:4px;}
.ph-sub{font-size:12px;color:rgba(255,255,255,0.65);}
.ph-icon{font-size:40px;color:rgba(255,255,255,0.2);}

.stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:22px;}
.stat-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:18px;transition:border-color .2s;}
.stat-card:hover{border-color:rgba(255,255,255,0.15);}
.stat-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;}
.stat-icon{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:18px;}
.si-indigo{background:rgba(99,102,241,0.18);color:var(--accent-2);}
.si-green{background:rgba(34,197,94,0.18);color:var(--green-dim);}
.si-orange{background:rgba(249,115,22,0.18);color:var(--orange-dim);}
.si-yellow{background:rgba(251,191,36,0.18);color:var(--yellow);}
.pct-badge{display:inline-flex;align-items:center;gap:3px;font-size:11px;font-weight:600;padding:2px 8px;border-radius:99px;}
.pct-up{background:rgba(34,197,94,0.15);color:var(--green-dim);}
.pct-down{background:rgba(244,63,94,0.15);color:#fb7185;}
.pct-flat{background:rgba(255,255,255,0.07);color:var(--text-muted);}
.stat-value{font-size:18px;font-weight:700;color:var(--text-main);line-height:1;margin-bottom:4px;}
.stat-label{font-size:12px;color:var(--text-muted);}
.stat-compare{font-size:11px;color:var(--text-muted);margin-top:4px;}
.stat-bar{height:3px;background:rgba(255,255,255,0.06);border-radius:99px;margin-top:12px;overflow:hidden;}
.stat-bar-fill{height:100%;border-radius:99px;}

.charts-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:22px;}
.chart-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:20px;}
.card-header-row{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;}
.card-title{font-size:13px;font-weight:600;color:var(--text-main);}
.card-badge{font-size:11px;padding:3px 10px;border-radius:99px;background:rgba(99,102,241,0.15);color:var(--accent-2);}
.chart-wrap{position:relative;height:200px;}

.tables-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:22px;}
.table-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:20px;}
.data-table{width:100%;border-collapse:collapse;}
.data-table th{font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.8px;padding:7px 10px;text-align:left;border-bottom:0.5px solid var(--border);}
.data-table td{font-size:13px;color:var(--text-body);padding:10px 10px;border-bottom:0.5px solid rgba(255,255,255,0.04);}
.data-table tr:last-child td{border:none;}
.data-table tr:hover td{background:rgba(255,255,255,0.03);}
.rank-badge{display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;border-radius:5px;font-size:10px;font-weight:700;margin-right:6px;}
.rank-1{background:rgba(251,191,36,0.2);color:var(--yellow);}
.rank-2{background:rgba(148,163,184,0.2);color:#94a3b8;}
.rank-3{background:rgba(249,115,22,0.2);color:var(--orange-dim);}
.rank-n{background:rgba(255,255,255,0.06);color:var(--text-muted);}
.amount-green{color:var(--green-dim);font-weight:600;}
.count-pill{display:inline-block;background:rgba(99,102,241,0.15);color:var(--accent-2);font-size:11px;padding:2px 8px;border-radius:99px;font-weight:600;}
.empty-row td{text-align:center;padding:20px;color:var(--text-muted);}

.full-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:20px;}
.tgl-text{font-size:12px;color:var(--text-muted);}
.paket-pill{display:inline-block;background:rgba(99,102,241,0.15);color:var(--accent-2);font-size:11px;padding:2px 8px;border-radius:99px;}
.total-badge{display:inline-block;background:rgba(34,197,94,0.15);color:var(--green-dim);font-size:12px;font-weight:700;padding:3px 10px;border-radius:99px;}
.no-badge{display:inline-flex;align-items:center;justify-content:center;width:22px;height:22px;border-radius:5px;background:rgba(255,255,255,0.06);font-size:11px;color:var(--text-muted);}

@media print {
    .sidebar,.topbar,.export-btn,.no-print{display:none!important;}
    .main-wrap{margin-left:0!important;}
    body{background:white!important;color:black!important;display:block!important;}
    .content{padding:10px!important;}
    .page-header{background:#312e81!important;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    .stat-card,.chart-card,.table-card,.full-card{background:white!important;border:1px solid #ddd!important;}
    .stat-value,.card-title,.ph-title,.data-table td{color:black!important;}
    .stat-label,.stat-compare,.tgl-text,.data-table th{color:#555!important;}
    .data-table th{border-bottom:1px solid #ccc!important;}
    .data-table td{border-bottom:1px solid #eee!important;}
    .charts-row,.tables-row,.stats-grid{display:grid!important;}
    .amount-green{color:#16a34a!important;}
    .total-badge{background:#dcfce7!important;color:#16a34a!important;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    .paket-pill{background:#ede9fe!important;color:#6d28d9!important;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    .count-pill{background:#ede9fe!important;color:#6d28d9!important;-webkit-print-color-adjust:exact;print-color-adjust:exact;}
}
</style>
</head>
<body>

<div class="sidebar no-print">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="ti ti-shirt"></i></div>
        <div><div class="logo-text">Tampu Laundry</div><div class="logo-sub"></div></div>
    </div>
    <div class="nav-section">Menu Utama</div>
    <a href="dashboard.php" class="nav-item"><i class="ti ti-layout-dashboard"></i>Dashboard</a>
    <a href="pelanggan.php" class="nav-item"><i class="ti ti-users"></i>Pelanggan</a>
    <a href="paket.php"     class="nav-item"><i class="ti ti-package"></i>Paket Laundry</a>
    <a href="transaksi.php" class="nav-item"><i class="ti ti-receipt"></i>Transaksi</a>
    <div class="nav-section">Analitik</div>
    <a href="laporan.php"   class="nav-item active"><i class="ti ti-chart-bar"></i>Laporan<span class="nav-badge"></span></a>
    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item" style="color:#f43f5e;"><i class="ti ti-logout"></i>Logout</a>
    </div>
</div>

<div class="main-wrap">
<div class="topbar no-print">
    <div>
        <div class="page-title">Laporan Keuangan</div>
        <div class="page-sub">  </div>
    </div>
    <div class="topbar-right">
        <button class="export-btn btn-print" onclick="window.print()"><i class="ti ti-printer"></i> Cetak</button>
        <button class="export-btn btn-pdf"   onclick="exportPDF()"><i class="ti ti-file-type-pdf"></i> PDF</button>
        <button class="export-btn btn-excel" onclick="exportExcel()"><i class="ti ti-file-spreadsheet"></i> Excel</button>
        <div class="user-pill">
            <div class="user-avatar"><?= strtoupper(substr($username,0,2)) ?></div>
            <div class="user-name"><?= htmlspecialchars($username) ?></div>
        </div>
    </div>
</div>

<div class="content" id="laporan-content">

    <div class="page-header">
        <div>
            <div class="ph-title">Laporan Keuangan Tampu Laundry</div>
            <div class="ph-sub">Dicetak: <?= date('d F Y, H:i') ?> WIB &nbsp;|&nbsp; Periode: <?= date('Y') ?></div>
        </div>
        <i class="ti ti-chart-line ph-icon"></i>
    </div>

    <!-- 4 KARTU -->
    <div class="stats-grid">
    <?php
    $cards = [
        ['label'=>'Hari Ini','sub'=>'vs kemarin','val'=>$harian['total']??0,'pct'=>$pct_hari,'icon'=>'ti-sun','cls'=>'si-indigo','bar'=>'#6366f1'],
        ['label'=>'Minggu Ini','sub'=>'vs minggu lalu','val'=>$mingguan['total']??0,'pct'=>$pct_minggu,'icon'=>'ti-calendar-week','cls'=>'si-green','bar'=>'#22c55e'],
        ['label'=>'Bulan Ini','sub'=>'vs bulan lalu','val'=>$bulanan['total']??0,'pct'=>$pct_bulan,'icon'=>'ti-calendar-month','cls'=>'si-orange','bar'=>'#f97316'],
        ['label'=>'Tahun '.date('Y'),'sub'=>'vs tahun lalu','val'=>$tahunan['total']??0,'pct'=>$pct_tahun,'icon'=>'ti-calendar-stats','cls'=>'si-yellow','bar'=>'#fbbf24'],
    ];
    foreach($cards as $c):
        $pct=$c['pct'];
        $pct_class=$pct>0?'pct-up':($pct<0?'pct-down':'pct-flat');
        $pct_icon=$pct>0?'ti-trending-up':($pct<0?'ti-trending-down':'ti-minus');
        $bar_w=min(100, $pct!=0 ? min(100,40+abs($pct)) : 30);
    ?>
    <div class="stat-card">
        <div class="stat-top">
            <div class="stat-icon <?= $c['cls'] ?>"><i class="ti <?= $c['icon'] ?>"></i></div>
            <div class="pct-badge <?= $pct_class ?>">
                <i class="ti <?= $pct_icon ?>" style="font-size:12px;"></i>
                <?= abs($pct) ?>%
            </div>
        </div>
        <div class="stat-value">Rp <?= number_format($c['val'],0,',','.') ?></div>
        <div class="stat-label"><?= $c['label'] ?></div>
        <div class="stat-compare"><?= $c['sub'] ?></div>
        <div class="stat-bar"><div class="stat-bar-fill" style="width:<?= $bar_w ?>%;background:<?= $c['bar'] ?>;"></div></div>
    </div>
    <?php endforeach; ?>
    </div>

    <!-- GRAFIK -->
    <div class="charts-row">
        <div class="chart-card">
            <div class="card-header-row">
                <div class="card-title">Pendapatan 7 Hari Terakhir</div>
                <div class="card-badge">Harian</div>
            </div>
            <div class="chart-wrap"><canvas id="chart7"></canvas></div>
        </div>
        <div class="chart-card">
            <div class="card-header-row">
                <div class="card-title">Pendapatan Per Bulan <?= date('Y') ?></div>
                <div class="card-badge">Tahunan</div>
            </div>
            <div class="chart-wrap"><canvas id="chart12"></canvas></div>
        </div>
    </div>

    <!-- TOP TABLE -->
    <div class="tables-row">
        <div class="table-card">
            <div class="card-header-row">
                <div class="card-title">Top Pelanggan</div>
                <div class="card-badge">5 teratas</div>
            </div>
            <table class="data-table">
                <thead><tr><th>Nama</th><th>Transaksi</th><th>Total</th></tr></thead>
                <tbody>
                <?php
                $rank=1;$rc_list=['rank-1','rank-2','rank-3','rank-n','rank-n'];
                if($topPelanggan&&mysqli_num_rows($topPelanggan)>0):
                    while($p=mysqli_fetch_assoc($topPelanggan)):
                        $rc=$rc_list[min($rank-1,4)];
                ?>
                <tr>
                    <td><span class="rank-badge <?= $rc ?>"><?= $rank ?></span><?= htmlspecialchars($p['nama']) ?></td>
                    <td><span class="count-pill"><?= $p['total_transaksi'] ?>x</span></td>
                    <td class="amount-green">Rp <?= number_format($p['total_belanja'],0,',','.') ?></td>
                </tr>
                <?php $rank++;endwhile;else: ?>
                <tr class="empty-row"><td colspan="3">Belum ada data</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="table-card">
            <div class="card-header-row">
                <div class="card-title">Paket Terlaris</div>
                <div class="card-badge">5 teratas</div>
            </div>
            <table class="data-table">
                <thead><tr><th>Paket</th><th>Total Dipesan</th></tr></thead>
                <tbody>
                <?php
                $rank=1;
                if($topPaket&&mysqli_num_rows($topPaket)>0):
                    while($p=mysqli_fetch_assoc($topPaket)):
                        $rc=$rc_list[min($rank-1,4)];
                ?>
                <tr>
                    <td><span class="rank-badge <?= $rc ?>"><?= $rank ?></span><?= htmlspecialchars($p['nama']) ?></td>
                    <td><span class="count-pill"><?= $p['total'] ?>x</span></td>
                </tr>
                <?php $rank++;endwhile;else: ?>
                <tr class="empty-row"><td colspan="2">Belum ada data</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- RIWAYAT LENGKAP -->
    <div class="full-card">
        <div class="card-header-row">
            <div class="card-title">Riwayat Semua Transaksi</div>
            <div class="card-badge"><?= count($trx_array) ?> transaksi</div>
        </div>
        <table class="data-table" id="trx-table">
            <thead>
                <tr><th>No</th><th>Pelanggan</th><th>Paket</th><th>Jumlah</th><th>Total</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
            <?php foreach($trx_array as $no=>$d): ?>
            <tr>
                <td><span class="no-badge"><?= $no+1 ?></span></td>
                <td><?= htmlspecialchars($d['nama_pelanggan']) ?></td>
                <td><span class="paket-pill"><?= htmlspecialchars($d['nama_paket']) ?></span></td>
                <td style="text-align:center;"><?= $d['jumlah'] ?> kg</td>
                <td><span class="total-badge">Rp <?= number_format($d['total'],0,',','.') ?></span></td>
                <td class="tgl-text"><?= date('d M Y, H:i',strtotime($d['tgl'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if(empty($trx_array)): ?>
            <tr class="empty-row"><td colspan="6">Belum ada transaksi</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>
</div>

<script>
const cOpts = {
    responsive:true, maintainAspectRatio:false,
    plugins:{
        legend:{display:false},
        tooltip:{
            backgroundColor:'#1e293b',borderColor:'rgba(99,102,241,0.3)',borderWidth:1,
            titleColor:'#f1f5f9',bodyColor:'#94a3b8',
            callbacks:{label:ctx=>' Rp '+ctx.raw.toLocaleString('id-ID')}
        }
    },
    scales:{
        x:{grid:{color:'rgba(255,255,255,0.05)'},ticks:{color:'#64748b',font:{size:11}}},
        y:{grid:{color:'rgba(255,255,255,0.05)'},ticks:{color:'#64748b',font:{size:11},callback:v=>'Rp '+(v/1000).toFixed(0)+'k'}}
    }
};

new Chart(document.getElementById('chart7'),{
    type:'line',
    data:{
        labels:<?= json_encode($labels7) ?>,
        datasets:[{data:<?= json_encode($data7) ?>,borderColor:'#6366f1',backgroundColor:'rgba(99,102,241,0.12)',borderWidth:2.5,pointBackgroundColor:'#818cf8',pointRadius:4,fill:true,tension:0.4}]
    },
    options:cOpts
});

const barColors = <?= json_encode(array_map(fn($v)=>$v>0?'rgba(99,102,241,0.75)':'rgba(255,255,255,0.06)',$data12)) ?>;
new Chart(document.getElementById('chart12'),{
    type:'bar',
    data:{
        labels:<?= json_encode($BULAN_LABEL) ?>,
        datasets:[{data:<?= json_encode(array_values($data12)) ?>,backgroundColor:barColors,borderRadius:6,borderSkipped:false}]
    },
    options:cOpts
});

function exportExcel(){
    const wb=XLSX.utils.book_new();
    const ws_data=[
        ['LAPORAN KEUANGAN TAMPU LAUNDRY'],
        ['Tanggal Cetak: '+new Date().toLocaleString('id-ID')],
        [],
        ['RINGKASAN PENDAPATAN'],
        ['Periode','Pendapatan','Perbandingan'],
        ['Hari Ini','<?= number_format($harian['total']??0,0,',','.') ?>','<?= ($pct_hari>=0?'+':'').$pct_hari ?>% vs kemarin'],
        ['Minggu Ini','<?= number_format($mingguan['total']??0,0,',','.') ?>','<?= ($pct_minggu>=0?'+':'').$pct_minggu ?>% vs minggu lalu'],
        ['Bulan Ini','<?= number_format($bulanan['total']??0,0,',','.') ?>','<?= ($pct_bulan>=0?'+':'').$pct_bulan ?>% vs bulan lalu'],
        ['Tahun <?= date('Y') ?>','<?= number_format($tahunan['total']??0,0,',','.') ?>','<?= ($pct_tahun>=0?'+':'').$pct_tahun ?>% vs tahun lalu'],
        [],
        ['RIWAYAT TRANSAKSI'],
        ['No','Pelanggan','Paket','Jumlah (kg)','Total (Rp)','Tanggal'],
    ];
    <?php foreach($trx_array as $i=>$d): ?>
    ws_data.push([<?= $i+1 ?>,<?= json_encode($d['nama_pelanggan']) ?>,<?= json_encode($d['nama_paket']) ?>,<?= $d['jumlah'] ?>,<?= $d['total'] ?>,'<?= date('d/m/Y H:i',strtotime($d['tgl'])) ?>']);
    <?php endforeach; ?>
    const ws=XLSX.utils.aoa_to_sheet(ws_data);
    ws['!cols']=[{wch:5},{wch:22},{wch:18},{wch:12},{wch:16},{wch:18}];
    XLSX.utils.book_append_sheet(wb,ws,'Laporan');
    XLSX.writeFile(wb,'Laporan_Tampu_Laundry_<?= date('Y-m-d') ?>.xlsx');
}

function exportPDF(){
    const {jsPDF}=window.jspdf;
    const doc=new jsPDF({orientation:'landscape',unit:'mm',format:'a4'});
    doc.setFillColor(49,46,129);
    doc.rect(0,0,297,28,'F');
    doc.setTextColor(255,255,255);
    doc.setFontSize(15);doc.setFont('helvetica','bold');
    doc.text('LAPORAN KEUANGAN TAMPU LAUNDRY',14,12);
    doc.setFontSize(8);doc.setFont('helvetica','normal');
    doc.text('Dicetak: <?= date('d F Y, H:i') ?> WIB   |   Periode: <?= date('Y') ?>',14,20);

    doc.autoTable({
        startY:34,
        head:[['Periode','Pendapatan','Perbandingan']],
        body:[
            ['Hari Ini','Rp <?= number_format($harian['total']??0,0,',','.') ?>','<?= ($pct_hari>=0?'+':'').$pct_hari ?>% vs kemarin'],
            ['Minggu Ini','Rp <?= number_format($mingguan['total']??0,0,',','.') ?>','<?= ($pct_minggu>=0?'+':'').$pct_minggu ?>% vs minggu lalu'],
            ['Bulan Ini','Rp <?= number_format($bulanan['total']??0,0,',','.') ?>','<?= ($pct_bulan>=0?'+':'').$pct_bulan ?>% vs bulan lalu'],
            ['Tahun <?= date('Y') ?>','Rp <?= number_format($tahunan['total']??0,0,',','.') ?>','<?= ($pct_tahun>=0?'+':'').$pct_tahun ?>% vs tahun lalu'],
        ],
        theme:'grid',
        headStyles:{fillColor:[99,102,241],textColor:255,fontStyle:'bold'},
        styles:{fontSize:9},margin:{left:14},tableWidth:130,
    });

    const rows=[];
    <?php foreach($trx_array as $i=>$d): ?>
    rows.push([<?= $i+1 ?>,<?= json_encode($d['nama_pelanggan']) ?>,<?= json_encode($d['nama_paket']) ?>,'<?= $d['jumlah'] ?> kg','Rp <?= number_format($d['total'],0,',','.') ?>','<?= date('d/m/Y H:i',strtotime($d['tgl'])) ?>']);
    <?php endforeach; ?>

    doc.autoTable({
        startY:doc.lastAutoTable.finalY+10,
        head:[['No','Pelanggan','Paket','Jumlah','Total','Tanggal']],
        body:rows,
        theme:'striped',
        headStyles:{fillColor:[99,102,241],textColor:255,fontStyle:'bold'},
        alternateRowStyles:{fillColor:[240,240,255]},
        styles:{fontSize:8},margin:{left:14,right:14},
    });

    doc.save('Laporan_Tampu_Laundry_<?= date('Y-m-d') ?>.pdf');
}
</script>
</body>
</html>