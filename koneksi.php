<?php
$koneksi = mysqli_connect("localhost", "root", "", "laundry");
if (!$koneksi) { die("Koneksi gagal: " . mysqli_connect_error()); }
?>