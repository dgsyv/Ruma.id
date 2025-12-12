<?php
$host ="localhost"; // Alamat serve "localhost"
$user ="root";  //defaultnya 'root', sesuaikan dengan konfigurasi server
$pass ="";     
$name ="db_ruma"; // Nama Database
$koneksi = mysqli_connect($host,$user,$pass,$name);
if (!$koneksi) {
    die ("koneksi dengan database gagal:".mysqli_connect_errno().
    "-" .mysqli_connect_error());
}
?>
