<?php
require "lib/conn.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>

<h2>Tambah Data Mahasiswa</h2>

<form action="simpan.php" method="post">
    <label>Nama</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" required><br><br>

    <button type="submit">Simpan</button>
</form>

<br>
<a href="view.php">Lihat Data</a>

</body>
</html>
