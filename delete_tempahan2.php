<?php session_start(); ?>

<?php
if(!isset($_SESSION['valid'])) {
	header('Location: index.php');
}
?>

<?php
//including the database connection file
include("connection.php");

//getting id of the data from url
$id = $_GET['id'];

//deleting row dari table pengguna
$result=mysqli_query($con, "DELETE FROM tempahan WHERE id_kemasukkan=$id");

//redirecting page
header("Location:laporan.php");
?>

