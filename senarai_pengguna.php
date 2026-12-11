<?php
/*sambungan ke pangkalan data*/
include("connection.php");

/*mulakan session*/
session_start();
	if(!isset($_SESSION['valid'])){
		header('Location:index.php');
	}

/*membuat pertanyaan data dikehendaki*/
$result=mysqli_query($con,"SELECT * from pengguna");

?>
<!DOCTYPE html>
<html>
<head>
<title>e-daftar</title>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/style11.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
</head>

<body>
<div class="header">
	<h2>Sistem Pendaftaran Murid Tingkatan 1 (staf)</h2>
</div>

<div class="topnav">
	<a href="senarai_pengguna.php">Senarai Pengguna</a>
	<a href="senarai_tempahan_admin.php">Senarai Kereta</a>
	<a href="tambah_senarai_tempahan.php">Tambah Kereta</a>
	<a href="logout.php">Log Keluar</a>
</div>

<!--form search-->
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
		<table width="300" border="0">
		<tr>
		<th>Carian : 
		<input name="txtKeyword" placeholder="Sila taip nama pengguna" type="text" id="txtKeyword" value="<?php echo $strKeyword;?>">
		<input type="submit" value="Cari">
		<input type="reset" value="Reset" onclick="window.location.href='senarai_pengguna.php'">
		</th>
		
		</tr>
		</table>
	</form>

<!--table-->
<h1 align="center" style="color:blue;margin-left:100px">Senarai Pengguna
</h1>
<div style="overflow-x:auto;">
	<table>
		<tr>
			<th>No</th>
			<th>Nama penjual</th>
			<th>Kemaskini</th>
		</tr>
		<?php
			$no = 1;
			while($row=mysqli_fetch_array($result))
			{
			echo "<tr>";
				echo "<td>".$no."</td>";
				echo "<td>".$row['nama']."</td>";
				echo "<td><a href=\"delete_pengguna.php?id=$row[id_pengguna]\" onClick=\"return confirm('Hapus pengguna?')\">Hapus</a></td>";
			echo "</tr>";
			$no++;
			}
		/*tutup sambungan pangkalan data*/
		mysqli_close($con);
		?>
	</table><br>

</div>
<!--fungsi cetak-->
	<p align="center"><br>
		<button onClick="myFunction()">Cetak</button>
		<script>
			function myFunction(){
				window.print();
			}
		</script>

<div class="footer">
	<p>Hakcipta terpelihara 2022</p>
</div>

</body>
</html>