<?php
session_start();

if(!isset($_SESSION['valid'])) {
	header('Location: index.php');
}

//including the database connection file
include("connection.php");


/*fungsi tambah aduan*/
	if(isset($_POST['submit'])) {	
	$jenis = $_POST['jenis'];
	$saiz = $_POST['saiz'];
	$transmisi = $_POST['transmisi'];
	$warna = $_POST['warna'];
	$harga = $_POST['harga'];
	$id_pengguna = $_SESSION['id'];
	}
	//tambah ke dalam table kemasukkan
		$result = mysqli_query($con, "INSERT INTO tempahan(jenis,saiz,transmisi,warna,harga,id_pengguna) VALUES('$jenis','$saiz','$transmisi','$warna','$harga','$id_pengguna')");
		
		//display success message
		echo "<script language='javascript'>alert('Terima kasih. Data berjaya ditambah');window.location.href = 'laporan.php';</script>";

?>