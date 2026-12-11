<?php
/*sambungan ke pangkalan data*/
include("connection.php");

/*mulakan session*/
session_start();
if(!isset($_SESSION['valid'])){
    header('Location:index.php');
}

/* 1. QUERY JOIN UNTUK LAPORAN (IKUT KEHENDAK LECTURER) */
// Statistik Jantina
$sql_jantina = "SELECT k.jantina, COUNT(k.id_kemasukan) as jumlah FROM kemasukkan k INNER JOIN pengguna p ON k.id_pengguna = p.id_pengguna GROUP BY k.jantina";
$res_jantina = mysqli_query($con, $sql_jantina);

// Statistik Aktiviti
$sql_aktiviti = "SELECT k.aktiviti, COUNT(k.id_kemasukan) as jumlah FROM kemasukkan k INNER JOIN pengguna p ON k.id_pengguna = p.id_pengguna GROUP BY k.aktiviti";
$res_aktiviti = mysqli_query($con, $sql_aktiviti);

// Statistik Komitmen Jawatan (LAPORAN GEMPAK - JOIN 2 TABLE)
$sql_jawatan = "SELECT k.jawatan, COUNT(k.id_kemasukan) as jumlah FROM kemasukkan k INNER JOIN pengguna p ON k.id_pengguna = p.id_pengguna GROUP BY k.jawatan ORDER BY jumlah DESC";
$res_jawatan = mysqli_query($con, $sql_jawatan);

/* 2. QUERY CARIAN */
$strKeyword = isset($_POST["txtKeyword"]) ? mysqli_real_escape_string($con, $_POST["txtKeyword"]) : null;

