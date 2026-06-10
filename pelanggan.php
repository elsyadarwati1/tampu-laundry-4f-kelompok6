<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header('location:index.php');
    exit;
}


if (isset($_POST['simpan'])) {

    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    // hanya angka (bersihkan input)
    $telp = preg_replace('/[^0-9]/', '', $_POST['telp']);

    // 🔥 VALIDASI NOMOR HP INDONESIA
    if (!preg_match('/^08[0-9]{8,11}$/', $telp)) {
        echo "<script>
            alert('❌ Nomor HP tidak valid! Gunakan format 08xxxxxxxxxx');
            window.history.back();
        </script>";
        exit;
    }

    // 🔥 CEK DUPLIKAT (NAMA + TELP)
    $cek = mysqli_query($koneksi, "
        SELECT * FROM pelanggan 
        WHERE nama='$nama' AND telp='$telp'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('⚠ Pelanggan sudah terdaftar!');
            window.location='pelanggan.php';
        </script>";
        exit;
    }

    // SIMPAN
    mysqli_query($koneksi, "
        INSERT INTO pelanggan (nama, alamat, telp)
        VALUES ('$nama','$alamat','$telp')
    ");

    header("location: pelanggan.php");
    exit;
}

/* ================= HAPUS ================= */
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan=$id");
    header("location: pelanggan.php");
    exit;
}

/* ================= EDIT ================= */
$edit = false;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $res = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan=$id");
    $row = mysqli_fetch_assoc($res);
    $edit = true;
}

