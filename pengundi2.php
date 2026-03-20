<?php
session_start();
require('config.php');

// Semak sama ada admin
if(!isset($_SESSION['noKP']) || $_SESSION['noKP'] !== 'admin'){
    header("Location: logmasuk.php");
    exit();
}

// Arahan SQL (gabung 3 jadual)
$sql_pengundi = "SELECT pengundi.Nama, pengundi.No_KP, pengguna.KataLaluan, kelas.Kelas
                 FROM pengundi
                 JOIN kelas ON pengundi.ID_Kelas = kelas.ID_Kelas
                 JOIN pengguna ON pengundi.No_KP = pengguna.IDPengguna";

$hasil_pengundi = mysqli_query($con, $sql_pengundi);
?>

<!DOCTYPE html>
<link rel="stylesheet" href="admin_menu.css">
<html>
<head>
<title>Menu(Admin)</title>
</head>

<body>

<div class="header">
    SISTEM PENGUNDIAN PENGERUSI PERSATUAN ORKESTRA CINA
</div>

<nav class="navbar">
  <ul>
    <li><a href="pengundi.php">Pengundi</a></li>
    <li><a href="calon_admin.php">Calon</a></li>
    <li><a href="keputusan_admin.php">Keputusan</a></li>
    <li><a href="logmasuk.php">Keluar</a></li>
  </ul>
</nav>

<div class="content">

    <h2>KEMASKINI MAKLUMAT PENGGUNA</h2>

    <div class="susun-atur">

        <!-- TABLE -->
        <table class="jadual">
            <tr>
                <th>NAMA</th>
                <th>NO. KP</th>
                <th>KATA LALUAN</th>
                <th>KELAS</th>
            </tr>

            <?php
            if(mysqli_num_rows($hasil_pengundi) > 0){
                while($data = mysqli_fetch_assoc($hasil_pengundi)){
                    echo "<tr>";
                    echo "<td>{$data['Nama']}</td>";
                    echo "<td>{$data['No_KP']}</td>";
                    echo "<td>{$data['KataLaluan']}</td>";
                    echo "<td>{$data['Kelas']}</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tiada data dijumpai</td></tr>";
            }
            ?>
        </table>

        <!-- BUTTONS (RIGHT SIDE) -->
        <div class="panel-butang">
            <a href="pendaftaran.php" class="butang-tambah">+ TAMBAH</a>
            <a href="#" class="butang-edit">EDIT</a>
            <a href="#" class="butang-padam">PADAM</a>
        </div>

    </div>

</div>

<div class="footer">
    Disediakan oleh: OOI YVONNE @ 2025
</div>

</body>
</html>
