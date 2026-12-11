<?php 
session_start(); 
include("connection.php");

	if(isset($_POST['submit'])) {
	$user = mysqli_real_escape_string($con,$_POST['email']);
	$pass = mysqli_real_escape_string($con,$_POST['password']);

	if($user == "" || $pass == "") {
		echo "<script language='javascript'>alert('email dan password salah! Sila cuba sekali lagi.');window.location.href = 'admin_login.php';</script>"; 
		} else {
		$result = mysqli_query($con, "SELECT * FROM penyelaras WHERE email='$user' AND password='$pass'")
					or die("Could not execute the select query.");
		
		$row = mysqli_fetch_assoc($result);
		
		if(is_array($row) && !empty($row)) {
			$validuser = $row['email'];
			$_SESSION['valid'] = $validuser;
			$_SESSION['id'] = $row['id_penyelaras'];
		} else {
			echo "<script language='javascript'>alert('email dan password salah');window.location.href = 'admin_login.php';</script>";
		}
		if(isset($_SESSION['valid'])) {
			header('Location: senarai_pengguna_admin.php');			
		}
	}
	}
?>
    