<?php
include("connection.php");

if (isset($_POST["import"])) {
    
    $fileName = $_FILES["file"]["tmp_name"];
    
    if ($_FILES["file"]["size"] > 0) {
        
        $file = fopen($fileName, "r");
        
        while (($column = fgetcsv($file, 10000, ",")) !== FALSE) {
            $sqlInsert = "INSERT into pengguna (id_pengguna,nama,no_telefon,email,password)
                   values ('". $column[0] ."','". $column[1] ."','".$column[2] ."', '".$column[3] ."','". $column[4] ."' ) ";
            $result = mysqli_query($con, $sqlInsert);
            
            if (! empty($result)) {
                echo "<script language='javascript'>alert('Muatnaik berjaya!');window.location.href = 'senarai_pengguna_admin.php';</script>"; 
            } else {
                echo "<script language='javascript'>alert('Muatnaik tidak berjaya,sila cuba semula!');window.location.href = 'upload.php';</script>"; 
            }
        }
    }
	else
	{
		echo "<script language='javascript'>alert('Sila pilih fail!');window.location.href = 'upload.php';</script>";
	}
}
?>