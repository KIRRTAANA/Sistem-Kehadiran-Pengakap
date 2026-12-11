<?php session_start(); ?>

<?php
if(!isset($_SESSION['valid'])) {
	header('Location: index.php');
}
?>

<?php
// sambungan ke database connection file
include("connection.php");

if(isset($_POST['kemaskini']))
{	
	//dapatkan id tempahan dari url
	$id = $_GET['id'];
	//dapatkan id dari borang kemaskini
	$tujuan = $_POST['tujuan'];
	$tarikh = $_POST['tarikh'];
	$masa = $_POST['masa'];
	
		//proses kemaskini table pengguna
		$result = mysqli_query($con, "UPDATE tempahan SET tujuan='$tujuan',tarikh ='$tarikh' , masa ='$masa' 
		WHERE id_tempahan ='$id'");
		//redirecting to the display page.
		//header("Location: maklumat_peribadi.php");
	
}
?>

<?php
//pilih data berdasarkan id_pengguna
	//dapatkan id tempahan dari url
	$id = $_GET['id'];
	
	$result = mysqli_query($con,"SELECT * FROM tempahan WHERE id_tempahan='$id'");

	$row = mysqli_fetch_array($result);
	$id_tempahan = $row['id_tempahan'];
	$tujuan = $row['tujuan'];
	$tarikh = $row['tarikh'];
	$masa = $row['masa'];

?>
<!DOCTYPE html>
<html lang="en">
<head>	
<title>STBS</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1"><!--responsive website-->
<link rel="stylesheet" type="text/css" href="css/style1.css">
<link rel="stylesheet" type="text/css" href="css/style2.css">
<link rel="stylesheet" type="text/css" href="css/style3.css">	
	
</head>

<body>
<div class="header">
  <h1>Sistem Tempahan Bilik Seni</h1>
</div>

<div class="topnav">
  <a href="home.php">Home</a>
</div>	
	
	<!--form kemaskini maklumat peribadi-->
	<form name="form1" method="post" action=" ">
		<h2 style="color:blue;margin-left:100px"> Kemaskini Maklumat Tempahan</h2>
		<table width="700" border="1" style="margin-left:100px" >
			<tr> 
				<td>Id Tempahan :</td>
				<!--<td><input type="text" name="id_tempahan" value="<?php echo $id_tempahan;?>"></td>-->
				<td><name="id_tempahan"><?php echo $id_tempahan;?></td>
			</tr>
			<tr> 
				<td>tujuan :</td>
				<td><input type="text" name="tujuan" value="<?php echo $tujuan;?>"></td>
			</tr>
			<tr> 
				<td>tarikh :</td>
				<td><input type="date" name="tarikh" value="<?php echo $tarikh;?>">
							</input></td>
			</tr>
			<tr> 
				<td>masa :</td>
				<td><input type="time" name="masa" value="<?php echo $masa;?>">
							</input></td>
			</tr>
		</table>
		<p style="margin-right:100px;">
		<input type="submit" name="kemaskini" value="kemaskini"></p>
		
		<?php
	if(isset($_POST['kemaskini'])) {
		$tujuan = $_POST['tujuan'];
		$tarikh = $_POST['tarikh'];
		$masa = $_POST['masa'];

			if($tujuan == "" ||$tarikh == "" || $masa == "") {
			echo "<script language='javascript'>alert('Kemaskini Gagal');window.location.href = 'senarai_tempahan.php';</script>";
			} else {
			mysqli_query($con, "INSERT INTO pengguna(tujuan,tarikh,masa) VALUES('$tujuan','$tarikh','$masa')")
			or die("<script language='javascript'>alert('Maklumat dikemaskini');window.location.href = 'senarai_tempahan.php';</script>" );
			echo "<script language='javascript'>alert('Terima kasih ');window.location.href = 'senarai_tempahan.php';</script>"; 	
			}
	} 
	?>
		
		
		
	</form>
	<br><br><br>









		
<div class="footer">
  <p>Hakcipta Terpelihara Ramadansaidin</p>
</div>	
</body>
</html>
