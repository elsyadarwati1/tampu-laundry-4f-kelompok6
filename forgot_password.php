<?php
session_start();
include 'koneksi.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Kata Sandi</title>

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

.card-reset{
    position:relative;
    z-index:2;
    width:420px;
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

<div class="card-reset">

<h3 class="text-center mb-3">🔑 Lupa Kata Sandi</h3>

<?php
// ================= RESET STATE =================
if(isset($_POST['reset'])){
    unset($_SESSION['otp_sent']);
}

// ================= KIRIM OTP =================
if(isset($_POST['email'])){

    $email = $_POST['email'];

    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE email='$email'");

    if(mysqli_num_rows($cek) > 0){

        $otp = rand(100000, 999999);
        $expired = date("Y-m-d H:i:s", strtotime("+10 minutes"));

        mysqli_query($koneksi, "
            UPDATE user 
            SET otp='$otp', otp_expired='$expired' 
            WHERE email='$email'
        ");

        $_SESSION['otp_sent'] = true;
        $_SESSION['email_reset'] = $email;

        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'elsyadarwati@gmail.com';
            $mail->Password = 'mxkzmcyzhsgrrrzl';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('elsyadarwati@gmail.com', 'Tampu Laundry');
            $mail->addAddress($email);

            $mail->Subject = 'Kode OTP Reset Password';
            $mail->Body = "Kode OTP kamu adalah: $otp (berlaku 10 menit)";

            $mail->send();

            echo "<div class='alert alert-success text-center'>OTP sudah dikirim ke email</div>";

        } catch (Exception $e) {
            echo "<div class='alert alert-danger text-center'>Gagal kirim email</div>";
        }

    }else{
        echo "<div class='alert alert-danger text-center'>Email tidak ditemukan</div>";
    }
}
?>

<!-- ================= STATE UI SWITCH ================= -->

<?php if(!isset($_SESSION['otp_sent']) || $_SESSION['otp_sent'] != true){ ?>

<!-- FORM EMAIL -->
<form method="POST">

<div class="mb-3">
<input type="email" name="email" class="form-control" placeholder="Masukkan Email" required>
</div>

<button type="submit" class="btn btn-custom w-100">
Kirim OTP
</button>

</form>

<?php } else { ?>

<!-- FORM OTP SAJA -->
<div class="alert alert-success text-center">
OTP sudah dikirim ke email kamu
</div>

<form action="verify_otp.php" method="POST">

<div class="mb-3">
<input type="text" name="otp" class="form-control" placeholder="Masukkan OTP" required>
</div>

<button class="btn btn-primary w-100">
🔐 Verifikasi OTP
</button>

</form>

<!-- tombol reset -->
<form method="POST" class="mt-2">
<button name="reset" class="btn btn-link w-100">
Kirim ulang OTP
</button>
</form>

<?php } ?>

<div class="text-center mt-3">
<a href="index.php" class="text-white">← Kembali ke Login</a>
</div>

</div>

</body>
</html>