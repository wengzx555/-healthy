<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($db,"delete from tb_balita where id='$id'");

header('location:data_balita.php');


?>