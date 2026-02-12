<?php
require "lib/conn.php";

$id = intval($_GET["id"]);
$query = mysqli_query($conect, "SELECT * FROM mahasiswa WHERE id = $id");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>

<h2>Edit Data</h2>

<form action="update.php" method="post">
    <input type="hidden" name="id" value="<?= $data["id"]; ?>">

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= $data["nama"]; ?>" required><br><br>

    <label>Harga</label><br>
    <input type="number" name="harga" value="<?= $data["harga"]; ?>" required><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>
