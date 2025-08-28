<?php 
include 'koneksi.php';

$id = $_POST['id'];
$nama_lengkap = $_POST['nama_lengkap'];
$alamat = $_POST['alamat'];
$umur = $_POST['umur'];
$golongan_darah = $_POST['golongan_darah'];
$usia_kehamilan = $_POST['usia_kehamilan'];
$tanggal_kunjungan = $_POST['tanggal_kunjungan'];

$result = mysqli_query($db,"update tb_bumil set nama_lengkap='$nama_lengkap', alamat='$alamat', umur='$umur', golongan_darah='$golongan_darah', usia_kehamilan='$usia_kehamilan', tanggal_kunjungan='$tanggal_kunjungan' where id='$id'");

if($result) {
    echo "<script>alert('Data berhasil diupdate');
    window.location.href = 'data_ibu.php';</script>";
}else{
    echo "<script>alert('Data gagal diupdate');
    window.location.href = 'data_ibu.php';</script>";   
}

?>