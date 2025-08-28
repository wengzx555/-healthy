<?php
include("koneksi.php");


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'];
    $waktu = $_POST['waktu'];
    $lokasi = $_POST['lokasi'];
    $kegiatan = $_POST['kegiatan'];

    $sql = "INSERT INTO tb_jadwal (tanggal, waktu, lokasi, kegiatan)
    VALUES ('$tanggal', '$waktu', '$lokasi', '$kegiatan')";

    if (mysqli_query($db, $sql)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location.href='jadwal.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data.');</script>";
    }
}
?>