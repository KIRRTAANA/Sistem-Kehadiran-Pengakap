<?php
session_start();

if(!isset($_SESSION['valid'])) {
	header('Location: index.php');
}

//including the database connection file
include("connection.php");


/*fungsi tambah aduan*/
	if(isset($_POST['submit'])) {	
	$murid = $_POST['murid'];
	$ic = $_POST['ic'];
	$jantina = $_POST['jantina'];
	$jawatan = $_POST['jawatan'];
	$aktiviti = $_POST['aktiviti'];
	$tarikh = $_POST['tarikh'];
	$tingkatan = $_POST['tingkatan'];
	$asrama = $_POST['asrama'];
	$id_pengguna = $_SESSION['id'];
	}
	//tambah ke dalam table kemasukkan
		$result = mysqli_query($con, "INSERT INTO kemasukkan(murid,ic,tingkatan,jantina,jawatan,aktiviti,tarikh,asrama,id_pengguna) VALUES('$murid','$ic','$tingkatan','$jantina','$jawatan','$aktiviti','$tarikh','$asrama','$id_pengguna')");
		
		//display success message
		echo "<script language='javascript'>alert('Terima kasih. Data berjaya ditambah');window.location.href = 'senarai_tempahan_admin.php';</script>";

?>