<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("location:index.php");
    exit;
}

/* ================= SIMPAN TRANSAKSI ================= */
if (isset($_POST['simpan'])) {

    $id_pelanggan = (int)$_POST['id_pelanggan'];
    $id_paket = (int)$_POST['id_paket'];
    $jumlah = (int)$_POST['jumlah'];

    if ($id_pelanggan == 0 || $id_paket == 0 || $jumlah <= 0) {
        echo "<script>alert('Data tidak valid!');window.history.back();</script>";
        exit;
    }

    $paket = mysqli_query($koneksi, "SELECT * FROM paket WHERE id=$id_paket");
    $data_paket = mysqli_fetch_assoc($paket);

    if (!$data_paket) {
        echo "<script>alert('Paket tidak ditemukan!');window.history.back();</script>";
        exit;
    }

    $harga = $data_paket['harga'];
    $total = $harga * $jumlah;

    mysqli_query($koneksi, "
        INSERT INTO transaksi (id_pelanggan, id_paket, tgl, jumlah, total)
        VALUES ($id_pelanggan, $id_paket, NOW(), $jumlah, $total)
    ");

    header("location: transaksi.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Transaksi — Tampu Laundry</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
    --bg-base:    #0f172a;
    --bg-surface: #1e293b;
    --bg-card:    #1e293b;
    --border:     rgba(255,255,255,0.07);
    --border-md:  rgba(255,255,255,0.12);
    --text-main:  #f1f5f9;
    --text-muted: #64748b;
    --text-body:  #94a3b8;
    --accent:     #6366f1;
    --accent-2:   #818cf8;
    --green:      #22c55e;
    --green-dim:  #4ade80;
    --orange:     #f97316;
    --red:        #f43f5e;
    --yellow:     #fbbf24;
    --radius-sm:  8px;
    --radius-md:  12px;
    --radius-lg:  16px;
    --sidebar-w:  230px;
}
html,body{height:100%;}
body{font-family:'Segoe UI',Arial,sans-serif;background:var(--bg-base);color:var(--text-body);display:flex;min-height:100vh;}
::-webkit-scrollbar{width:4px;}
::-webkit-scrollbar-track{background:transparent;}
::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.1);border-radius:99px;}

/* ===== SIDEBAR ===== */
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

/* ===== MAIN ===== */
.main-wrap{margin-left:var(--sidebar-w);flex:1;display:flex;flex-direction:column;min-height:100vh;}

