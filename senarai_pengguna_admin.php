<?php
/*sambungan ke pangkalan data*/
include("connection.php");

/*mulakan session*/
session_start();
	if(!isset($_SESSION['valid'])){
		header('Location:index.php');
	}

/*membuat pertanyaan data dikehendaki*/
$result=mysqli_query($con, "SELECT * from pengguna");

?>
<!DOCTYPE html>
<html>
<head>
<title>e-pengakap</title>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/style11a.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
</head>

<body>
<div class="header">
	<h2>Sistem Kehadiran Unit Uniform Pengakap(ADMIN)</h2>
</div>

<div class="topnav">
	<a href="senarai_pengguna_admin.php">Senarai Guru</a>
	<a href="senarai_tempahan_admin1.php">Senarai Nama Murid</a>
	<a href="upload.php">Import Guru</a>
	<a href="logout.php">Log Keluar</a>
</div>

<?php
	//fungsi search
	ini_set('display_errors', 1);
	error_reporting(~0);

	$strKeyword = null;

	if(isset($_POST["txtKeyword"]))
	{
		$strKeyword = $_POST["txtKeyword"];
	}
   
   $result=mysqli_query($con,"SELECT * from pengguna WHERE nama LIKE '%".$strKeyword."%' ");

	?>
	
	<form name="frmSearch" method="post" action="<?php echo $_SERVER['SCRIPT_NAME'];?>">
		<table width="300" border="0" align="center" style="margin: 20px auto;">
		<tr>
		<th>Carian : 
		<input name="txtKeyword" placeholder="Sila taip nama pengguna" type="text" id="txtKeyword" value="<?php echo $strKeyword;?>">
		<input type="submit" value="Cari">
		<input type="reset" value="Reset" onclick="window.location.href='senarai_pengguna_admin.php'">
		</th>
		
		</tr>
		</table>
	</form>

<h1 align="center" style="color:blue;">Senarai Pengguna (GURU)</h1>
<div style="overflow-x:auto;">
	<table border="1" align="center" width="80%" style="border-collapse: collapse;">
		<tr style="background-color: #ffcccc;">
			<th>No</th>
			<th>Nama Guru</th>
			<th>Kemaskini</th>
		</tr>
		<?php
			$no = 1;
			while($row=mysqli_fetch_array($result))
			{
			echo "<tr>";
				echo "<td align='center'>".$no."</td>";
				echo "<td>".$row['nama']."</td>";
				echo "<td align='center'><a href=\"delete_pengguna.php?id=$row[id_pengguna]\" onClick=\"return confirm('Hapus pengguna?')\" style='color:red;'>Hapus</a></td>";
			echo "</tr>";
			$no++;
			}
		/*tutup sambungan pangkalan data*/
		mysqli_close($con);
		?>
	</table><br>

</div>
<p align="center"><br>
		<button onClick="window.print()">Cetak</button>
    </p>

<div class="footer">
	<style>
		.blink {
			animation: blinker 1.5s linear infinite;
			color: red;
			font-family: sans-serif;
			text-align: center;
		}
		@keyframes blinker {
			50% { opacity: 0; }
		}
	</style>
	<marquee class="blink">HAKCIPTA TERPELIHARA UNIT UNIFORM PENGAKAP SMK CLIFFORD</marquee>
</div>

</body>
</html>