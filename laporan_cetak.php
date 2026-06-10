<?php
include 'koneksi.php';
if(isset($_GET['all'])) {
    $data = mysqli_query($koneksi,"SELECT t.id, p.nama AS pelanggan, k.nama AS paket, t.tgl, t.jumlah, t.total FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id JOIN paket k ON t.id_paket=k.id ORDER BY t.tgl DESC");
    $title = 'Laporan Semua Transaksi';
} elseif(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $data = mysqli_query($koneksi,"SELECT t.id, p.nama AS pelanggan, k.nama AS paket, t.tgl, t.jumlah, t.total FROM transaksi t JOIN pelanggan p ON t.id_pelanggan=p.id JOIN paket k ON t.id_paket=k.id WHERE t.id=$id");
    $title = 'Laporan Transaksi #'.$id;
} else {
    die('Tidak ada data');
}
?>
<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $title ?></title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><script>function doPrint(){ window.print(); }</script></head><body class="container mt-3"><h3><?= $title ?></h3><button onclick="doPrint()" class="btn btn-primary mb-3">Cetak</button><table class="table table-bordered"><tr><th>No</th><th>Pelanggan</th><th>Paket</th><th>Tanggal</th><th>Jumlah</th><th>Total (Rp)</th></tr><?php $no=1; while($d = mysqli_fetch_array($data)){ echo "<tr><td>$no</td><td>".htmlspecialchars($d['pelanggan'])."</td><td>".htmlspecialchars($d['paket'])."</td><td>".$d['tgl']."</td><td>".$d['jumlah']."</td><td>Rp ".number_format($d['total'],0,',','.')."</td></tr>"; $no++; } ?></table></body></html>