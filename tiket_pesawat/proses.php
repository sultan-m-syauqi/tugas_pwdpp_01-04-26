<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$nama   = $_POST['nama'];
$kode   = $_POST['kode'];
$kelas  = $_POST['kelas'];
$jumlah = (int) $_POST['jumlah'];

if($kode=="GRD"){
    $pesawat = "Garuda";
    if($kelas=="Eksekutif") $harga=1500000;
    elseif($kelas=="Bisnis") $harga=900000;
    else $harga=500000;
}
elseif($kode=="MPT"){
    $pesawat = "Merpati";
    if($kelas=="Eksekutif") $harga=1200000;
    elseif($kelas=="Bisnis") $harga=800000;
    else $harga=400000;
}
else{
    $pesawat = "Batavia";
    if($kelas=="Eksekutif") $harga=1000000;
    elseif($kelas=="Bisnis") $harga=700000;
    else $harga=300000;
}

$total = $harga * $jumlah;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Pemesanan</title>
    <style>
        .hasil{
            width: 420px;
            border: 1px solid #000;
            padding: 15px;
            margin: 40px auto;
            font-family: Courier New;
        }
        .btn{
            text-align: center;
            margin-top: 10px;
        }
        a{
            text-decoration: none;
            border: 1px solid black;
            padding: 5px 10px;
            color: black;
            margin: 3px;
        }
    </style>
</head>
<body>

<div class="hasil">
<pre>
====================================
PEMESANAN TIKET ONLINE
JAKARTA - MALAYSIA
====================================

Nama         : <?= $nama ?>

Nama Pesawat : <?= $pesawat ?>

Kelas        : <?= $kelas ?>

Harga Tiket  : Rp <?= number_format($harga,0,',','.') ?>

Jumlah Tiket : <?= $jumlah ?>

------------------------------------
Total Bayar  : Rp <?= number_format($total,0,',','.') ?>

====================================
</pre>

<div class="btn">
    <a href="index.php">Kembali</a>

    <a href="cetak.php?nama=<?= urlencode($nama) ?>
    &pesawat=<?= $pesawat ?>
    &kelas=<?= $kelas ?>
    &jumlah=<?= $jumlah ?>
    &harga=<?= $harga ?>
    &total=<?= $total ?>">
    🖨️ Cetak Tiket
    </a>
</div>

</div>

</body>
</html>