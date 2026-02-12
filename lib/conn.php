<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pembelajaran_inready";

$conect = mysqli_connect($host, $user, $pass, $db);

if (!$conect) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>
