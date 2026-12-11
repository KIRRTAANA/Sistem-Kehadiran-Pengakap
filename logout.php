<?php 
/*matikan session dan log keluar*/
session_start();
session_destroy();
header("Location:index.php");
?>