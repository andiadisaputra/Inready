<?php
require "lib/conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id    = intval($_POST["id"]);
    $nama  = htmlspecialchars($_POST["nama"]);
    $harga = intval($_POST["harga"]);

    $query = mysqli_query($conect,
        "UPDATE mahasiswa 
         SET nama='$nama', harga='$harga' 
         WHERE id=$id"
    );

    if ($query) {
        header("Location: view.php");
        exit;
    } else {
        echo "Data gagal diupdate: " . mysqli_error($conect);
    }
}
?>
