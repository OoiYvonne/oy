<!DOCTYPE html>
<link rel="stylesheet" href="calon_admin.css">
<html>
<head>
<title>Calon</title>
</head>

<body>

<center>
<h1>
SISTEM PENGUNDIAN PENGERUSI PERSATUAN ORKESTRA CINA
</h1>
</center>

<hr>


<nav class="navbar">
  <ul>
    <li><a href="penngundi.html">Pengundi</a></li>
    <li><a href="calon_admin.php">Calon</a></li>
    <li><a href="keputusan_admin.php">Keputusan</a></li>
    <li><a href="logmasuk.php">Keluar</a></li>
  </ul>
</nav>

<br><br>

<center>
<h1><u>CALON</u></h1>
</center>

<br>

<div class="container">

    <div class="card">
        <div class="top-label">NG JIN RU</div>
        <div class="middle"></div>
        <div class="bottom-label">ALAT MUZIK: PIPA</div>
        <form action="keputusan.php" method="POST">
        <button type="submit" name="calon" value="NG JIN RU" class="btn btn-vote">
        UNDI!
    </button>
</form>
    </div>

    <div class="card">
        <div class="top-label">DONNY LIM</div>
        <div class="middle"></div>
         <div class="bottom-label">ALAT MUZIK: DIZI</div>
        <form action="keputusan.php" method="POST">
        <button type="submit" name="calon" value="DONNY LIM" class="btn btn-vote">
        UNDI!
    </button>
</form>
    </div>

    <div class="card">
        <div class="top-label">HANG XHE</div>
        <div class="middle"></div>
         <div class="bottom-label">ALAT MUZIK: CELLO</div>
        <form action="keputusan.php" method="POST">
        <button type="submit" name="calon" value="HANG XHE" class="btn btn-vote">
        UNDI!
    </button>
</form>
    </div>

</div>

<br>

<hr>

<div class=" footer">
<center>
<p>Disediakan oleh: OOI YVONNE © 2025</p>
</center>
</div>

</body>
</html>