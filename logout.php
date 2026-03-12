<?php
session_start();
session_destroy();
header("Location: pendaftaran.php");
exit();
?>