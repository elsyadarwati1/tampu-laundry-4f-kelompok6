<?php
session_start();
include 'koneksi.php';

if(isset($_POST['otp'])){

    $otp = $_POST['otp'];

    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE otp='$otp'");

    if(mysqli_num_rows($cek) > 0){

        $data = mysqli_fetch_assoc($cek);

        // cek expired
        if($data['otp_expired'] >= date("Y-m-d H:i:s")){

            $_SESSION['email_reset'] = $data['email'];

            header("Location: reset_password.php");
            exit;

        }else{
            echo "OTP sudah expired";
        }

    }else{
        echo "OTP salah";
    }

}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Verifikasi OTP</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">

<div class="card p-4" style="width:400px;">

<h4 class="text-center mb-3">Verifikasi OTP</h4>

<form method="POST">

<div class="mb-3">
<input type="text" name="otp" class="form-control" placeholder="Masukkan OTP" required>
</div>

<button type="submit" class="btn btn-primary w-100">
Verifikasi
</button>

</form>

</div>

</div>

</body>
</html>