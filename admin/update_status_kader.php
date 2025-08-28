<?php
include ('koneksi.php');

if (isset($_GET['id']) && isset($_GET['status'])) {
    $id = $_GET['id'];
    $status = $_GET['status'];

    // Update status di database
    $sql = "UPDATE tb_kader SET status='$status' WHERE id=$id";
    $query = mysqli_query($db, $sql);

    if ($query) {
        header('Location: data_kader.php');
    }else{
        echo "Gagal mengupdate status.";
    }
}else{
    echo "Data tidak lengkap.";
}

?>