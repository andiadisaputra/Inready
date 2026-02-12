<?php
include './lib/conn.php';

if ($_SERVER["REQUEST_METHOD"]=="POST"){
    if($_POST["username"]==="admin" && $_POST["password"]==="123"){
        $_SESSION["isLogged"];

        header("Location: dashboard.php");
    }else {
        echo 
        "<script>
            alert('Username atau Password Salah');
        </script>";
    }
}
?>
<form action="" method="POST">
    <label for="username">Username</label>
    <input type="text" id="username" name="username">
    <label for="password">Password</label>
    <input type="password" id="password" name="password">
    <button type="submit">Submit</button>
</form>