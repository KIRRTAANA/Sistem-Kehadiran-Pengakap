<?php 
session_start(); 
include("connection.php");

if(isset($_POST['submit'])) {
    $user = mysqli_real_escape_string($con, $_POST['email']);
    $pass = mysqli_real_escape_string($con, $_POST['password']);

    if($user == "" || $pass == "") {
        echo "<script>alert('Sila masukkan email dan password!');window.location.href = 'index.php';</script>"; 
    } else {
        $result = mysqli_query($con, "SELECT * FROM pengguna WHERE email='$user' AND password='$pass'")
                    or die("Could not execute the select query.");
        
        $row = mysqli_fetch_assoc($result);
        
        if(is_array($row) && !empty($row)) {
            $_SESSION['valid'] = $row['email'];
            $_SESSION['id'] = $row['id_pengguna'];
            
            // TAMBAHKAN BARIS INI: Simpan ID Penyelaras untuk tahu dia Admin atau tidak
            $_SESSION['id_penyelaras'] = $row['id_penyelaras']; 
            
            header('Location: home.php');
        } else {
            echo "<script>alert('Email atau password salah');window.location.href = 'index.php';</script>";
        }
    }
}
?>