/* ===== TOPBAR ===== */
.topbar{background:var(--bg-surface);border-bottom:0.5px solid var(--border);padding:14px 28px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50;}
.page-title{font-size:16px;font-weight:600;color:var(--text-main);}
.page-sub{font-size:12px;color:var(--text-muted);margin-top:2px;}
.user-pill{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.05);border:0.5px solid var(--border);border-radius:var(--radius-sm);padding:6px 12px 6px 6px;}
.user-avatar{width:26px;height:26px;border-radius:6px;background:linear-gradient(135deg,#6366f1,#8b5cf6);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:white;}
.user-name{font-size:12px;color:var(--text-main);}

/* ===== CONTENT ===== */
.content{padding:24px 28px;flex:1;}

/* ===== PAGE HEADER ===== */
.page-header{background:linear-gradient(135deg,#1e1b4b 0%,#312e81 45%,#4338ca 100%);border:0.5px solid rgba(99,102,241,0.3);border-radius:var(--radius-lg);padding:22px 28px;display:flex;align-items:center;justify-content:space-between;margin-bottom:22px;position:relative;overflow:hidden;}
.page-header::before{content:'';position:absolute;top:-40px;right:-40px;width:160px;height:160px;background:rgba(255,255,255,0.04);border-radius:50%;}
.ph-title{font-size:20px;font-weight:600;color:white;margin-bottom:4px;}
.ph-sub{font-size:12px;color:rgba(255,255,255,0.65);}
.ph-icon{font-size:40px;color:rgba(255,255,255,0.2);}

/* ===== MAIN GRID ===== */
.main-grid{display:grid;grid-template-columns:360px 1fr;gap:20px;align-items:start;}

/* ===== FORM CARD ===== */
.form-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:22px;position:sticky;top:80px;}
.form-card-title{font-size:14px;font-weight:600;color:var(--text-main);margin-bottom:18px;display:flex;align-items:center;gap:8px;}
.form-card-title i{font-size:18px;color:var(--accent-2);}
.form-group{margin-bottom:16px;}
.form-label{display:block;font-size:12px;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:.7px;}
.form-control{width:100%;background:rgba(255,255,255,0.05);border:0.5px solid var(--border-md);border-radius:var(--radius-sm);padding:10px 12px;font-size:13px;color:var(--text-main);outline:none;transition:border-color .15s;appearance:none;}
.form-control:focus{border-color:var(--accent);background:rgba(99,102,241,0.08);}
.form-control option{background:#1e293b;color:var(--text-main);}
.form-control[readonly]{background:rgba(99,102,241,0.08);border-color:rgba(99,102,241,0.3);color:var(--accent-2);font-weight:600;}
.total-preview{background:rgba(34,197,94,0.08);border:0.5px solid rgba(34,197,94,0.25);border-radius:var(--radius-sm);padding:14px 16px;margin-bottom:16px;display:none;}
.total-preview-label{font-size:11px;color:var(--green-dim);text-transform:uppercase;letter-spacing:.7px;margin-bottom:4px;}
.total-preview-value{font-size:22px;font-weight:700;color:var(--green-dim);}
.btn-submit{width:100%;background:linear-gradient(135deg,#6366f1,#8b5cf6);border:none;border-radius:var(--radius-sm);padding:12px;font-size:14px;font-weight:600;color:white;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:opacity .15s;}
.btn-submit:hover{opacity:.9;}
.btn-submit i{font-size:18px;}

/* ===== TABLE CARD ===== */
.table-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:22px;}
.table-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;}
.table-title{font-size:14px;font-weight:600;color:var(--text-main);display:flex;align-items:center;gap:8px;}
.table-title i{font-size:18px;color:var(--accent-2);}
.count-pill{font-size:11px;padding:3px 10px;border-radius:99px;background:rgba(99,102,241,0.15);color:var(--accent-2);}
.data-table{width:100%;border-collapse:collapse;}
.data-table th{font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.8px;padding:8px 12px;text-align:left;border-bottom:0.5px solid var(--border);}
.data-table th:nth-child(n+4){text-align:center;}
.data-table td{font-size:13px;color:var(--text-body);padding:11px 12px;border-bottom:0.5px solid rgba(255,255,255,0.04);vertical-align:middle;}
.data-table td:nth-child(n+4){text-align:center;}
.data-table tr:last-child td{border:none;}
.data-table tr:hover td{background:rgba(255,255,255,0.03);}
.no-badge{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:6px;background:rgba(255,255,255,0.06);font-size:11px;font-weight:600;color:var(--text-muted);}
.pelanggan-name{font-weight:500;color:var(--text-main);}
.paket-pill{display:inline-block;background:rgba(99,102,241,0.15);color:var(--accent-2);font-size:11px;padding:3px 9px;border-radius:99px;}
.jumlah-badge{display:inline-block;background:rgba(255,255,255,0.07);color:var(--text-body);font-size:12px;font-weight:600;padding:3px 10px;border-radius:99px;}
.total-badge{display:inline-block;background:rgba(34,197,94,0.15);color:var(--green-dim);font-size:12px;font-weight:700;padding:4px 12px;border-radius:99px;}
.tgl-text{font-size:12px;color:var(--text-muted);}
.empty-row td{text-align:center;padding:30px;color:var(--text-muted);}
.empty-row i{font-size:28px;display:block;margin-bottom:8px;opacity:.3;}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="ti ti-shirt" aria-hidden="true"></i></div>
        <div>
            <div class="logo-text">Tampu Laundry</div>
            <div class="logo-sub"></div>
        </div>
    </div>
    <div class="nav-section">Menu Utama</div>
    <a href="dashboard.php" class="nav-item"><i class="ti ti-layout-dashboard" aria-hidden="true"></i>Dashboard</a>
    <a href="pelanggan.php" class="nav-item"><i class="ti ti-users" aria-hidden="true"></i>Pelanggan</a>
    <a href="paket.php"     class="nav-item"><i class="ti ti-package" aria-hidden="true"></i>Paket Laundry</a>
    <a href="transaksi.php" class="nav-item active">
        <i class="ti ti-receipt" aria-hidden="true"></i>Transaksi
        <span class="nav-badge"></span>
    </a>
    <div class="nav-section">Analitik</div>
    <a href="laporan.php" class="nav-item"><i class="ti ti-chart-bar" aria-hidden="true"></i>Laporan</a>
    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item" style="color:#f43f5e;">
            <i class="ti ti-logout" aria-hidden="true"></i>Logout
        </a>
    </div>
</div>

<!-- MAIN -->
<div class="main-wrap">
    <div class="topbar">
        <div>
            <div class="page-title">Transaksi</div>
            <div class="page-sub">Input &amp; riwayat transaksi laundry</div>
        </div>
        <div class="user-pill">
            <div class="user-avatar"><?= strtoupper(substr($_SESSION['username'],0,2)) ?></div>
            <div class="user-name"><?= htmlspecialchars($_SESSION['username']) ?></div>
        </div>
    </div>

    <div class="content">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <div>
                <div class="ph-title">Transaksi Laundry</div>
                <div class="ph-sub">Input pesanan baru &amp; lihat riwayat transaksi</div>
            </div>
            <i class="ti ti-receipt ph-icon" aria-hidden="true"></i>
        </div>

        <div class="main-grid">

            <!-- FORM INPUT -->
            <div class="form-card">
                <div class="form-card-title">
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    Transaksi Baru
                </div>

                <form method="post">

                    <div class="form-group">
                        <label class="form-label">Pelanggan</label>
                        <select name="id_pelanggan" class="form-control" required>
                            <option value="">— Pilih Pelanggan —</option>
                            <?php
                            $p = mysqli_query($koneksi, "SELECT * FROM pelanggan");
                            while ($d = mysqli_fetch_assoc($p)) {
                                echo "<option value='{$d['id_pelanggan']}'>{$d['nama']} — {$d['telp']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Paket Laundry</label>
                        <select name="id_paket" id="paket" class="form-control" required>
                            <option value="">— Pilih Paket —</option>
                            <?php
                            $paket = mysqli_query($koneksi, "SELECT * FROM paket");
                            while ($d = mysqli_fetch_assoc($paket)) {
                                echo "<option value='{$d['id']}' data-harga='{$d['harga']}'>{$d['nama']} — Rp " . number_format($d['harga'],0,',','.') . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Jumlah (Kg / Pcs)</label>
                        <input type="number" name="jumlah" id="jumlah" class="form-control" required min="1" placeholder="Masukkan jumlah">
                    </div>

                    <!-- TOTAL PREVIEW -->
                    <div class="total-preview" id="totalPreview">
                        <div class="total-preview-label">Total Pembayaran</div>
                        <div class="total-preview-value" id="totalValue">Rp 0</div>
                    </div>

                    <input type="hidden" id="total" name="total_display">

                    <button type="submit" class="btn-submit" name="simpan">
                        <i class="ti ti-device-floppy" aria-hidden="true"></i>
                        Simpan Transaksi
                    </button>

                </form>
            </div>

            <!-- TABEL RIWAYAT -->
            <div class="table-card">
                <div class="table-header">
                    <div class="table-title">
                        <i class="ti ti-list" aria-hidden="true"></i>
                        Riwayat Transaksi
                    </div>
                    <?php
                    $cnt = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as c FROM transaksi"));
                    ?>
                    <div class="count-pill"><?= $cnt['c'] ?> transaksi</div>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th>Jumlah</th>
                            <th>Total</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "
                        SELECT t.*, p.nama AS nama_pelanggan, pk.nama AS nama_paket
                        FROM transaksi t
                        JOIN pelanggan p  ON t.id_pelanggan = p.id_pelanggan
                        JOIN paket pk     ON t.id_paket     = pk.id
                        ORDER BY t.id DESC
                    ");

                    if ($data && mysqli_num_rows($data) > 0):
                        while ($d = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <td><span class="no-badge"><?= $no++ ?></span></td>
                        <td><span class="pelanggan-name"><?= htmlspecialchars($d['nama_pelanggan']) ?></span></td>
                        <td><span class="paket-pill"><?= htmlspecialchars($d['nama_paket']) ?></span></td>
                        <td><span class="jumlah-badge"><?= $d['jumlah'] ?> kg</span></td>
                        <td><span class="total-badge">Rp <?= number_format($d['total'],0,',','.') ?></span></td>
                        <td><span class="tgl-text"><?= date('d M Y, H:i', strtotime($d['tgl'])) ?></span></td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr class="empty-row">
                        <td colspan="6">
                            <i class="ti ti-receipt-off" aria-hidden="true"></i>
                            Belum ada transaksi
                        </td>
                    </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div><!-- /content -->
</div><!-- /main-wrap -->

<!-- AUTO HITUNG -->
<script>
const paketEl  = document.getElementById('paket');
const jumlahEl = document.getElementById('jumlah');
const preview  = document.getElementById('totalPreview');
const valueEl  = document.getElementById('totalValue');

function hitung() {
    const harga = paketEl.options[paketEl.selectedIndex]?.getAttribute('data-harga');
    const qty   = jumlahEl.value;
    if (harga && qty && qty > 0) {
        const total = harga * qty;
        valueEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }
}

paketEl.addEventListener('change', hitung);
jumlahEl.addEventListener('input', hitung);
</script>

</body>
</html>