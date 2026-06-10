<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header('location:index.php');
    exit;
}

// Ambil data ringkasan
$total_pelanggan = 0;
$total_paket = 0;
$total_transaksi = 0;
$pendapatan_hari_ini = 0;

$q1 = mysqli_query($koneksi, "SELECT COUNT(*) as c FROM pelanggan");
if ($q1) $total_pelanggan = mysqli_fetch_assoc($q1)['c'];

$q2 = mysqli_query($koneksi, "SELECT COUNT(*) as c FROM paket");
if ($q2) $total_paket = mysqli_fetch_assoc($q2)['c'];

$q3 = mysqli_query($koneksi, "SELECT COUNT(*) as c FROM transaksi");
if ($q3) $total_transaksi = mysqli_fetch_assoc($q3)['c'];

$q4 = mysqli_query($koneksi, "SELECT SUM(total) as total FROM transaksi WHERE DATE(tgl) = CURDATE()");
if ($q4) $pendapatan_hari_ini = mysqli_fetch_assoc($q4)['total'] ?? 0;

// Transaksi terbaru
$q_txn = mysqli_query($koneksi, "
    SELECT t.id, t.total, t.tgl, p.nama, pk.nama AS nama_paket
    FROM transaksi t
    LEFT JOIN pelanggan p  ON t.id_pelanggan = p.id_pelanggan
    LEFT JOIN paket pk     ON t.id_paket     = pk.id
    ORDER BY t.id DESC LIMIT 5
");

// Tidak ada kolom status, set ke 0 semua
$status_selesai   = 0;
$status_proses    = 0;
$status_antrian   = 0;

$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard — Tampu Laundry</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
/* ===================== RESET & BASE ===================== */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --bg-base:    #0f172a;
    --bg-surface: #1e293b;
    --bg-card:    #1e293b;
    --border:     rgba(255,255,255,0.07);
    --text-main:  #f1f5f9;
    --text-muted: #64748b;
    --text-body:  #94a3b8;
    --accent:     #6366f1;
    --accent-2:   #818cf8;
    --green:      #22c55e;
    --green-dim:  #4ade80;
    --orange:     #f97316;
    --orange-dim: #fb923c;
    --red:        #f43f5e;
    --yellow:     #fbbf24;
    --radius-sm:  8px;
    --radius-md:  12px;
    --radius-lg:  16px;
    --sidebar-w:  230px;
}
html, body { height: 100%; }
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: var(--bg-base);
    color: var(--text-body);
    display: flex;
    min-height: 100vh;
}

/* ===================== SCROLLBAR ===================== */
::-webkit-scrollbar { width: 4px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 99px; }

/* ===================== SIDEBAR ===================== */
.sidebar {
    width: var(--sidebar-w);
    height: 100vh;
    position: fixed;
    top: 0; left: 0;
    background: var(--bg-surface);
    border-right: 0.5px solid var(--border);
    display: flex;
    flex-direction: column;
    padding: 20px 14px;
    gap: 4px;
    z-index: 100;
}
.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 6px 10px 20px;
}
.logo-icon {
    width: 38px; height: 38px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 20px;
    flex-shrink: 0;
}
.logo-text { font-size: 14px; font-weight: 600; color: var(--text-main); line-height: 1.3; }
.logo-sub  { font-size: 11px; color: var(--text-muted); }
.nav-section {
    font-size: 10px;
    color: var(--text-muted);
    text-transform: uppercase;
    letter-spacing: 1.2px;
    padding: 14px 10px 5px;
}
.nav-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 9px 12px;
    border-radius: var(--radius-sm);
    font-size: 13px;
    color: var(--text-body);
    text-decoration: none;
    transition: background .15s, color .15s;
    position: relative;
}
.nav-item:hover { background: rgba(255,255,255,0.06); color: var(--text-main); }
.nav-item.active { background: rgba(99,102,241,0.18); color: var(--accent-2); }
.nav-item i { font-size: 17px; width: 20px; flex-shrink: 0; }
.nav-badge {
    margin-left: auto;
    width: 6px; height: 6px;
    border-radius: 50%;
    background: var(--green);
}
.sidebar-footer {
    margin-top: auto;
    padding-top: 14px;
    border-top: 0.5px solid var(--border);
}

