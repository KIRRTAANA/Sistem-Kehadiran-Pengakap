<?php
/*sambungan ke pangkalan data*/
include("connection.php");

/*mulakan session*/
session_start();
	if(!isset($_SESSION['valid'])){
		header('Location:index.php');
	}

/*membuat pertanyaan data dikehendaki*/
$result = mysqli_query($con, "SELECT * FROM pengguna 
INNER JOIN kemasukkan ON pengguna.id_pengguna=kemasukkan.id_pengguna");

?>
<!DOCTYPE html>
<html>
<head>
<title>e-pengakap</title>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/style11.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
<link rel="stylesheet" href="css/tablesort.css">
</head>

<body>
<div class="header">
	<h2>Sistem Kehadiran Unit Uniform Pengakap (GURU)</h2>
</div>

<div class="topnav">
	<a href="#">Senarai Nama</a>
	<a href="tambah_senarai_tempahan.php">Daftar Kehadiran</a>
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
   
   $result=mysqli_query($con,"SELECT * FROM pengguna 
	INNER JOIN kemasukkan ON pengguna.id_pengguna=kemasukkan.id_pengguna
	WHERE murid LIKE '%".$strKeyword."%' or tingkatan LIKE '%".$strKeyword."%' " );
	
	
	?>
	
	<form name="frmSearch" method="post" action="<?php echo $_SERVER['SCRIPT_NAME'];?>">
		<table width="600" border="0">
		<tr>
		<th>
		
		Carian : <input name="txtKeyword" placeholder="taip nama ATAU tingkatan" type="text" id="txtKeyword"value="<?php echo $strKeyword;?>">
					
		<input type="submit" value="Cari">
	
		 <input type="reset" value="Reset" onclick="window.location.href='senarai_tempahan_admin.php'">
	
				</th> 
				</form>
				
		</tr>
		
					
		</table>
	</form>

<!--papar senarai tempahan-->
<div class="column3">
<h1 align="center" style="color:blue;margin-left:100px">SENARAI NAMA KEHADIRAN UNIT UNIFORM PENGAKAP</h1>
<div style="overflow-x:auto;">
<table class="table table-sortable">
	<thead>
		<tr>
			<th>No</th>
			<th>NO. DAFTAR</th>
			<th class = "th-sort-desc">NAMA MURID</th>
			<th>NO.KAD PENGENALAN</th>
			<th>TINGKATAN</th>
			<th>AKTIVITI</th>
			<th>TARIKH</th>
			<th>JANTINA</th>
			<th>JAWATAN</th>
			<th>ASRAMA</th>
			<th>KEMASKINI</th>
		
		</tr></thead>
		<?php
			$no = 1;
			while($row=mysqli_fetch_array($result))	
			{
			echo "<tr>";
				echo "<td>".$no."</td>";
				echo "<td>".$row['id_kemasukan']."</td>";
				echo "<td>".$row['murid']."</td>";
				echo "<td>".$row['ic']."</td>";
				echo "<td>".$row['tingkatan']."</td>";
				echo "<td>".$row['aktiviti']."</td>";
				echo "<td>".$row['tarikh']."</td>";
				echo "<td>".$row['jantina']."</td>";
				echo "<td>".$row['jawatan']."</td>";
				echo "<td>".$row['asrama']."</td>";
				echo "<td><a href=\"delete_tempahan.php?id=$row[id_kemasukan]\" onClick=\"return confirm('Hapus item?')\">Hapus</a></td>";
			echo "</tr>";
			$no++;
			}
		/*tutup sambungan pangkalan data*/
		mysqli_close($con);
		?>
	</table>
	
	<script src="./src/tablesort.js">
</script><br>

</div></div>
<!--fungsi cetak-->
	<p align="center"><br>
		<button onClick="myFunction()">Cetak</button>
		<script>
			function myFunction(){
				window.print();
			}
		</script>
		
		
<div class="footer">
	<p><!DOCTYPE html>
<html>

    <head>
        <title>Example of a blinking text using CSS within a marquee</title>
        <style>
            .blink {
                animation: blinker 1.5s linear infinite;
                color: red;
                font-family: sans-serif;
            }

            @keyframes blinker {
                50% {
                    opacity: 0;
                }
            }
        </style>
    </head>

    <body>
        <marquee class="blink">HAKCIPTA TERPELIHARA UNIT UNIFORM PENGAKAP SMK CLIFFORD</marquee>
    </body>

</html></p>
</div>

</body>
</html>