<?php 
include 'koneksi.php';

$id = $_POST['id'];
$nama_lengkap = $_POST['nama_lengkap'];
$temp_tanggal_lahir = $_POST['temp_tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$berat_badan = $_POST['berat_badan'];
$tinggi_badan = $_POST['tinggi_badan'];
$status_imunisasi = $_POST['status_imunisasi'];

$result = mysqli_query($db,"update tb_balita set nama_lengkap='$nama_lengkap', temp_tanggal_lahir='$temp_tanggal_lahir', jenis_kelamin='$jenis_kelamin', berat_badan='$berat_badan', tinggi_badan='$tinggi_badan', status_imunisasi='$status_imunisasi' where id='$id'");

if ($result) {
    echo "<script>alert('Data berhasil diupdate');
    window.location.href = 'data_ibu.php';</script>";
}else{
    echo "<script>alert('Data gagal diupdate');
    window.location.href = 'data_ibu.php';</script>";
}

?>