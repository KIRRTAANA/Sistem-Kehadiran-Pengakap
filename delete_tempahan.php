<?php 
session_start(); 

// 1. Semak sesi pengguna
if(!isset($_SESSION['valid'])) {
	header('Location: index.php');
    exit(); // Pastikan script berhenti di sini
}

// 2. Sambung ke database
include("connection.php");

// 3. Ambil ID dari URL
if(isset($_GET['id'])) {
    $id = $_GET['id'];

    // 4. Proses DELETE (Ejaan dibetulkan kepada id_kemasukan)
    // Gunakan mysqli_real_escape_string untuk keselamatan asas
    $clean_id = mysqli_real_escape_string($con, $id);
    
    $query = "DELETE FROM kemasukkan WHERE id_kemasukan = '$clean_id'";
    $result = mysqli_query($con, $query);

    if($result) {
        // Jika berjaya, hantar ke senarai
        echo "<script>alert('Data berjaya dihapuskan!'); window.location.href='senarai_tempahan_admin1.php';</script>";
    } else {
        // Jika gagal (contohnya ralat SQL)
        echo "Ralat semasa memadam: " . mysqli_error($con);
    }
} else {
    // Jika tiada ID dihantar dalam URL
    header("Location: senarai_tempahan_admin1.php");
}
?>