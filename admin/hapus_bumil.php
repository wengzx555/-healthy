<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($db,"delete from tb_bumil where id='$id'");

header('location:data_ibu.php');


?>