/* ===================== MAIN LAYOUT ===================== */
.main-wrap {
    margin-left: var(--sidebar-w);
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* ===================== TOPBAR ===================== */
.topbar {
    background: var(--bg-surface);
    border-bottom: 0.5px solid var(--border);
    padding: 14px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: sticky;
    top: 0;
    z-index: 50;
}
.topbar-info .page-title { font-size: 16px; font-weight: 600; color: var(--text-main); }
.topbar-info .page-sub   { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
.topbar-actions { display: flex; align-items: center; gap: 10px; }
.icon-btn {
    width: 36px; height: 36px;
    background: rgba(255,255,255,0.05);
    border: 0.5px solid var(--border);
    border-radius: var(--radius-sm);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    color: var(--text-body);
    position: relative;
    text-decoration: none;
    transition: background .15s;
}
.icon-btn:hover { background: rgba(255,255,255,0.1); }
.icon-btn i { font-size: 18px; }
.notif-dot {
    position: absolute;
    top: 6px; right: 6px;
    width: 7px; height: 7px;
    border-radius: 50%;
    background: var(--red);
    border: 1.5px solid var(--bg-surface);
}
.user-pill {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.05);
    border: 0.5px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 6px 12px 6px 6px;
}
.user-avatar {
    width: 26px; height: 26px;
    border-radius: 6px;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 600; color: white;
}
.user-name { font-size: 12px; color: var(--text-main); }

/* ===================== CONTENT ===================== */
.content { padding: 24px 28px; flex: 1; }

/* ===================== WELCOME BANNER ===================== */
.welcome-banner {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #4338ca 100%);
    border: 0.5px solid rgba(99,102,241,0.3);
    border-radius: var(--radius-lg);
    padding: 22px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 22px;
    position: relative;
    overflow: hidden;
}
.welcome-banner::before {
    content: '';
    position: absolute;
    top: -40px; right: -40px;
    width: 160px; height: 160px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}
.wb-greeting { font-size: 19px; font-weight: 600; color: white; margin-bottom: 4px; }
.wb-sub       { font-size: 12px; color: rgba(255,255,255,0.65); }
.wb-clock     { text-align: right; }
.clock-time { font-size: 30px; font-weight: 600; color: white; letter-spacing: 2px; font-family: 'Courier New', monospace; }
.clock-date { font-size: 11px; color: rgba(255,255,255,0.6); margin-top: 4px; }

/* ===================== STAT CARDS ===================== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 22px;
}
.stat-card {
    background: var(--bg-card);
    border: 0.5px solid var(--border);
    border-radius: var(--radius-md);
    padding: 20px;
    transition: border-color .2s;
}
.stat-card:hover { border-color: rgba(255,255,255,0.15); }
.stat-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
}
.stat-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 20px;
}
.si-indigo { background: rgba(99,102,241,0.18); color: var(--accent-2); }
.si-green  { background: rgba(34,197,94,0.18);  color: var(--green-dim); }
.si-orange { background: rgba(249,115,22,0.18); color: var(--orange-dim); }
.stat-pill {
    font-size: 11px;
    padding: 3px 9px;
    border-radius: 99px;
    font-weight: 600;
}
.pill-up   { background: rgba(34,197,94,0.15);   color: var(--green-dim); }
.pill-info { background: rgba(99,102,241,0.15);  color: var(--accent-2); }
.pill-warn { background: rgba(249,115,22,0.15);  color: var(--orange-dim); }
.stat-number { font-size: 32px; font-weight: 700; color: var(--text-main); line-height: 1; }
.stat-label  { font-size: 12px; color: var(--text-muted); margin-top: 5px; }
.stat-bar {
    height: 4px;
    background: rgba(255,255,255,0.06);
    border-radius: 99px;
    margin-top: 16px;
    overflow: hidden;
}
.stat-bar-fill { height: 100%; border-radius: 99px; }

/* ===================== BOTTOM ROW ===================== */
.bottom-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}
.section-card {
    background: var(--bg-card);
    border: 0.5px solid var(--border);
    border-radius: var(--radius-md);
    padding: 20px;
}
.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}
.section-title { font-size: 13px; font-weight: 600; color: var(--text-main); }
.section-link  { font-size: 12px; color: var(--accent); text-decoration: none; }
.section-link:hover { color: var(--accent-2); }

