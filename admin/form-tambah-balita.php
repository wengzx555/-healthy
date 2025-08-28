<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Data | Balita</title>

    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">
</head>

<body>
    <div class="container py-5">
        <h2 class="fw-bold mb-5">Tambah Data Balita</h2>
        <form method="POST" action="proses_tambah_balita.php">
            <div class="mb-3">
                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
            </div>
            <div class="mb-3">
                <label for="temp_tanggal_lahir" class="form-label">Tempat Tanggal Lahir</label>
                <input type="text" class="form-control" id="temp_tanggal_lahir" name="temp_tanggal_lahir" required>
            </div>
            <div class="mb-3">
                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-select" required>
                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
                <input type="text" class="form-control" id="berat_badan" name="berat_badan" required>
            </div>
            <div class="mb-3">
                <label for="tinggi_badan" class="form-label">Tinggi Badan (cm)</label>
                <input type="text" class="form-control" id="tinggi_badan" name="tinggi_badan" required>
            </div>
            <div class="mb-3">
                <label for="status_imunisasi" class="form-label">Status Imunisasi</label>
                <select id="status_imunisasi" name="status_imunisasi" class="form-select" required>
                    <option value="" disabled selected>Pilih Status Imunisasi</option>
                    <option value="Lengkap">Lengkap</option>
                    <option value="Tidak Lengkap">Tidak Lengkap</option>
                </select>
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