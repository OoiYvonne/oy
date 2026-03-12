<?php
session_start();
require('config.php');

if(isset($_POST['submit'])){

    $ic = $_POST['ic'];
    $password = $_POST['password'];

    if($ic === "admin" && $password === "123"){
        $_SESSION['noKP'] = "admin";
        echo "<script>alert('Anda telah berjaya log masuk.');</script>";
        echo "<script>window.location.replace('admin_menu.php');</script>";
    }
    else{

        $rekod = mysqli_query($con,
        "SELECT * FROM pengguna WHERE IDPengguna='$ic' AND KataLaluan='$password'");

        $hasilCarian = mysqli_num_rows($rekod);

        if($hasilCarian > 0){

            $_SESSION['noKP'] = $ic;  

            echo "<script>alert('Anda telah berjaya log masuk.');</script>";
            echo "<script>window.location.replace('pengundi_menu.php');</script>";
        }
        else{
            echo "<script>alert('Harap Maaf. Username atau Password anda salah');</script>";
            echo "<script>window.location.replace('logmasuk.php');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<link rel="stylesheet" href="logmasuk.css">
<html>
<head>
<title>Log Masuk</title>
</head>


<body>

<center>
  <h1>SISTEM PENGUNDIAN PENGERUSI PERSATUAN ORKESTRA CINA</h1>
</center>

<hr>

<center>
  <h2>LOG MASUK</h2>
</center>

<center>
  <hr><h2><u>Selamat Datang</u></h2></center></hr>
</center>

<br><br>
<form method="POST" action="logmasuk.php">
<center>
  <table cellpadding="10">

  
<tr>
<td><b>NOMBOR KAD PENGENALAN</b></td>
<td>
<input
  type="text" name="ic" placeholder="Sila masukkan 12 digit nombor IC" required>
</td>
</tr>
 
  <tr>
  <td><b>KATA LALUAN</b></td>
  <td><input type="password" name="password" placeholder="Sila masukkan kata laluan" required></td>
  </tr>
  </table>

</center>

<br>

<center>
  <p><h4>Belum daftar? <a href="pendaftaran.php">Pendaftaran</a></h4></p>
</center>

<br><br>


<center>
<button type="submit" name="submit" class="btn btn-submit">Log Masuk</button>
<button type="reset" name="reset" class="btn btn-reset">Reset</button>
</center>

</form>

<hr>

<center>
  <p>Disediakan oleh: OOI YVONNE © 2025</p>
</center>


</body>
</html>






