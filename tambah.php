<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama  = $_POST['nama_mobil'];
    $tahun = $_POST['tahun_mobil'];

    $sql = "INSERT INTO mobil (nama_mobil, tahun_mobil) VALUES ('$nama', '$tahun')";
    mysqli_query($koneksi, $sql);

    header("Location: tampil.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mobil</title>
</head>
<body>
    <h2>Tambah Data Mobil</h2>
    <form method="post">
        <label>Nama Mobil:</label><br>
        <input type="text" name="nama_mobil" required><br><br>

        <label>Tahun Mobil:</label><br>
        <input type="number" name="tahun_mobil" min="1900" max="2099" required><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>
