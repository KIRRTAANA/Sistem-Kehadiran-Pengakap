<?php
include("connection.php");



?>
<!DOCTYPE html>
<html>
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
  <h2>Sistem Kehadiran Unit Uniform Pengakap </h2>
</div>

<div class="row" style="margin-left:00px;">
		
	<div class="column1">
	<h2 align="center">LOGIN GURU PENASIHAT </h2>
	<div class="container">
  <form name="form1" method="post" action="staf_login.php">
    <div class="row">
      <div class="col-25">
        <label for="email">Email</label>
      </div>
      <div class="col-75">
        <input type="text" id="email" name="email" placeholder="email" required>
      </div>
    </div>
    <div class="row">
      <div class="col-25">
        <label for="password">Password</label>
      </div>
      <div class="col-75">
        <input type="password" id="password" name="password" placeholder="password" required>
      </div>
    </div><br>
    <div class="row">
      <input type="submit" name="submit" value="Log masuk">
    </div><br><br><br><br>
	<li> Belum ada akaun! <a href="daftar_pengguna.php" style="color:blue">Daftar saya.</a></li>
	<li> Log masuk sebagai <a href="staf_login.php" style="color:blue">Pekerja</a></li>
	<li> Log masuk sebagai Guru <a href="admin_login.php" style="color:blue">Pentadbir Sistem</a></li>
  </form>
</div>
	</div>
	<div class="column2">
	<h2 align="center">SELAMAT DATANG GURU PENASIHAT</h2>
	<img src="images/gambar3.jpg" style="width:80%;""><!--responsive img-->
	</div>
	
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

</html></p>
</div>

</body>
</html>