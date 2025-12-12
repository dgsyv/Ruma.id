<?php 
include "koneksi.php";
$email = $_POST["Email"];
$username = $_POST["Username"];
$pass = $_POST["pass"];
$sql = "INSERT INTO tb_admin(email,password, username)
VALUES ('$email', '$pass', '$username')";
$result = mysqli_query($link,$sql);
var_dump($sql);
header("location:login.php");
?>