<?php
include("koneksi.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index | Data Balita</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>

<style>
    .table-wrapper {
        width: 100%;
        /* Lebar penuh */
        overflow-x: auto;
        /* Scroll horizontal jika tabel melebihi lebar */
        margin-bottom: 20px;
        /* Jarak bawah */
    }

    .table {
        min-width: 1200px;
        width: 100%;
        /* Lebar minimum tabel agar bisa scroll di desktop */
        white-space: nowrap;
        /* Cegah teks turun ke baris baru */
        border-collapse: collapse;
        /* Menghindari spasi antar border */
    }

    .table td,
    .table th {
        padding: 15px;
        /* Memberikan ruang lebih di dalam sel */
    }
</style>

<body class="animate__animated animate__fadeIn">
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-uppercase ml-4 text-dark" href="#">Aplikasi Layanan Kesehatan Posyandu</a>
            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <form class="d-flex ms-auto" action="search.php" method="POST">
                    <div class="input-group">
                        <input type="text" name="cari" class="form-control" placeholder="Search" aria-label="Search"
                            aria-describedby="button-addon2">
                        <button class="btn btn-primary" type="submit" id="button-addon2"><i
                                class="bi bi-search"></i></button>
                    </div>
                </form>

                <ul class="navbar-nav mb-2 mb-lg-0">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-person-fill"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person-fill me-2"></i>Account</a></li>
                            <li>
                                <hr>
                            </li>
                            <li><a class="dropdown-item" href="#"><i class="ri-shut-down-line me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- end navbar -->

    <!-- sidebar left -->
    <!-- <a class="btn btn-primary" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button"
        aria-controls="offcanvasExample">
        Link with href
    </a>
    <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample"
        aria-controls="offcanvasExample">
        Button with data-bs-target
    </button> -->

    <div class="offcanvas offcanvas-start sidebar-nav" tabindex="-1" id="offcanvasExample"
        aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-body p-0">
            <nav class="navbar-dark">
                <ul class="navbar-nav">
                    <li class="mt-5 mb-2">
                        <a href="index.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-dashboard-2-line"></i></span>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="data_balita.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-line-chart-line text-primary"></i></span>
                            <span class="text-primary">Data Balita</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="data_ibu.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-user-heart-line"></i></span>
                            <span>Data Ibu Hamil</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="jadwal.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-calendar-event-line"></i></span>
                            <span>Jadwal Posyandu</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="data_kader.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-team-line"></i></span>
                            <span>Daftar Kader</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="dokumentasi.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-image-line"></i></span>
                            <span>Dokumentasi Kegiatan</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="daftar-kader.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-book-open-line"></i></span>
                            <span>Edukasi Kesehatan</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    <!-- end sidebar -->

    <main class="mt-5 pt-3">
        <div class="container-fluid">
            <div class="row-mb-4 mt-4">
                <div class="col">
                    <h1 class="text-left fw-bold">Data Balita</h1>
                    <p class="text-left text-muted">Informasi lengkap tentang data balita di posyandu.</p>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col">
                    <a href="form-tambah-balita.php" class="btn btn-primary p-2 fw-normal">
                        <i class="bi bi-plus-circle"></i> Tambah Data
                    </a>
                    <a href="exp-dt-balita.php" class="btn btn-warning p-2 fw-normal" target="_blank">
                        <i class="bi bi-plus-circle"></i> Cetak PDF
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="table-wrapper">
                    <table class="table table-bordered">
                        <thead class="custom-thead">
                            <tr>
                                <th>No</th>
                                <th>Nama Lengkap</th>
                                <th>Tempat Tanggal Lahir</th>
                                <th>Jenis Kelamin</th>
                                <th>Berat Badan</th>
                                <th>Tinggi Badan</th>
                                <th>Status Imunisasi</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM tb_balita";
                            $query = mysqli_query($db, $sql);

                            $no = 1;
                            while ($balita = mysqli_fetch_array($query)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . $balita['nama_lengkap'] . "</td>";
                                echo "<td>" . $balita['temp_tanggal_lahir'] . "</td>";
                                echo "<td>" . $balita['jenis_kelamin'] . "</td>";
                                echo "<td>" . $balita['berat_badan'] . "</td>";
                                echo "<td>" . $balita['tinggi_badan'] . "</td>";
                                echo "<td>" . $balita['status_imunisasi'] . "</td>";
                                echo "<td>";
                                echo "<a href='form-edit-balita.php?id=" . $balita['id'] . "' class='edit'><i class='ri-pencil-fill'></i></a>";
                                echo "<a href='hapus_balita.php?id=" . $balita['id'] . "' class='delete' onclick='return confirm(\"Apakah anda yakin ingin menghapus data ini\")'><i class='ri-delete-bin-fill'></i></a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="./js/script.js"></script>
</body>

</html>