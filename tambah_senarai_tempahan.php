<?php
/*Program pengurusan pinjaman peralatan ICT */
include("connection.php"); 

/*mulakan session*/
session_start();

if(!isset($_SESSION['valid'])) {
	header('Location: index.php');
}

	/*membuat pertanyaan data dikehendaki */
	$result = mysqli_query($con,"SELECT * from kemasukkan");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>e-pengakap</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><!--responsive website-->
<link rel="stylesheet" type="text/css" href="css/style11.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
<link rel="stylesheet" type="text/css" href="css/style3.css">
</head>

<body>

<div class="header">
  <h2>Sistem Kehadiran Unit Uniform Pengakap (GURU)</h2>
</div>

<div class="topnav">
	<a href="senarai_tempahan_admin.php">Senarai Kehadiran</a>
	<a href="#">Daftar Kehadiran</a>
	<a href="logout.php">Log Keluar</a>
</div>
<!--tambah senarai-->
<h1 align="center">BORANG KEHADIRAN</h1>
<form name="form1" method="post" action="proses_tambah_senarai_tempahan.php">
<div class="container">
	<div class="row">
      <div class="col-25">
        <label for="murid">NAMA MURID : </label>
      </div>
      <div class="col-75">
	   <input id="murid" size = "20" name="murid" style="font-size:12pt">
                 </input>
      </div>
    </div>


 <div class="row">
      <div class="col-25">
        <label for="ic">NO.KAD PENGENALAN </label>
      </div>
      <div class="col-75">
	   <input id="ic" size = "20" name="ic" style="font-size:12pt">
       </input>
      </div>
    </div>	
	
<div class="row">
      <div class="col-25">
        <label for="tingkatan"> KELAS </label>
      </div>
      <div class="col-75">
	   <input id="tingkatan" size = "20" name="tingkatan" style="font-size:12pt">
       </input>
      </div>
    </div>	
	
<div class="row">
      <div class="col-25">
        <label for="aktiviti"> AKTIVITI </label>
      </div>
      <div class="col-75">
	   <input id="aktiviti" size = "20" name="aktiviti" style="font-size:12pt">
       </input>
      </div>
    </div>	
	
	<div class="row">
      <div class="col-25">
        <label for="date">TARIKH : </label>
      </div>
      <div class="col-75">
	   <input type="date" id="date" name="tarikh">
                 </input>
      </div>
    </div>
	
<div class="row">
      <div class="col-25">
<label for="jawatan">JAWATAN :</label>
</div>
<div class="col-75">
<select name="jawatan" id="jawatan">
  <option value="Pengerusi">Pengerusi</option>
  <option value="Naib Pengerusi">Naib pengerusi</option>
  <option value="Setiausaha">Setiausaha</option>
  <option value="Bendahari">Bendahari</option>
  <option value="Ajk">Ajk</option>
  <option value="Ahlibiasa">Ahli Biasa </option>
</select>
</div>
</div> 
	
	<div class="row">
  <div class="col-25">
        <label for="jantina">JANTINA:</label>
      </div>
  <input type="checkbox" id="jantina" name="jantina" value="PEREMPUAN">
  <label for="PEREMPUAN"> PEREMPUAN</label>
  <input type="checkbox" id="jantina" name="jantina" value="LELAKI">
  <label for="LELAKI"> LELAKI </label>
  	</input></div>
	
<div class="row">
  <div class="col-25">
        <label for="asrama">ASRAMA :</label>
      </div>
  <input type="checkbox" id="asrama" name="asrama" value="YA">
  <label for="YA"> YA</label>
  <input type="checkbox" id="asrama" name="asrama" value="TIDAK">
  <label for="TIDAK"> TIDAK </label>
  	</input></div>	
	
   <div class="row">
      <input type="submit" name="submit" value="Tambah">
    </div>
  </form>
</div>
	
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

</html></</p>
</div>
</body>
</html>
