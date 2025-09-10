<?php
$host = "localhost";
$user = "xiirpl3-24";       // ganti jika berbeda
$pass = "0061528402";           // isi password MySQL
$db   = "db_xiirpl3-24_1";   // nama database

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
