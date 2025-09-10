<?php
include "koneksi.php";

$result = mysqli_query($koneksi, "SELECT * FROM mobil");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mobil</title>
</head>
<body>
    <h2>Daftar Mobil</h2>
    <a href="tambah.php">+ Tambah Mobil</a>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama Mobil</th>
            <th>Tahun Mobil</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['idmobil'] ?></td>
            <td><?= $row['nama_mobil'] ?></td>
            <td><?= $row['tahun_mobil'] ?></td>
            <td>
                <a href="ubah.php?id=<?= $row['idmobil'] ?>">Ubah</a> | 
                <a href="hapus.php?id=<?= $row['idmobil'] ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html
