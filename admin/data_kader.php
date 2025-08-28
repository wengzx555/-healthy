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
                            <span class="me-2"><i class="ri-calendar-event-line"></i></span>
                            <span>Jadwal Posyandu</span>
                        </a>
                    </li>
                    <li class="mb-2">
                        <a href="data_kader.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-team-line text-primary"></i></span>
                            <span class="text-primary">Daftar Kader</span>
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
                    <h1 class="text-left fw-bold">Kader Posyandu</h1>
                    <p class="text-left text-muted">Informasi tentang kader di posyandu.</p>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col">
                    <a href="" class="btn btn-primary p-2 fw-bold">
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
                                <th>Nama <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Jenis Kelamin <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Umur <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Alamat <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Agama <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Keahlian Khusus <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Golongan Darah <i class="ri-arrow-up-down-fill"></i></th>
                                <th>No Telpon <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Email <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Jabatan <i class="ri-arrow-up-down-fill"></i></th>
                                <th>Foto</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT * FROM tb_kader";
                            $query = mysqli_query($db, $sql);

                            $no = 1;
                            while ($kader = mysqli_fetch_array($query)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . $kader['nama'] . "</td>";
                                echo "<td>" . $kader['jenkel'] . "</td>";
                                echo "<td>" . $kader['umur'] . "</td>";
                                echo "<td>" . $kader['alamat'] . "</td>";
                                echo "<td>" . $kader['agama'] . "</td>";
                                echo "<td>" . $kader['keahlian_khusus'] . "</td>";
                                echo "<td>" . $kader['gol_darah'] . "</td>";
                                echo "<td>" . $kader['no_hp'] . "</td>";
                                echo "<td>" . $kader['email'] . "</td>";
                                echo "<td>" . $kader['jabatan'] . "</td>";

                                // Menampilan foto
                                echo "<td>";
                                if (!empty($kader['foto']) && file_exists('uploads/foto_kader/' . $kader['foto'])) {
                                    echo "<img src='uploads/foto_kader/" . $kader['foto'] . "' alt='Foto Kader' width='40' height='40' style='object-fit:cover;'>";
                                } else {
                                    echo "Foto tidak tersedia";
                                }
                                echo "</td>";                                

                                // Tombol status
                                echo "<td>";
                                if ($kader['status'] == "Aktif") {
                                    echo "<a href='update_status_kader.php?id=" . $kader['id'] . "&status=Tidak Aktif' class='btn btn-success'>";
                                    echo "<i class='bi bi-check-circle'></i> Aktif";
                                    echo "</a>";
                                } else {
                                    echo "<a href='update_status_kader.php?id=" . $kader['id'] . "&status=Aktif' class='btn btn-warning text-dark'>";
                                    echo "<i class='bi bi-x-circle'></i> Tidak Aktif";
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