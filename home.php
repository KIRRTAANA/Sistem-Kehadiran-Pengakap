<?php
include("connection.php"); 
session_start();

if(!isset($_SESSION['valid'])) {
	header('Location: index.php');
}

// 1. Ambil data pengguna yang login
$result = mysqli_query($con, "SELECT * from pengguna WHERE id_pengguna='".$_SESSION['id']."'");
$row = mysqli_fetch_array($result); 

// 2. Semak status admin (Hanya Admin nampak laporan)
$status_admin = !empty($row['id_penyelaras']);

if ($status_admin) {
    // FIX: Gunakan jantina terus dari table kemasukkan (elak error p.jantina)
    $res_jantina = mysqli_query($con, "SELECT jantina, COUNT(*) as jumlah FROM kemasukkan GROUP BY jantina");
    $res_aktiviti = mysqli_query($con, "SELECT aktiviti, COUNT(*) as jumlah FROM kemasukkan GROUP BY aktiviti");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<title>e-Pengakap | Home</title>
<link rel="stylesheet" type="text/css" href="css/style1.css">
<style>
    .dashboard { display: flex; justify-content: space-around; padding: 20px; flex-wrap: wrap; gap: 20px; }
    .card { background: white; border: 1px solid #ddd; border-radius: 8px; width: 45%; padding: 15px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #eee; padding: 8px; text-align: left; }
    th { background-color: #f4f4f4; }
    .admin-label { background: red; color: white; padding: 2px 10px; border-radius: 5px; font-size: 12px; }
</style>
</head>

<body>

<div class="header">
  <h2>Sistem Kehadiran Unit Uniform Pengakap</h2>
  <p>Selamat Datang, <?php echo $row['nama']; ?> 
     <?php if($status_admin) echo '<span class="admin-label">ADMIN</span>'; ?>
  </p>
</div>

<div class="topnav">
  <a href="home.php">Home</a>
  <a href="senarai_tempahan.php">Senarai Nama</a>
  <a href="logout.php" style="float:right">Log Keluar</a>
</div>

<center style="margin-top:20px;">
    <img src="images/pengakap.jpg" style="width:30%;">
    <img src="images/scout.jpg" style="width:30%;">
</center>

<hr>

<?php if ($status_admin) : ?>
    <h2 align="center">RINGKASAN LAPORAN KESELURUHAN (ADMIN SAHAJA)</h2>
    <div class="dashboard">
        <div class="card">
            <h3>Statistik Jantina</h3>
            <table>
                <tr><th>Jantina</th><th>Bilangan</th></tr>
                <?php while($rj = mysqli_fetch_array($res_jantina)) { ?>
                <tr>
                    <td><?php echo strtoupper($rj['jantina']); ?></td>
                    <td><?php echo $rj['jumlah']; ?> Orang</td>
                </tr>
                <?php } ?>
            </table>
        </div>

        <div class="card">
            <h3>Statistik Aktiviti</h3>
            <table>
                <tr><th>Aktiviti</th><th>Bilangan</th></tr>
                <?php while($ra = mysqli_fetch_array($res_aktiviti)) { ?>
                <tr>
                    <td><?php echo $ra['aktiviti']; ?></td>
                    <td><?php echo $ra['jumlah']; ?> Orang</td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
<?php else : ?>
    <center><p style="color:gray; padding:50px;">Anda log masuk sebagai ahli. Sila gunakan menu untuk navigasi.</p></center>
<?php endif; ?>

<div class="footer">
    <marquee style="color:red;">HAKCIPTA TERPELIHARA UNIT UNIFORM PENGAKAP SMK CLIFFORD</marquee>
</div>

</body>
</html>