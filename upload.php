<?php
/*sambungan ke pangkalan data*/
include("connection.php");

/*mulakan session*/
session_start();
	if(!isset($_SESSION['valid'])){
		header('Location:index.php');
	}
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
	<h3>Sistem Kehadiran Unit Uniform Pengakap</h3>
</div>

<div class="topnav">
	<a href="senarai_pengguna_admin.php">Senarai Guru</a>
	<a href="senarai_tempahan_admin1.php">Senarai Nama Murid</a>
	<a href="upload.php">Import Pekerja</a>
	<a href="logout.php">Log Keluar</a>
</div>
<!--fungsi upload fail csv-->
<div class="row" style="margin-left:100px; margin-right:100px;">
	<h2> Tambah pengguna (Guru) dari fail csv</h2>
		<div class="container">	
			<h2 align="center">Muatnaik fail csv</h2>
			<form action="upload_csv.php" method="post" name="uploadCSV" enctype="multipart/form-data">
				<label>Sila pilih <strong>fail!</strong></label> 
				<p>
				<input type="file" name="file" id="file" accept=".csv">
				</p>
				<div class="row">
				<input type="submit" name="import" value="Muatnaik sekarang!" style="float:left;">
    </div><br>
				<br/>
			</form>
		</div>		
</div></br>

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