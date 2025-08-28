<?php
include("koneksi.php");


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $temp_tanggal_lahir = $_POST['temp_tanggal_lahir'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $berat_badan = $_POST['berat_badan'];
    $tinggi_badan = $_POST['tinggi_badan'];
    $status_imunisasi = $_POST['status_imunisasi'];

    $sql = "INSERT INTO tb_balita (nama_lengkap, temp_tanggal_lahir, jenis_kelamin, berat_badan, tinggi_badan, status_imunisasi)
    VALUES ('$nama_lengkap', '$temp_tanggal_lahir', '$jenis_kelamin', '$berat_badan', '$tinggi_badan', '$status_imunisasi')";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='data_balita.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data.');</script>";
    }
}
?>