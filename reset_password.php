<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['email_reset'])){
    echo "Akses ditolak";
    exit;
}

if(isset($_POST['password'])){

    $password = $_POST['password'];
    $email = $_SESSION['email_reset'];

    mysqli_query($koneksi, "
        UPDATE user 
        SET password='$password', otp=NULL, otp_expired=NULL 
        WHERE email='$email'
    ");

    session_destroy();

    echo "<script>
        alert('Password berhasil diubah');
        window.location.href='index.php';
    </script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    margin:0;
    height:100vh;
    background-image:url('assets/img/Tampu.jpeg');
    background-size:cover;
    background-position:center;
    display:flex;
    justify-content:center;
    align-items:center;
}

body::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.4);
}

.card-login{
    position:relative;
    z-index:2;
    width:380px;
    background:rgba(251,5,198,0.85);
    padding:30px;
    border-radius:15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.3);
}

.btn-custom{
    background:#0d3b66;
    color:white;
    border:none;
}

.btn-custom:hover{
    background:#155fa0;
}

</style>
</head>

<body>

<div class="card-login">

<h3 class="text-center mb-3">🔑 Reset Password</h3>

<p class="text-center text-dark">
Masukkan password baru
</p>

<form method="POST">

<div class="mb-3">
<input type="password" name="password" class="form-control" placeholder="Password Baru" required>
</div>

<button type="submit" class="btn btn-custom w-100">
Simpan Password
</button>

</form>

<div class="text-center mt-3">
<a href="index.php" class="text-white">
← Kembali ke Login
</a>
</div>

</div>

</body>
</html>