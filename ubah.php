<?php
include "koneksi.php";

$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM mobil WHERE idmobil=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $nama  = $_POST['nama_mobil'];
    $tahun = $_POST['tahun_mobil'];

    $sql = "UPDATE mobil SET nama_mobil='$nama', tahun_mobil='$tahun' WHERE idmobil=$id";
    mysqli_query($koneksi, $sql);

    header("Location: tampil.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ubah Mobil</title>
</head>
<body>
    <h2>Ubah Data Mobil</h2>
    <form method="post">
        <label>Nama Mobil:</label><br>
        <input type="text" name="nama_mobil" value="<?= $data['nama_mobil'] ?>" required><br><br>

        <label>Tahun Mobil:</label><br>
        <input type="number" name="tahun_mobil" value="<?= $data['tahun_mobil'] ?>" required><br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>
