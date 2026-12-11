<?php
include("connection.php");
?>
<!DOCTYPE html>
<html>
<head>
<title>e-pengakap</title>
<meta charset="utf8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="css/style1.css">
<link rel="stylesheet" type="text/css" href="css/style3.css">
</head>

<body>
<div class="atas">
	<a href="index.php">Log Masuk</a>
</div>
<div class="header">
	<h2>Sistem Kehadiran Unit Uniform Pengakap</h2>
</div>

<div class="row" style="margin-left:5px;">

	<div class="column1">
	<h2>Selamat datang pengguna baru</h2>
	<h3>Terma dan syarat</h3>
	<li>Pihak kami sentiasa berusaha dari masa kesemasa untuk melengkapkan maklumat dalam aplikasi ini.</li>
	<li>Perkhidmatan web ini tidak terjamin sepanjang masa.</li>
	<li>Pengguna bertanggungjawab sepenuhnya ke atas data yang digunakan.</li>
	<h3>Dengan mengakses ke laman ini anda telah bersetuju dan faham dengan terma dan syarat penggunaan sistem ini.</h3>
	</div>
	
	<div class="column2">
	<div class="container">
    <form name="form1" method="post" action="">
        <div class="row">
            <div class="col-25">
                <label for="id_pengguna">No Kad Pengenalan</label>
            </div>
            <div class="col-75">
                <input type="text" id="id_pengguna" name="id_pengguna" placeholder="Contoh: 070130-06-0890" required>
            </div>
        </div>
      
        <div class="row">
            <div class="col-25">
                <label for="nama">Nama</label>
            </div>
            <div class="col-75">
                <input type="text" id="nama" name="nama" placeholder="Nama penuh" required>
            </div>
        </div>

        <div class="row">
            <div class="col-25">
                <label for="alamat">Alamat</label>
            </div>
            <div class="col-75">
                <input type="text" id="alamat" name="alamat" placeholder="Sila masukkan alamat anda" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-25">
                <label for="no_telefon">No. Telefon</label>
            </div>
            <div class="col-75">
                <input type="text" id="no_telefon" name="no_telefon" placeholder="Sila masukkan nombor telefon" required>
            </div>
        </div>
        
        <div class="row">
            <div class="col-25">
                <label for="email">Email</label>
            </div>
            <div class="col-75">
                <input type="text" id="email" name="email" placeholder="Sila masukkan email" required>
            </div>
        </div>
    
        <div class="row">
            <div class="col-25">
                <label for="password">Password</label>
            </div>
            <div class="col-75">
                <input type="password" id="password" name="password" placeholder="4 hingga 8 aksara" required>
            </div>
        </div><br>
        
        <div class="row">
            <input type="submit" name="submit" value="Daftar saya">
        </div>
    </form>
	</div>
	</div>
		
	<?php
	if(isset($_POST['submit'])) {
		$id_pengguna  = $_POST['id_pengguna'];
		$nama = $_POST['nama'];
		$alamat = $_POST['alamat'];
		$no_telefon = $_POST['no_telefon'];
		$email = $_POST['email'];
		$pass = $_POST['password'];

        // --- LOGIK RALAT UNTUK LAPORAN (UPPER LIMIT) ---
        if(strlen($id_pengguna) > 14) {
            echo "<script>alert('Localhost says: Ralat Upper Limit! No Kad Pengenalan tidak boleh melebihi 14 aksara.');</script>";
        } 
        // --- LOGIK RALAT UNTUK LAPORAN (LOWER LIMIT) ---
        else if(strlen($id_pengguna) < 14) {
            echo "<script>alert('Localhost says: Ralat Lower Limit! No Kad Pengenalan mestilah sekurang-kurangnya 14 aksara.');</script>";
        }
        else {
            // Jika semua OK, baru masuk database
			$simpan = mysqli_query($con, "INSERT INTO pengguna(id_pengguna,nama,alamat,no_telefon,email,password)
			VALUES('$id_pengguna','$nama','$alamat','$no_telefon','$email','$pass')");

            if($simpan) {
			    echo "<script>alert('Terima kasih, pendaftaran berjaya!'); window.location.href = 'index.php';</script>"; 	
            } else {
                echo "<script>alert('Akaun sudah didaftar!');</script>";
            }
		}
	} 
	?>
</div>

<div class="footer">
    <marquee class="blink">HAKCIPTA TERPELIHARA UNIT UNIFORM PENGAKAP SMK CLIFFORD</marquee>
</div>

<style>
    .blink { animation: blinker 1.5s linear infinite; color: red; font-family: sans-serif; }
    @keyframes blinker { 50% { opacity: 0; } }
</style>

</body>
</html>