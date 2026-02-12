<?php
session_start();
if($_SESSION!="login"){
    header("login.php");
}
echo "Berhasil Login";
?>
<br>
<a href="logout.php">Logout</a>