/* ================= UPDATE ================= */
if (isset($_POST['update'])) {

    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $telp = preg_replace('/[^0-9]/', '', $_POST['telp']);

    if (!preg_match('/^08[0-9]{8,11}$/', $telp)) {
        echo "<script>
            alert('❌ Nomor HP tidak valid!');
            window.history.back();
        </script>";
        exit;
    }

    mysqli_query($koneksi, "
        UPDATE pelanggan 
        SET nama='$nama', alamat='$alamat', telp='$telp'
        WHERE id_pelanggan=$id
    ");

    header("location: pelanggan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Pelanggan — Tampu Laundry</title>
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
    --orange-dim: #fb923c;
    --red:        #f43f5e;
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
.main-grid{display:grid;grid-template-columns:320px 1fr;gap:20px;align-items:start;}

/* ===== FORM CARD ===== */
.form-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:22px;position:sticky;top:80px;}
.form-card-title{font-size:14px;font-weight:600;color:var(--text-main);margin-bottom:18px;display:flex;align-items:center;gap:8px;}
.form-card-title i{font-size:18px;color:var(--accent-2);}
.form-edit-banner{background:rgba(249,115,22,0.1);border:0.5px solid rgba(249,115,22,0.3);border-radius:var(--radius-sm);padding:10px 14px;margin-bottom:16px;display:flex;align-items:center;gap:8px;font-size:12px;color:var(--orange-dim);}
.form-edit-banner i{font-size:16px;}
.form-group{margin-bottom:16px;}
.form-label{display:block;font-size:12px;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:.7px;}
.form-control{width:100%;background:rgba(255,255,255,0.05);border:0.5px solid var(--border-md);border-radius:var(--radius-sm);padding:10px 12px;font-size:13px;color:var(--text-main);outline:none;transition:border-color .15s;font-family:inherit;resize:vertical;}
.form-control:focus{border-color:var(--accent);background:rgba(99,102,241,0.08);}
.form-control::placeholder{color:var(--text-muted);}
.btn-submit{width:100%;border:none;border-radius:var(--radius-sm);padding:12px;font-size:14px;font-weight:600;color:white;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:opacity .15s;}
.btn-submit:hover{opacity:.9;}
.btn-submit i{font-size:18px;}
.btn-save{background:linear-gradient(135deg,#6366f1,#8b5cf6);}
.btn-update{background:linear-gradient(135deg,#f97316,#ea580c);}
.btn-cancel{display:flex;align-items:center;justify-content:center;gap:6px;width:100%;margin-top:10px;padding:9px;border-radius:var(--radius-sm);background:rgba(255,255,255,0.05);border:0.5px solid var(--border-md);color:var(--text-body);font-size:13px;text-decoration:none;transition:background .15s;}
.btn-cancel:hover{background:rgba(255,255,255,0.09);color:var(--text-main);}

/* ===== TABLE CARD ===== */
.table-card{background:var(--bg-card);border:0.5px solid var(--border);border-radius:var(--radius-md);padding:22px;}
.table-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;}
.table-title{font-size:14px;font-weight:600;color:var(--text-main);display:flex;align-items:center;gap:8px;}
.table-title i{font-size:18px;color:var(--accent-2);}
.count-pill{font-size:11px;padding:3px 10px;border-radius:99px;background:rgba(99,102,241,0.15);color:var(--accent-2);}
.data-table{width:100%;border-collapse:collapse;}
.data-table th{font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.8px;padding:8px 12px;text-align:left;border-bottom:0.5px solid var(--border);}
.data-table td{font-size:13px;color:var(--text-body);padding:12px 12px;border-bottom:0.5px solid rgba(255,255,255,0.04);vertical-align:middle;}
.data-table tr:last-child td{border:none;}
.data-table tr:hover td{background:rgba(255,255,255,0.03);}
.id-badge{display:inline-flex;align-items:center;justify-content:center;min-width:28px;height:22px;padding:0 7px;border-radius:6px;background:rgba(255,255,255,0.06);font-size:11px;font-weight:600;color:var(--text-muted);}
.pelanggan-name{font-weight:500;color:var(--text-main);}
.alamat-text{font-size:12px;color:var(--text-muted);max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.telp-text{font-size:12px;color:var(--accent-2);font-family:monospace;}
.action-wrap{display:flex;align-items:center;gap:6px;}
.btn-edit{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:var(--radius-sm);background:rgba(249,115,22,0.15);border:0.5px solid rgba(249,115,22,0.3);color:var(--orange-dim);font-size:12px;font-weight:600;text-decoration:none;transition:background .15s;}
.btn-edit:hover{background:rgba(249,115,22,0.25);color:var(--orange-dim);}
.btn-hapus{display:inline-flex;align-items:center;gap:5px;padding:5px 12px;border-radius:var(--radius-sm);background:rgba(244,63,94,0.15);border:0.5px solid rgba(244,63,94,0.3);color:#fb7185;font-size:12px;font-weight:600;text-decoration:none;transition:background .15s;}
.btn-hapus:hover{background:rgba(244,63,94,0.25);color:#fb7185;}
.btn-edit i,.btn-hapus i{font-size:14px;}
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
    <a href="pelanggan.php" class="nav-item active">
        <i class="ti ti-users" aria-hidden="true"></i>Pelanggan
        <span class="nav-badge"></span>
    </a>
    <a href="paket.php"     class="nav-item"><i class="ti ti-package" aria-hidden="true"></i>Paket Laundry</a>
    <a href="transaksi.php" class="nav-item"><i class="ti ti-receipt" aria-hidden="true"></i>Transaksi</a>
    <div class="nav-section">Analitik</div>
    <a href="laporan.php"   class="nav-item"><i class="ti ti-chart-bar" aria-hidden="true"></i>Laporan</a>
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
            <div class="page-title">Pelanggan</div>
            <div class="page-sub">Kelola data member pelanggan laundry</div>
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
                <div class="ph-title">Data Pelanggan</div>
                <div class="ph-sub"></div>
            </div>
            <i class="ti ti-users ph-icon" aria-hidden="true"></i>
        </div>

        <div class="main-grid">

            <!-- FORM -->
            <div class="form-card">
                <div class="form-card-title">
                    <i class="ti ti-<?= $edit ? 'edit' : 'user-plus' ?>" aria-hidden="true"></i>
                    <?= $edit ? 'Edit Pelanggan' : 'Tambah Pelanggan' ?>
                </div>

                <?php if ($edit): ?>
                <div class="form-edit-banner">
                    <i class="ti ti-pencil" aria-hidden="true"></i>
                    Mode edit — mengubah data pelanggan
                </div>
                <?php endif; ?>

                <form method="post">

                    <?php if($edit){ ?>
                    <input type="hidden" name="id" value="<?= $row['id_pelanggan'] ?>">
                    <?php } ?>

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control"
                               placeholder="Nama pelanggan"
                               value="<?= $edit ? htmlspecialchars($row['nama']) : '' ?>" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"
                                  placeholder="Alamat lengkap"><?= $edit ? htmlspecialchars($row['alamat']) : '' ?></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">No HP</label>
                        <input type="text" name="telp" class="form-control"
                               placeholder="08xxxxxxxxxx"
                               value="<?= $edit ? htmlspecialchars($row['telp']) : '' ?>" required>
                    </div>

                    <button type="submit" class="btn-submit <?= $edit ? 'btn-update' : 'btn-save' ?>"
                            name="<?= $edit ? 'update' : 'simpan' ?>">
                        <i class="ti ti-device-floppy" aria-hidden="true"></i>
                        <?= $edit ? 'Update Pelanggan' : 'Simpan Pelanggan' ?>
                    </button>

                    <?php if ($edit): ?>
                    <a href="pelanggan.php" class="btn-cancel">
                        <i class="ti ti-x" style="font-size:14px;" aria-hidden="true"></i>
                        Batal
                    </a>
                    <?php endif; ?>

                </form>
            </div>

            <!-- TABEL -->
            <div class="table-card">
                <div class="table-header">
                    <div class="table-title">
                        <i class="ti ti-list" aria-hidden="true"></i>
                        Daftar Pelanggan
                    </div>
                    <?php
                    $cnt = mysqli_fetch_assoc(mysqli_query($koneksi,"SELECT COUNT(*) as c FROM pelanggan"));
                    ?>
                    <div class="count-pill"><?= $cnt['c'] ?> pelanggan</div>
                </div>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $data = mysqli_query($koneksi,"SELECT * FROM pelanggan ORDER BY id_pelanggan DESC");

                    if ($data && mysqli_num_rows($data) > 0):
                        while($d = mysqli_fetch_assoc($data)):
                    ?>
                    <tr>
                        <td><span class="id-badge"><?= $d['id_pelanggan'] ?></span></td>
                        <td><span class="pelanggan-name"><?= htmlspecialchars($d['nama']) ?></span></td>
                        <td><span class="alamat-text" title="<?= htmlspecialchars($d['alamat']) ?>"><?= htmlspecialchars($d['alamat']) ?></span></td>
                        <td><span class="telp-text"><?= htmlspecialchars($d['telp']) ?></span></td>
                        <td>
                            <div class="action-wrap">
                                <a href="?edit=<?= $d['id_pelanggan'] ?>" class="btn-edit">
                                    <i class="ti ti-edit" aria-hidden="true"></i>Edit
                                </a>
                                <a href="?hapus=<?= $d['id_pelanggan'] ?>" class="btn-hapus"
                                   onclick="return confirm('Hapus pelanggan <?= htmlspecialchars($d['nama']) ?>?')">
                                    <i class="ti ti-trash" aria-hidden="true"></i>Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr class="empty-row">
                        <td colspan="5">
                            <i class="ti ti-users-off" aria-hidden="true"></i>
                            Belum ada pelanggan
                        </td>
                    </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div><!-- /content -->
</div><!-- /main-wrap -->

</body>
</html>