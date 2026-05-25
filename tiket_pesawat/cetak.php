<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

$nama    = $_GET['nama'];
$pesawat = $_GET['pesawat'];
$kelas   = $_GET['kelas'];
$jumlah  = (int) $_GET['jumlah'];
$harga   = (int) $_GET['harga'];
$total   = (int) $_GET['total'];

$tanggal = date("d-m-Y");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Tiket</title>
    <style>
        body{
            font-family: Courier New;
        }
        .tiket{
            width: 420px;
            border: 1px solid black;
            padding: 15px;
            margin: 40px auto;
        }
        .btn{
            text-align: center;
            margin-top: 10px;
        }
        button, a{
            padding: 6px 12px;
            border: 1px solid black;
            background: none;
            cursor: pointer;
            text-decoration: none;
            color: black;
            margin: 3px;
        }

        @media print {
            .btn{
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="tiket">
<pre>
====================================
        TIKET PESAWAT
   JAKARTA - MALAYSIA
====================================
Tanggal      : <?= $tanggal ?>

Nama         : <?= $nama ?>

Maskapai     : <?= $pesawat ?>

Kelas        : <?= $kelas ?>

Harga Tiket  : Rp <?= number_format($harga,0,',','.') ?>

Jumlah Tiket : <?= $jumlah ?>

------------------------------------
TOTAL BAYAR  : Rp <?= number_format($total,0,',','.') ?>

====================================
   TERIMA KASIH
====================================
</pre>

<div class="btn">
    <button onclick="window.print()">🖨️ Cetak</button>
    <a href="index.php">Kembali</a>
</div>

</div>

</body>
</html>