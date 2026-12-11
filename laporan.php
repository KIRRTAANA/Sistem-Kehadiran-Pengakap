<?php
/*sambungan ke pangkalan data*/
include("connection.php");

/*mulakan session*/
session_start();
	if(!isset($_SESSION['valid'])){
		header('Location:index.php');
	}

/*membuat pertanyaan data dikehendaki*/
$result = mysqli_query($con, "SELECT * FROM kemasukkan 
LEFT JOIN pengguna ON pengguna.id_pengguna=kemasukkan.id_pengguna WHERE kemasukkan.id_pengguna=".$_SESSION['id']."");

$row=mysqli_fetch_array($result);


?>
<!DOCTYPE html>
<html>
<head>
<title>e-Perodua</title>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/style1.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
</head>

<body>
<div class="header">
	<h2>Sistem Tempahan Kereta Perodua</h2>
</div>

<div class="topnav">
	<a href="home.php">Home</a>
	<a href="senarai_tempahan.php">Senarai Kereta</a>
	<a href="#">Laporan</a>
	<a href="logout.php">Log Keluar</a>
</div>
<!--papar maklumat peribadi-->
<h1 align="center" style="color:black;margin-left:100px"> INVOIS PEMkemasukkan</h1>
<h2 align="center" style="color:blue;margin-left:100px"> MAKLUMAT PENGGUNA</h2>
	<table>
      <tr>
        <th>Nama </th>
        <td><?php echo $row['nama'];?></td>
      </tr><br>
	  <tr>
        <th>No Telefon</th>
        <td><?php echo $row['no_telefon'];?></td>
      </tr><br>
	  <tr>
        <th>Alamat</th>
        <td><?php echo $row['alamat'];?></td>
      </tr><br>
     
	</table>

<!--table-->
<h2 align="center" style="color:blue;margin-left:100px">Senarai kemasukkan</h2>
<div style="overflow-x:auto;">
	<table>
	
		<tr>
			<th>No</th>
			<th>No Siri</th>
			<th>Jenis Model</th>
			<th>Kapasiti Enjin</th>
			<th>Transmisi</th>
			<th>Warna</th>
			<th>Harga</th>
			<th>Bayaran</th>
			<th>Padam</th>
		</tr>
		<?php
			$no = 1;
			do	
			{
			echo "<tr>";
				echo "<td>".$no."</td>";
				echo "<td>".$row['id_kemasukkan']."</td>";
				echo "<td>".$row['jenis']."</td>";
				echo "<td>".$row['saiz']."</td>";
				echo "<td>".$row['transmisi']."</td>";
				echo "<td>".$row['warna']."</td>";
				echo "<td>".$row['harga']."</td>";
			echo "<td><a href=\"http://www.maybank2u.com.my \" onClick=\"return confirm('Teruskan Dengan Pembayaran?')\">Klik sini</a></td>";
			echo "<td><a href=\"delete_tempahan2.php?id=$row[id_pengguna]\" onClick=\"return confirm('Hapus item?')\">Batal</a></td>";
			echo "</tr>";
			$no++;
			}while($row=mysqli_fetch_array($result));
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