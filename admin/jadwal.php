<?php
include("koneksi.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Jadwal Posyandu</title>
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

    .custom-thead-jadwal tr th {
        font-weight: bold;
    }

    .custom-thead-jadwal th i {
        margin-left: 120px;
        color: #dedede;
    }

    .btn-success {
        background-color: #28a745;
        /* Hijau */
        color: white;
    }

    .btn-secondary {
        background-color: #6c757d;
        /* Abu-abu */
        color: white;
    }

</style>

<body class="animate__animated animate__fadeIn">
    <!-- navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-uppercase ml-4 text-dark" href="#">Aplikasi Layanan Kesehatan Posyandu</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <form class="d-flex ms-auto align-items-center me-3">
                    <h5 class="mb-0"><?php echo date('d-m-Y'); ?></h5>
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
                            <span class="me-2"><i class="ri-line-chart-line"></i></span>
                            <span>Data Balita</span>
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
                            <span class="me-2"><i class="ri-calendar-event-line text-primary"></i></span>
                            <span class="text-primary">Jadwal Posyandu</span>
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
                    <h1 class="text-left fw-bold">Jadwal Posyandu</h1>
                    <p class="text-left text-muted">Informasi tentang jadwal kegaitan di posyandu.</p>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col">
                    <a href="form_tambah_jadwal.php" class="btn btn-primary p-2 fw-bold">
                        <i class="bi bi-plus-circle"></i> Tambah Data
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="table-wrapper">
                    <table class="table table-bordered">
                        <thead class="custom-thead-jadwal">
                            <tr>
                                <th>No</th>
                                <th>Tanggal <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Waktu <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Lokasi <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Kegiatan <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM tb_jadwal";
                            $query = mysqli_query($db, $sql);

                            $no = 1;
                            while ($jadwal = mysqli_fetch_array($query)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . $jadwal['tanggal'] . "</td>";
                                echo "<td>" . $jadwal['waktu'] . "</td>";
                                echo "<td>" . $jadwal['lokasi'] . "</td>";
                                echo "<td>" . $jadwal['kegiatan'] . "</td>";

                                echo "<td>";
                                // Tombol status
                                if ($jadwal['status'] == "Selesai") {
                                    echo "<a href='update_status.php?id=" . $jadwal['id'] . "&status=Belum' class='btn btn-success'>";
                                    echo "<i class='bi bi-check-circle'></i> Selesai";
                                    echo "</a>";
                                } else {
                                    echo "<a href='update_status.php?id=" . $jadwal['id'] . "&status=Selesai' class='btn btn-warning text-dark'>";
                                    echo "<i class='bi bi-x-circle'></i> Belum";
                                    echo "</a>";
                                }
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