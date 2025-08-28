<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Data | Ibu Hamil</title>

    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container py-5">
        <h2 class="fw-bold mb-5">Tambah Data Ibu Hamil</h2>
        <form method="POST" action="proses_tambah_bumil.php">
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" class="form-control" id="alamat" name="alamat" required>
            </div>
            <div class="mb-3">
                <label for="umur" class="form-label">Umur</label>
                <input type="text" class="form-control" id="umur" name="umur" required>
            </div>
            <div class="mb-3">
                <label for="golongan_darah" class="form-label">Golongan Darah</label>
                <select name="golongan_darah" id="golongan_darah" class="form-select" required>
                    <option value="" disabled selected>-</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="AB">AB</option>
                    <option value="O">O</option>
                    <option value="Tidak Diketahui">Tidak Diketahui</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="usia_kehamilan" class="form-label">Usia Kehamilan</label>
                <input type="text" class="form-control" id="usia_kehamilan" name="usia_kehamilan" required>
            </div>
            <div class="mb-3">
                <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                <input type="date" class="form-control" id="tanggal_kunjungan" name="tanggal_kunjungan" required>
            </div>
            <div class="d-flex justify-content-end mt-4 mb-3">
                <button type="reset" class="btn btn-secondary me-2">Reset</button>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
            </div>
        </form>
    </div>

    <script src="./js/bootstrap.bundle.min.js"></script>
</body>

</html>