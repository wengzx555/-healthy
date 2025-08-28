<?php
include("koneksi.php");


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $alamat = $_POST['alamat'];
    $umur = $_POST['umur'];
    $golongan_darah = $_POST['golongan_darah'];
    $usia_kehamilan = $_POST['usia_kehamilan'];
    $tanggal_kunjungan = $_POST['tanggal_kunjungan'];

    $sql = "INSERT INTO tb_bumil (nama_lengkap, alamat, umur, golongan_darah, usia_kehamilan, tanggal_kunjungan)
    VALUES ('$nama_lengkap', '$alamat', '$umur', '$golongan_darah', '$usia_kehamilan', '$tanggal_kunjungan')";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='data_ibu.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data.');</script>";
    }
}
?>