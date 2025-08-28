<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Edit Data | Ibu Hamil</title>

    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container py-5">
        <h2 class="fw-bold mb-5">Edit Data Ibu Hamil</h2>
        <?php
        include 'koneksi.php';
        $id = $_GET['id'];
        $data = mysqli_query($db, "select * from tb_bumil where id='$id'");
        while ($d = mysqli_fetch_array($data)) {
        ?>
            <form method="POST" action="proses_edit_bumil.php">
                <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="<?php echo $d['nama_lengkap']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="<?php echo $d['alamat']; ?> " required>
                </div>
                <div class="mb-3">
                    <label for="umur" class="form-label">Umur</label>
                    <input type="text" class="form-control" id="umur" name="umur" value="<?php echo $d['umur']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="golongan_darah" class="form-label">Golongan Darah</label>
                    <input type="text" class="form-control" id="golongan_darah" name="golongan_darah" value="<?php echo $d['golongan_darah']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="usia_kehamilan" class="form-label">Usia Kehamilan</label>
                    <input type="text" class="form-control" id="usia_kehamilan" name="usia_kehamilan" value="<?php echo $d['usia_kehamilan']; ?>" required>
                </div>
                <div class="mb-3">
                    <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                    <input type="date" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" value="<?php echo $d['tanggal_kunjungan']; ?>" required>
                </div>
                <div class="d-flex justify-content-end mt-4 mb-3">
                    <a href="data_ibu.php" class="btn btn-secondary me-2">Kembali</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        <?php
        }
        ?>
    </div>
</body>

</html>