/* ===================== TRANSACTION LIST ===================== */
.txn-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 0.5px solid var(--border);
}
.txn-row:last-child { border: none; padding-bottom: 0; }
.txn-ava {
    width: 34px; height: 34px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 600;
    flex-shrink: 0;
    text-transform: uppercase;
}
.txn-info { flex: 1; min-width: 0; }
.txn-name { font-size: 13px; color: var(--text-main); font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.txn-sub  { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
.txn-amount { font-size: 13px; font-weight: 600; color: var(--green-dim); white-space: nowrap; }
/* Avatar colors cycling */
.ava-0 { background: rgba(99,102,241,0.2);  color: var(--accent-2); }
.ava-1 { background: rgba(34,197,94,0.2);   color: var(--green-dim); }
.ava-2 { background: rgba(249,115,22,0.2);  color: var(--orange-dim); }
.ava-3 { background: rgba(244,63,94,0.2);   color: #fb7185; }
.ava-4 { background: rgba(251,191,36,0.2);  color: var(--yellow); }

/* ===================== STATUS PANEL ===================== */
.status-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 11px 0;
    border-bottom: 0.5px solid var(--border);
}
.status-row:last-of-type { border: none; }
.status-left { display: flex; align-items: center; gap: 10px; }
.status-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}
.sd-green  { background: var(--green); }
.sd-yellow { background: var(--yellow); }
.sd-indigo { background: var(--accent-2); }
.status-name { font-size: 13px; color: var(--text-main); }
.status-right { display: flex; align-items: center; gap: 10px; }
.mini-bar {
    width: 80px; height: 5px;
    background: rgba(255,255,255,0.07);
    border-radius: 99px;
    overflow: hidden;
}
.mini-fill { height: 100%; border-radius: 99px; }
.status-count { font-size: 12px; font-weight: 600; color: var(--text-muted); min-width: 28px; text-align: right; }

/* Revenue card inside section */
.revenue-mini {
    margin-top: 18px;
    background: rgba(99,102,241,0.1);
    border: 0.5px solid rgba(99,102,241,0.25);
    border-radius: var(--radius-sm);
    padding: 14px 16px;
}
.revenue-label {
    font-size: 10px;
    color: var(--accent-2);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 5px;
}
.revenue-value { font-size: 22px; font-weight: 700; color: var(--accent-2); }

/* ===================== EMPTY STATE ===================== */
.empty-state {
    text-align: center;
    padding: 24px;
    color: var(--text-muted);
    font-size: 13px;
}
.empty-state i { font-size: 28px; display: block; margin-bottom: 8px; opacity: .4; }
</style>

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
    <a href="dashboard.php" class="nav-item active">
        <i class="ti ti-layout-dashboard" aria-hidden="true"></i>
        Dashboard
        <span class="nav-badge"></span>
    </a>
    <a href="pelanggan.php" class="nav-item">
        <i class="ti ti-users" aria-hidden="true"></i>
        Pelanggan
    </a>
    <a href="paket.php" class="nav-item">
        <i class="ti ti-package" aria-hidden="true"></i>
        Paket Laundry
    </a>
    <a href="transaksi.php" class="nav-item">
        <i class="ti ti-receipt" aria-hidden="true"></i>
        Transaksi
    </a>

    <div class="nav-section">Analitik</div>
    <a href="laporan.php" class="nav-item">
        <i class="ti ti-chart-bar" aria-hidden="true"></i>
        Laporan
    </a>

    <div class="sidebar-footer">
        <a href="logout.php" class="nav-item" style="color:#f43f5e;">
            <i class="ti ti-logout" aria-hidden="true"></i>
            Logout
        </a>
    </div>
</div>

<!-- MAIN WRAP -->
<div class="main-wrap">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-info">
            <div class="page-title">Dashboard</div>
            <div class="page-sub" id="topbar-date">Memuat tanggal...</div>
        </div>
        <div class="topbar-actions">
            <div class="icon-btn" title="Notifikasi">
                <i class="ti ti-bell" aria-hidden="true"></i>
                <div class="notif-dot"></div>
            </div>
            <div class="user-pill">
                <div class="user-avatar"><?= strtoupper(substr($username, 0, 2)) ?></div>
                <div class="user-name"><?= htmlspecialchars($username) ?></div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- WELCOME BANNER -->
        <div class="welcome-banner">
            <div>
                <div class="wb-greeting">👋 Selamat datang di laundry <?= htmlspecialchars($username) ?>!</div>
                <div class="wb-sub"></div>
            </div>
            <div class="wb-clock">
                <div class="clock-time" id="live-clock">00:00:00</div>
                <div class="clock-date" id="live-date">Loading...</div>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-grid">

            <!-- Pelanggan -->
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-icon si-indigo">
                        <i class="ti ti-users" aria-hidden="true"></i>
                    </div>
                    <div class="stat-pill pill-info">Terdaftar</div>
                </div>
                <div class="stat-number"><?= number_format($total_pelanggan) ?></div>
                <div class="stat-label">Total Pelanggan</div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width:72%;background:#6366f1;"></div>
                </div>
            </div>

            <!-- Paket -->
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-icon si-green">
                        <i class="ti ti-package" aria-hidden="true"></i>
                    </div>
                    <div class="stat-pill pill-up">Aktif</div>
                </div>
                <div class="stat-number"><?= number_format($total_paket) ?></div>
                <div class="stat-label">Jenis Paket</div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width:55%;background:#22c55e;"></div>
                </div>
            </div>

            <!-- Transaksi -->
            <div class="stat-card">
                <div class="stat-card-header">
                    <div class="stat-icon si-orange">
                        <i class="ti ti-receipt" aria-hidden="true"></i>
                    </div>
                    <div class="stat-pill pill-warn">Bulan ini</div>
                </div>
                <div class="stat-number"><?= number_format($total_transaksi) ?></div>
                <div class="stat-label">Total Transaksi</div>
                <div class="stat-bar">
                    <div class="stat-bar-fill" style="width:85%;background:#f97316;"></div>
                </div>
            </div>

        </div>

        <!-- BOTTOM GRID -->
        <div class="bottom-grid" style="grid-template-columns:1fr;">

            <!-- Transaksi Terbaru -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">Transaksi Terbaru</div>
                    <a href="transaksi.php" class="section-link">Lihat semua →</a>
                </div>

                <?php
                $colors = ['ava-0','ava-1','ava-2','ava-3','ava-4'];
                $i = 0;
                if ($q_txn && mysqli_num_rows($q_txn) > 0):
                    while ($txn = mysqli_fetch_assoc($q_txn)):
                        $nama    = $txn['nama']       ?? 'Pelanggan';
                        $paket   = $txn['nama_paket'] ?? 'Paket';
                        $total   = $txn['total']      ?? 0;
                        $inisial = strtoupper(substr($nama, 0, 2));
                        $warna   = $colors[$i % 5];
                ?>
                <div class="txn-row">
                    <div class="txn-ava <?= $warna ?>"><?= $inisial ?></div>
                    <div class="txn-info">
                        <div class="txn-name"><?= htmlspecialchars($nama) ?></div>
                        <div class="txn-sub"><?= htmlspecialchars($paket) ?></div>
                    </div>
                    <div class="txn-amount">Rp <?= number_format($total, 0, ',', '.') ?></div>
                </div>
                <?php $i++; endwhile; else: ?>
                <div class="empty-state">
                    <i class="ti ti-receipt-off" aria-hidden="true"></i>
                    Belum ada transaksi
                </div>
                <?php endif; ?>

                <!-- Pendapatan Hari Ini -->
                <div class="revenue-mini" style="margin-top:18px;">
                    <div class="revenue-label">Pendapatan Hari Ini</div>
                    <div class="revenue-value">
                        Rp <?= number_format($pendapatan_hari_ini, 0, ',', '.') ?>
                    </div>
                </div>
            </div>

        </div>
    </div><!-- /content -->
</div><!-- /main-wrap -->

<script>
/* ---- JAM & TANGGAL REAL-TIME ---- */
const HARI = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
const BULAN = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

function tick() {
    const now = new Date();
    const pad = n => String(n).padStart(2,'0');
    document.getElementById('live-clock').textContent =
        pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());

    const tgl = HARI[now.getDay()] + ', ' + now.getDate() + ' ' + BULAN[now.getMonth()] + ' ' + now.getFullYear();
    document.getElementById('live-date').textContent  = tgl;
    document.getElementById('topbar-date').textContent = tgl;
}
setInterval(tick, 1000);
tick();
</script>

</html>