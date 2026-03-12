<?php
session_start();
require('config.php');

// Semak jika pengguna telah log masuk
if(!isset($_SESSION['noKP'])){
    header("Location: logmasuk.php");
    exit();
}

// Query untuk mengambil maklumat calon dan mengira jumlah undi
// Menggunakan LEFT JOIN supaya calon yang mempunyai 0 undi tetap dipaparkan
$sql_keputusan = "SELECT calon.Nama_Calon, calon.Kod_Calon, COUNT(pengundian.Kod_Calon) AS jumlah_undi 
                  FROM calon 
                  LEFT JOIN pengundian ON calon.Kod_Calon = pengundian.Kod_Calon 
                  GROUP BY calon.Kod_Calon 
                  ORDER BY jumlah_undi DESC";

$hasil_keputusan = mysqli_query($con, $sql_keputusan);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Keputusan</title>
    <link rel="stylesheet" href="keputusan.css">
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

<div class="title-section">
    <center>
    <h1><u>KEPUTUSAN</u></h1>
    <div class="button-container">
    <button class="btn-cetak" onclick="window.print()">Cetak</button>
    </div>
    </center>
</div>

<br>

<table border="1" width="80%" align="center">
    <tr>
        <th>NAMA CALON</th>
        <th>KOD CALON</th>
        <th>ALAT MUZIK</th>
        <th>JUMLAH UNDIAN</th>
    </tr>

    <?php
    if ($hasil_keputusan && mysqli_num_rows($hasil_keputusan) > 0) {
        // Paparkan setiap baris data dari pangkalan data
        while($baris = mysqli_fetch_assoc($hasil_keputusan)) {
            
            // Nota: Maklumat 'Alat Muzik' tidak ada dalam jadual 'calon' SQL anda tadi, 
            // jadi saya buatkan padanan manual berdasarkan Kod_Calon supaya jadual nampak lengkap.
            $alat_muzik = "";
            if($baris['Kod_Calon'] == 'C01') $alat_muzik = "PIPA";
            else if($baris['Kod_Calon'] == 'C02') $alat_muzik = "DIZI";
            else if($baris['Kod_Calon'] == 'C03') $alat_muzik = "CELLO";
            echo "<td>" . $baris['Nama_Calon'] . "</td>";
            echo "<td>" . $baris['Kod_Calon'] . "</td>";
            echo "<td>" . $alat_muzik . "</td>";
            echo "<td align='center'><b>" . $baris['jumlah_undi'] . "</b></td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' align='center'>Tiada data undian setakat ini.</td></tr>";
    }
    ?>
</table>

<br>
<hr>

<div class="footer">
<center>
<p>Disediakan oleh: OOI YVONNE © 2025</p>
</center>
</div>

</body>
</html>