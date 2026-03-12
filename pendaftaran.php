<?php

   //Menghubung ke pangkalan data
   require('config.php');
   if(isset($_GET['Daftar'])){

      //Mengumpukkn pemboleh ubah untuk menyimpan data data daripada pengguna
      $Nama=$_GET['Nama'];
      $IDPengguna=$_GET['IDPengguna'];
      $KataLaluan=$_GET['KataLaluan'];
      $ID_Kelas=$_GET['ID_Kelas'];
      $Tarikh = date("Y-m-d");

      $sqlInsertPengundi = mysqli_query($con,"INSERT INTO pengundi (No_KP, Nama, ID_Kelas) VALUES ('$IDPengguna','$Nama','$ID_Kelas')");
      $sqlInsertPengguna=mysqli_query($con,"INSERT INTO pengguna(IDPengguna, KataLaluan) VALUES('$IDPengguna','$KataLaluan')");

      if($sqlInsertPengguna && $sqlInsertPengundi)
      {
        echo "<script>alert('Anda telah berjaya mendaftar! Anda boleh gunakan NoKP sebagai username untuk mengundi.');</script>";
        echo "<script>window.location.replace('logmasuk.php');</script>";
      }
      else{
            echo"<script>alert('Harap maaf. Pendaftaran anda tidak berjaya.');</script>";
            echo "<script>window.location.replace('logmasuk.php');</script>";
         }
   }

   ?>

   
<!DOCTYPE html>
<link rel="stylesheet" href="pendaftaran.css">
<html>
<head>
<title>Pendaftaran</title>


</head>


<body>

<center>
<h1>SISTEM PENGUNDIAN PENGERUSI PERSATUAN ORKESTRA CINA</h1>
</center>


<hr>
<center><h2>PENDAFTARAN</h2></center>


<hr>
<center><h2><u>Selamat Datang</u></h2></center>

<form method="GET" action="">

<center>
<table>


<tr>
<td><b>NAMA</b></td>
<td><input type="text" name="Nama" placeholder="Sila masukkan nama" required></td>
</tr>


<tr>
<td><b>KELAS</b></td>
<td>
<select name="ID_Kelas" required>
<option value="">Pilih Kelas</option>
<?php
require('config.php');


$sql = "SELECT * FROM kelas";
$data = mysqli_query($con, $sql);


if ($data && mysqli_num_rows($data) > 0) {
  while ($row = mysqli_fetch_assoc($data)) {
    echo "<option value='".$row['ID_Kelas']."'>".$row['Kelas']."</option>";
  }
}
?>
</select>
</td>
</tr>


<tr>
<td><b>NOMBOR KAD PENGENALAN</b></td>
<td>
<input
  type="text" name="IDPengguna" placeholder="Sila masukkan 12 digit nombor IC" inputmode="numeric" pattern="[0-9]{12}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"/ required>
</td>
</tr>


<tr>
<td><b>KATA LALUAN</b></td>
<td><input type="password" name="KataLaluan" placeholder="Sila masukkan kata laluan" required></td>
</tr>


</table>
</center>


<center>
  <p><h4>Sudah daftar? <a href="logmasuk.php">Log Masuk</a></h4></p>
</center>

<center>
<button type="submit" name="Daftar" class="btn btn-submit">Daftar</button>
<button type="submit" name="Reset" class="btn btn-reset">Reset</button>
</center>
<hr>


<center>
<p>Disediakan oleh: OOI YVONNE © 2025</p>
</center>

</form>
</body>
</html>



