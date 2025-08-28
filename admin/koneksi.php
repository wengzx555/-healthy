<?php 
$server = "localhost";
$user = "root";
$password = "";
$nama_database = "posyandu";

$db = mysqli_connect($server, $user, $password, $nama_database);

if(!$db) {
   die("Koneksi Gagal Terhubung ke Database: " . mysqli_connect_error());
}

?>