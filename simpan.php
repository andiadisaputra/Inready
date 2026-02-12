<?php
require "lib/conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama  = htmlspecialchars($_POST["nama"]);
    $harga = intval($_POST["harga"]);

    $query = mysqli_query($conect, 
        "INSERT INTO mahasiswa (nama, harga) 
         VALUES ('$nama', '$harga')"
    );

    if ($query) {
        header("Location: view.php");
        exit;
    } else {
        echo "Data gagal disimpan: " . mysqli_error($conect);
    }
}
?>
