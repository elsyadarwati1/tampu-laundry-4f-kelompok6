<?php
session_start();
include 'koneksi.php';


if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $koneksi->prepare("SELECT * FROM user WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

     if ($result->num_rows > 0) {
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "❌ Username atau Password salah!";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login — Tampu Laundry</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
:root{
    --bg-base:    #0f172a;
    --bg-surface: #1e293b;
    --border:     rgba(255,255,255,0.07);
    --border-md:  rgba(255,255,255,0.12);
    --text-main:  #f1f5f9;
    --text-muted: #64748b;
    --text-body:  #94a3b8;
    --accent:     #6366f1;
    --accent-2:   #818cf8;
    --red:        #f43f5e;
}
html,body{height:100%;}
body{
    font-family:'Segoe UI',Arial,sans-serif;
    background:var(--bg-base);
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    overflow:hidden;
}

/* ===== BACKGROUND BLOBS ===== */
.blob{
    position:absolute;
    border-radius:50%;
    filter:blur(80px);
    opacity:.35;
    pointer-events:none;
}
.blob-1{width:400px;height:400px;background:#6366f1;top:-100px;left:-100px;}
.blob-2{width:300px;height:300px;background:#8b5cf6;bottom:-80px;right:-80px;}
.blob-3{width:200px;height:200px;background:#4338ca;top:50%;left:60%;}

/* ===== CARD ===== */
.login-card{
    position:relative;
    z-index:2;
    width:100%;
    max-width:400px;
    background:var(--bg-surface);
    border:0.5px solid var(--border-md);
    border-radius:20px;
    padding:36px 32px;
    box-shadow:0 25px 60px rgba(0,0,0,0.5);
    margin:20px;
}

/* ===== LOGO ===== */
.logo-wrap{
    display:flex;
    flex-direction:column;
    align-items:center;
    margin-bottom:28px;
}
.logo-icon{
    width:56px;height:56px;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    border-radius:16px;
    display:flex;align-items:center;justify-content:center;
    font-size:28px;color:white;
    margin-bottom:14px;
    box-shadow:0 8px 20px rgba(99,102,241,0.4);
}
.logo-title{font-size:20px;font-weight:700;color:var(--text-main);margin-bottom:4px;}
.logo-sub{font-size:13px;color:var(--text-muted);}

/* ===== ERROR ===== */
.alert-error{
    background:rgba(244,63,94,0.12);
    border:0.5px solid rgba(244,63,94,0.35);
    border-radius:10px;
    padding:10px 14px;
    font-size:13px;
    color:#fb7185;
    margin-bottom:20px;
    display:flex;align-items:center;gap:8px;
}
.alert-error i{font-size:16px;flex-shrink:0;}

/* ===== FORM ===== */
.form-group{margin-bottom:16px;}
.form-label{display:block;font-size:12px;color:var(--text-muted);margin-bottom:6px;text-transform:uppercase;letter-spacing:.7px;}
.input-wrap{position:relative;}
.input-wrap i{
    position:absolute;left:12px;top:50%;transform:translateY(-50%);
    font-size:17px;color:var(--text-muted);pointer-events:none;
}
.form-control{
    width:100%;
    background:rgba(255,255,255,0.05);
    border:0.5px solid var(--border-md);
    border-radius:10px;
    padding:11px 12px 11px 38px;
    font-size:13px;
    color:var(--text-main);
    outline:none;
    transition:border-color .15s,background .15s;
    font-family:inherit;
}
.form-control:focus{
    border-color:var(--accent);
    background:rgba(99,102,241,0.08);
}
.form-control::placeholder{color:var(--text-muted);}

/* ===== TOGGLE PASSWORD ===== */
.toggle-pw{
    position:absolute;right:12px;top:50%;transform:translateY(-50%);
    font-size:17px;color:var(--text-muted);cursor:pointer;
    transition:color .15s;
}
.toggle-pw:hover{color:var(--accent-2);}

/* ===== BUTTON ===== */
.btn-login{
    width:100%;
    background:linear-gradient(135deg,#6366f1,#8b5cf6);
    border:none;
    border-radius:10px;
    padding:12px;
    font-size:14px;
    font-weight:600;
    color:white;
    cursor:pointer;
    display:flex;align-items:center;justify-content:center;gap:8px;
    transition:opacity .15s,transform .1s;
    margin-top:4px;
}
.btn-login:hover{opacity:.9;transform:translateY(-1px);}
.btn-login:active{transform:translateY(0);}
.btn-login i{font-size:18px;}

/* ===== FORGOT ===== */
.forgot-wrap{
    text-align:center;
    margin-top:18px;
}
.forgot-link{
    font-size:13px;
    color:var(--accent-2);
    text-decoration:none;
    display:inline-flex;align-items:center;gap:5px;
    transition:color .15s;
}
.forgot-link:hover{color:var(--text-main);}
.forgot-link i{font-size:15px;}

/* ===== FOOTER ===== */
.card-footer-text{
    text-align:center;
    margin-top:24px;
    padding-top:18px;
    border-top:0.5px solid var(--border);
    font-size:11px;
    color:var(--text-muted);
}
</style>
</head>
<body>

<!-- BACKGROUND BLOBS -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<!-- LOGIN CARD -->
<div class="login-card">

    <!-- LOGO -->
    <div class="logo-wrap">
        <div class="logo-icon"><i class="ti ti-shirt" aria-hidden="true"></i></div>
        <div class="logo-title">Tampu Laundry</div>
        <div class="logo-sub"></div>
    </div>

    <!-- ERROR -->
    <?php if (isset($error)): ?>
    <div class="alert-error">
        <i class="ti ti-alert-circle" aria-hidden="true"></i>
        <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="post">

        <div class="form-group">
            <label class="form-label">Username</label>
            <div class="input-wrap">
                <i class="ti ti-user" aria-hidden="true"></i>
                <input type="text" name="username" class="form-control"
                       placeholder="Masukkan username" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-wrap">
                <i class="ti ti-lock" aria-hidden="true"></i>
                <input type="password" name="password" id="passwordField" class="form-control"
                       placeholder="Masukkan password" required>
                <span class="toggle-pw" onclick="togglePassword()" id="toggleIcon">
                    <i class="ti ti-eye" aria-hidden="true"></i>
                </span>
            </div>
        </div>

        <button type="submit" name="login" class="btn-login">
            <i class="ti ti-login" aria-hidden="true"></i>
            Masuk
        </button>

    </form>

    <!-- LUPA SANDI -->
    <div class="forgot-wrap">
        <a href="forgot_password.php" class="forgot-link">
            <i class="ti ti-key" aria-hidden="true"></i>
            Lupa Kata Sandi?
        </a>
    </div>

    <div class="card-footer-text">
        © <?= date('Y') ?> Tampu Laundry — All rights reserved
    </div>

</div>

<script>
function togglePassword() {
    const field = document.getElementById('passwordField');
    const icon  = document.getElementById('toggleIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.innerHTML = '<i class="ti ti-eye-off"></i>';
    } else {
        field.type = 'password';
        icon.innerHTML = '<i class="ti ti-eye"></i>';
    }
}
</script>

</body>
</html>