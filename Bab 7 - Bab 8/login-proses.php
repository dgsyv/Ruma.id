<?php
session_start();
include 'koneksi.php';
$username = $_POST['username'];
$password = $_POST['password'];
$query = "SELECT id,email,password,username FROM tb_admin
WHERE username ='$username'AND password = '$password'";
$sql =mysqli_query($koneksi,$query);
$cek =mysqli_num_rows($sql);
if ($cek >0) {
    $data = mysqli_fetch_assoc($sql);
    $_SESSION['username'] = $username ;
    $_SESSION['id'] = $data ['id'];
    if ($data['id']=="1") {
        $_SESSION['id'] = "1";
        header("location:dasboard.php");
    } elseif ($data['id']=!"1") {
        $_SESSION['id'] =! "1";
        header("location:index.php");
    }
}else {
    $_SESSION['err'] = '<strong>ERROR!</strong> Username atau Password Salah Silahkan Coba Lagi.';
			header('Location: login.php');
			die();
}
?>