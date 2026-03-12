<?php
session_start();
require('config.php');

if(!isset($_SESSION['noKP'])){
    header("Location: logmasuk.php");
    exit();
}

$no_kp_pengguna = $_SESSION['noKP'];

// Memeriksa status undian
$semak_undian = mysqli_query($con, "SELECT * FROM pengundian WHERE No_KP='$no_kp_pengguna'");
$sudah_undi = mysqli_num_rows($semak_undian) > 0;

// Proses undian hanya jika borang dihantar DAN belum mengundi
if(isset($_POST['hantar'])){
    if($sudah_undi){
        echo "<script>alert('Anda tidak boleh mengundi lagi!');</script>";
    } else {
        if(isset($_POST['calon'])){
            $pilihan_calon = $_POST['calon'];
            $sql_pengundian = mysqli_query($con, "INSERT INTO pengundian (No_KP, Kod_Calon) VALUES ('$no_kp_pengguna', '$pilihan_calon')");

            if($sql_pengundian){
                echo "<script>alert('Undian berjaya!'); window.location.replace('keputusan.php');</script>";
            }
        } else {
            echo "<script>alert('Sila pilih calon!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Calon</title>
<link rel="stylesheet" href="calon.css">
</head>

<body>

<center>
<h1>SISTEM PENGUNDIAN PENGERUSI PERSATUAN ORKESTRA CINA</h1>
</center>

<hr>

<nav class="navbar">
<ul>
<li><a href="calon.php">Calon</a></li>
<li><a href="keputusan.php">Keputusan</a></li>
<li><a href="logout.php">Keluar</a></li>
</ul>
</nav>

<br><br>

<center>
<h1><u>CALON</u></h1>
</center>

<br>

<form action="" method="POST">

<div class="container">

<div class="card">
<div class="top-label">NG JIN RU</div>
<div class="middle"></div>
<div class="bottom-label">ALAT MUZIK: PIPA</div>
<br>
<label>
<input type="radio" name="calon" value="C01"> UNDI
</label>
</div>

<div class="card">
<div class="top-label">DONNY LIM</div>
<div class="middle"></div>
<div class="bottom-label">ALAT MUZIK: DIZI</div>
<br>
<label>
<input type="radio" name="calon" value="C02"> UNDI
</label>
</div>

<div class="card">
<div class="top-label">HANG XHE</div>
<div class="middle"></div>
<div class="bottom-label">ALAT MUZIK: CELLO</div>
<br>
<label>
<input type="radio" name="calon" value="C03"> UNDI
</label>
</div>

</div>

<br><br>

<center>
<button type="submit" name="hantar" class="btn btn-submit">
HANTAR UNDI
</button>
</center>

</form>

<br>

<hr>

<div class="footer">
<center>
<p>Disediakan oleh: OOI YVONNE © 2025</p>
</center>
</div>

</body>
</html>