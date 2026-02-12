<?php
require "lib/conn.php";
$query = mysqli_query($conect, "SELECT * FROM mahasiswa");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>

<h2>Data Mahasiswa</h2>

<a href="index.php">Tambah Data</a>
<br><br>

<table border="1" cellpadding="10" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

    <?php if (mysqli_num_rows($query) > 0): ?>
        <?php $i = 1; ?>
        <?php while ($data = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $data["nama"]; ?></td>
            <td><?= $data["harga"]; ?></td>
            <td>
                <a href="edit.php?id=<?= $data["id"]; ?>">Edit</a> |
                <a href="delete.php?id=<?= $data["id"]; ?>" 
                   onclick="return confirm('Yakin hapus?')">
                   Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Data Tidak Ditemukan</td>
        </tr>
    <?php endif; ?>

    </tbody>
</table>

</body>
</html>
