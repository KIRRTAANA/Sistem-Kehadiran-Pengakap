<?php 
/*1.membuat sambungan pangkalan data
$nama sambungan = mysqli_connect
("nama host","pengguna","password")*/
$con=mysqli_connect("localhost","root","");

/*memeriksa sambungan*/
if (!$con){
	die ('sambungan gagal'.mysqli_connect_error());
}

/*2.memilih pangkalan data
mysqli_select_db(nama sambungan, "nama pangkalan data");*/
mysqli_select_db($con,"pengakap");

?>