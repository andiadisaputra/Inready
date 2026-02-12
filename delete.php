<?php
require "lib/conn.php";

$id = $_GET["id"];

$query = mysqli_query($conect, 
    "DELETE FROM mahasiswa WHERE id = $id"
);

if ($query) {
    header("Location: view.php");
    exit;
} else {
    echo "Data gagal dihapus: " . mysqli_error($conect);
}
?>