$query = "SELECT * FROM pengguna INNER JOIN kemasukkan ON pengguna.id_pengguna = kemasukkan.id_pengguna";
if($strKeyword) {
    $query .= " WHERE murid LIKE '%$strKeyword%' OR tingkatan LIKE '%$strKeyword%'";
}
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>e-pengakap | Admin</title>
<meta charset="utf-8">
<link rel="stylesheet" type="text/css" href="css/style11a.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
<style>
    .admin-dashboard { display: flex; justify-content: center; gap: 20px; margin: 20px auto; width: 95%; flex-wrap: wrap; }
    .box-laporan { background: white; border: 2px solid #3498db; border-radius: 10px; padding: 15px; width: 45%; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .box-laporan h3 { text-align: center; color: #2980b9; margin-top: 0; }
    .table-stat { width: 100%; border-collapse: collapse; }
    .table-stat th, .table-stat td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    .table-stat th { background-color: #ebf5fb; }
    .blink { animation: blinker 1.5s linear infinite; color: red; font-family: sans-serif; text-align: center; }
    @keyframes blinker { 50% { opacity: 0; } }
    .main-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
    .main-table th { background-color: #f2f2f2; padding: 10px; }
    .main-table td { padding: 8px; border: 1px solid #ddd; }
</style>
</head>

<body>
<div class="header">
    <h2>Sistem Kehadiran Unit Uniform Pengakap (ADMIN)</h2>
</div>

<div class="topnav">
    <a href="senarai_pengguna_admin.php">Senarai Guru</a>
    <a href="senarai_tempahan_admin1.php">Senarai Nama Murid</a>
    <a href="upload.php">Import Guru</a>
    <a href="logout.php" style="float:right">Log Keluar</a>
</div>

<div style="padding: 20px;">
    <form name="frmSearch" method="post" action="senarai_tempahan_admin1.php">
        <center>
            Carian: <input name="txtKeyword" placeholder="taip nama ATAU tingkatan" type="text" value="<?php echo htmlspecialchars($strKeyword); ?>">
            <input type="submit" value="Cari">
            <input type="button" value="Reset" onclick="window.location.href='senarai_tempahan_admin1.php'">
        </center>
    </form>

    <h1 align="center" style="color:blue;">SENARAI NAMA KEHADIRAN UNIT UNIFORM PENGAKAP</h1>
    
    <div style="overflow-x:auto;">
        <table border="1" class="main-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NO. DAFTAR</th>
                    <th>NAMA MURID</th>
                    <th>NO.KAD PENGENALAN</th>
                    <th>TINGKATAN</th>
                    <th>JANTINA</th>
                    <th>AKTIVITI</th>
                    <th>TARIKH</th>
                    <th>JAWATAN</th>
                    <th>ASRAMA</th>
                    <th>KEMASKINI</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while($row = mysqli_fetch_array($result)) {
                    echo "<tr>";
                    echo "<td>".$no."</td>";
                    echo "<td>".$row['id_kemasukan']."</td>";
                    echo "<td>".$row['murid']."</td>";
                    echo "<td>".$row['ic']."</td>";
                    echo "<td>".$row['tingkatan']."</td>";
                    echo "<td>".$row['jantina']."</td>";
                    echo "<td>".$row['aktiviti']."</td>";
                    echo "<td>".$row['tarikh']."</td>";
                    echo "<td>".$row['jawatan']."</td>";
                    echo "<td>".$row['asrama']."</td>";
                    echo "<td><a href='delete_tempahan.php?id=".$row['id_kemasukan']."' 
					onClick=\"return confirm('Hapus item?')\">Hapus</a></td>";
                    echo "</tr>";
                    $no++;
                }
                ?>
            </tbody>
        </table>
    </div>

    <hr style="margin: 40px 0;">
    <h2 align="center" style="color: #2980b9;">LAPORAN ANALISIS KESELURUHAN </h2>

    <div class="admin-dashboard">
        <div class="box-laporan">
            <h3>Statistik Jantina</h3>
            <table class="table-stat">
                <tr><th>Jantina</th><th>Jumlah</th></tr>
                <?php while($rj = mysqli_fetch_array($res_jantina)) { ?>
                    <tr><td><?php echo strtoupper($rj['jantina']); ?></td><td><?php echo $rj['jumlah']; ?> Murid</td></tr>
                <?php } ?>
            </table>
        </div>

        <div class="box-laporan">
            <h3>Statistik Aktiviti</h3>
            <table class="table-stat">
                <tr><th>Aktiviti</th><th>Jumlah</th></tr>
                <?php while($ra = mysqli_fetch_array($res_aktiviti)) { ?>
                    <tr><td><?php echo strtoupper($ra['aktiviti']); ?></td><td><?php echo $ra['jumlah']; ?> Orang</td></tr>
                <?php } ?>
            </table>
        </div>

        <div class="box-laporan" style="width: 100%; margin-top: 20px; border-color: #27ae60;">
            <h3 style="color: #27ae60;">Analisis Komitmen Mengikut Jawatan</h3>
            <table class="table-stat">
                <tr style="background-color: #eafaf1;">
                    <th>Jawatan</th>
                    <th>Kekuatan Kehadiran (Sesi)</th>
                    <th>Status Komitmen</th>
                </tr>
                <?php while($rjw = mysqli_fetch_array($res_jawatan)) { 
                    // Logik: Tentukan status berdasarkan jumlah hadir
                    $status = ($rjw['jumlah'] >= 3) ? "<b style='color:green;'>SANGAT AKTIF</b>" : "<b style='color:orange;'>AKTIF</b>";
                ?>
                    <tr>
                        <td><?php echo strtoupper($rjw['jawatan']); ?></td>
                        <td><?php echo $rjw['jumlah']; ?> Kali Hadir</td>
                        <td><?php echo $status; ?></td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    </div>

    <p align="center">
        <button onClick="window.print()">Cetak Halaman</button>
    </p>
</div>

<div class="footer">
    <marquee class="blink">HAKCIPTA TERPELIHARA UNIT UNIFORM PENGAKAP SMK CLIFFORD</marquee>
</div>

</body>
</html>