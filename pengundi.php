<?php
session_start();
require('config.php');

// Pastikan hanya admin boleh masuk
if(!isset($_SESSION['noKP']) || $_SESSION['noKP'] !== 'admin'){
    header("Location: logmasuk.php");
    exit();
}

// Ambil data pengundi dengan JOIN jadual kelas
$sql_pengundi = "SELECT pengundi.No_KP, pengundi.Nama, kelas.Kelas 
                 FROM pengundi 
                 JOIN kelas ON pengundi.ID_Kelas = kelas.ID_Kelas";
$hasil_pengundi = mysqli_query($con, $sql_pengundi);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Urus Pengundi</title>
    <link rel="stylesheet" href="keputusan_admin.css">
    <style>
        .btn-tambah { background-color: #4CAF50; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
        .btn-edit { background-color: #ff9800; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-padam { background-color: #f44336; color: white; padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .button-group { margin-bottom: 20px; }
    </style>
</head>

<body>

<center>
    <h1>SISTEM PENGUNDIAN PENGERUSI PERSATUAN ORKESTRA CINA</h1>
</center>

<hr>

<nav class="navbar">
    <ul>
        <li><a href="pengundi.php">Pengundi</a></li>
        <li><a href="calon_admin.php">Calon</a></li>
        <li><a href="keputusan_admin.php">Keputusan</a></li>
        <li><a href="logout.php">Keluar</a></li>
    </ul>
</nav>

<br><br>

<div class="title-section">
    <center>
        <h1><u>KEMASKINI MAKLUMAT PENGGUNA</u></h1>
        <div class="button-group">
            <a href="pendaftaran.php" class="btn-tambah">+ TAMBAH PENGUNDI BARU</a>
            <button class="btn-cetak" onclick="window.print()">Cetak</button>
        </div>
    </center>
</div>

<br>

<table border="1" width="90%" align="center" cellpadding="10">
    <tr>
        <th>NO. KP</th>
        <th>NAMA PENGUNDI</th>
        <th>KELAS</th>
        <th>TINDAKAN</th>
    </tr>

    <?php
    if (mysqli_num_rows($hasil_pengundi) > 0) {
        while($baris = mysqli_fetch_assoc($hasil_pengundi)) {
            echo "<tr>";
            echo "<td>" . $baris['No_KP'] . "</td>";
            echo "<td>" . strtoupper($baris['Nama']) . "</td>";
            echo "<td>" . $baris['Kelas'] . "</td>";
            echo "<td align='center'>";
                // BUTANG EDIT & PADAM
                echo "<a href='edit_pengundi.php?id=" . $baris['No_KP'] . "' class='btn-edit'>EDIT</a> ";
                echo "<a href='padam_pengundi.php?id=" . $baris['No_KP'] . "' class='btn-padam' onclick=\"return confirm('Adakah anda pasti mahu memadam pengundi ini?')\">PADAM</a>";
            echo "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' align='center'>Tiada maklumat pengundi.</td></tr>";
    }
    ?>
</table>

<br>
<hr>

<div class="footer">
    <center>
        <p>Disediakan oleh: OOI YVONNE @ 2025</p>
    </center>
</div>

</body>
</html>