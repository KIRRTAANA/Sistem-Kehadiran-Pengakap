<?php
include("connection.php");



?>
<!DOCTYPE html>
<html>
<head>
<title>e-pengakap</title>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/style11a.css">
<link rel="stylesheet" type="text/css" href="css/style3.css">
</head>

<body>
<div class="atas">
	<a href="index.php">Login Pengguna</a>
</div>

<div class="header">
	
	<h1>Sistem Kehadiran Unit Uniform Pengakap</h1>
</div>

<div class="row" style="margin-left:100px;">
	<div class="column1">
	<img src="images/gambar4,jpg.png" style="width:80%;"><!--responsive img-->
	</div>
	
	<div class="column2">
	<div class="container">
  <form name="form1" method="post" action="proses_login_admin.php">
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
    </div><br>
  </form>
</div>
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