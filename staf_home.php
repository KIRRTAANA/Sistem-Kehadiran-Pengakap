<?php
/*Program pengurusan pinjaman peralatan ICT */
include("connection.php"); 

/*mulakan session*/
session_start();

if(!isset($_SESSION['valid'])) {
	header('Location: staf_index.php');
}

	/*membuat pertanyaan data dikehendaki */
	$result = mysqli_query($con,"SELECT * from pengguna WHERE id_pengguna=".$_SESSION['id']."");
	
	//dapatkan data
	$row = mysqli_fetch_array($result); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>e-Perodua</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><!--responsive website-->
<link rel="stylesheet" type="text/css" href="css/style11.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
<link rel="stylesheet" type="text/css" href="css/style3.css">
</head>

<body>

<div class="header">
  <h2>Sistem Tempahan Kereta Perodua</h2>
</div>

<div class="topnav">
  <a href="#">Home</a>
  <a href="senarai_tempahan.php">Carian Kereta</a>
  <a href="logout.php">Log Keluar</a>
</div>
	<center><img src="media/imej3.jpg" style="width:45%;""><!--responsive img-->
	<img src="media/imej6.gif" style="width:45%;"">
	</center>
<div class="footer">
  <p>Hakcipta terpelihara 2022</p>
</div>
</body>
</html>
