<?php
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM mobil WHERE idmobil=$id");

header("Location: tampil.php");
?>
