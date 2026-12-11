<?php
include("connection.php");
session_start();

if(!isset($_SESSION['valid'])) {
    header('Location: index.php');
}

// SQL JOIN: Kira bilangan peserta untuk setiap aktiviti
$sql = "SELECT k.aktiviti, COUNT(k.id_pengguna) as jumlah 
        FROM kemasukkan k
        JOIN pengguna p ON k.id_pengguna = p.id_pengguna
        GROUP BY k.aktiviti";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Aktiviti</title>
    <link rel="stylesheet" type="text/css" href="css/style1.css">
    <style>
        .container { width: 80%; margin: 20px auto; background: #fff; padding: 20px; border: 2px solid #333; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 10px; text-align: left; }
        th { background: #eee; }
    </style>
</head>
<body>
    <div class="container">
        <button onclick="window.print()" style="float:right;">Cetak</button>
        <h2>STATISTIK KEHADIRAN MENGIKUT AKTIVITI</h2>
        <p>Tarikh: <?php echo date("d-m-Y"); ?></p>
        <hr>
        <table>
            <tr>
                <th>Nama Aktiviti</th>
                <th>Jumlah Kehadiran</th>
            </tr>
            <?php while($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td><?php echo $row['aktiviti']; ?></td>
                <td><?php echo $row['jumlah']; ?> Peserta</td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="home.php">Kembali ke Home</a>
    </div>
</body>
</html>