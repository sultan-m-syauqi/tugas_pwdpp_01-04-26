<?php
session_start();
if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pemesanan Tiket Online</title>
    <style>
        body{
            font-family: Arial;
        }
        .box{
            width: 420px;
            border: 1px solid #000;
            padding: 15px;
            margin: 40px auto;
        }
        h3{
            text-align: center;
            margin-bottom: 15px;
        }
        table{
            width: 100%;
        }
        td{
            padding: 5px;
        }
        input[type=text], select{
            width: 100%;
            padding: 5px;
        }
        .btn{
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>
<body>

<a href="logout.php">Logout</a>

<div class="box">
    <h3>TIKET ONLINE JAKARTA - MALAYSIA</h3>

    <form method="post" action="proses.php">
        <table>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" required></td>
            </tr>

            <tr>
                <td>Kode Pesawat</td>
                <td>
                    <select name="kode">
                        <option value="GRD">Garuda (GRD)</option>
                        <option value="MPT">Merpati (MPT)</option>
                        <option value="BTV">Batavia (BTV)</option>
                    </select>
                </td>
            </tr>

            <tr>
                <td>Kelas</td>
                <td>
                    <input type="radio" name="kelas" value="Eksekutif" required> Eksekutif<br>
                    <input type="radio" name="kelas" value="Bisnis"> Bisnis<br>
                    <input type="radio" name="kelas" value="Ekonomi"> Ekonomi
                </td>
            </tr>

            <tr>
                <td>Jumlah Tiket</td>
                <td>
                    <select name="jumlah">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                        <option value="5">5</option>
                    </select>
                </td>
            </tr>
        </table>

        <div class="btn">
            <input type="submit" name="simpan" value="SIMPAN">
            <input type="reset" value="BATAL">
        </div>
    </form>
</div>

</body>
</html>