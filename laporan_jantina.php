<?php
include("connection.php");
session_start();

// Jika bukan guru/admin, tendang balik ke login
if(!isset($_SESSION['valid'])) {
    header('Location: index.php');
}

// SQL JOIN: Ambil jantina dari table pengguna, kira bilangan dalam table kemasukkan
$sql = "SELECT p.jantina, COUNT(k.id_pengguna) as jumlah 
        FROM kemasukkan k
        JOIN pengguna p ON k.id_pengguna = p.id_pengguna
        GROUP BY p.jantina";

$result = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Jantina</title>
    <link rel="stylesheet" type="text/css" href="css/style1.css">
    <style>
        .container { width: 80%; margin: 20px auto; background: #f9f9f9; padding: 20px; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ccc; padding: 12px; text-align: center; }
        th { background-color: #333; color: white; }
        .print-btn { background: #2ecc71; color: white; padding: 10px 15px; border: none; cursor: pointer; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <button class="print-btn" onclick="window.print()">Cetak Laporan</button>
        <h2 align="center">LAPORAN BILANGAN AHLI MENGIKUT JANTINA</h2>
        <hr>
        <table>
            <tr>
                <th>Jantina</th>
                <th>Bilangan Kehadiran</th>
            </tr>
            <?php while($row = mysqli_fetch_array($result)) { ?>
            <tr>
                <td><?php echo strtoupper($row['jantina']); ?></td>
                <td><?php echo $row['jumlah']; ?> Orang</td>
            </tr>
            <?php } ?>
        </table>
        <br>
        <a href="home.php">Kembali ke Home</a>
    </div>
</body>
</html>