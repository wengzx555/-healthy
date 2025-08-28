<?php
include 'koneksi.php';

session_start();
if (!isset($_SESSION['username'])) {
    header("location: login.php?pesan=belum_login");
}


// Hitung jumlah balita
$sql_balita = "SELECT COUNT(*) AS total_balita FROM tb_balita";
$query_balita = mysqli_query($db, $sql_balita);
$data_balita = mysqli_fetch_assoc($query_balita);
$total_balita = $data_balita['total_balita'];

// Hitung jumlah bumil
$sql_ibu_hamil = "SELECT COUNT(*) AS total_ibu_hamil FROM tb_bumil";
$query_ibu_hamil = mysqli_query($db, $sql_ibu_hamil);
$data_ibu_hamil = mysqli_fetch_assoc($query_ibu_hamil);
$total_ibu_hamil = $data_ibu_hamil['total_ibu_hamil'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Dashboard</title>
    <link rel="stylesheet" href="./css/bootstrap.min.css">
    <link rel="stylesheet" href="./css/style.css">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>

<style>
    .row .image {
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .row .image img {
        width: 40%;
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
                <form class="d-flex ms-auto">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="Search" aria-label="Search"
                            aria-describedby="button-addon2">
                        <button class="btn btn-primary" type="button" id="button-addon2"><i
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
                            <li><a class="dropdown-item" href="logout.php"><i class="ri-shut-down-line me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- end navbar -->

    <div class="offcanvas offcanvas-start sidebar-nav" tabindex="-1" id="offcanvasExample"
        aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-body p-0">
            <nav class="navbar-dark">
                <ul class="navbar-nav">
                    <li class="mt-5 mb-2">
                        <a href="index.php" class="nav-link px-3">
                            <span class="me-2"><i class="ri-dashboard-2-line text-primary"></i></span>
                            <span class="text-primary">Dashboard</span>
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

    <main class="mt-2 pt-3">
        <div class="container-fluid">
            <!-- <div class="row">
                <div class="col-md-12 fw-bold fs-3 mt-5 mb-3">Dashboard Posyandu</div>
            </div> -->
            <div class="row mt-5">
                <div class="col-md-3 mb-3">
                    <div class="card bg-primary text-white h-100 p-0">
                        <div class="card-header"><i class="ri-user-smile-line card-icon"></i> Balita Terdaftar</div>
                        <div class="card-body">
                            <h5 class="text-center"><?php echo $total_balita; ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-success text-white h-100">
                        <div class="card-header"><i class="ri-user-heart-line card-icon"></i> Ibu Hamil</div>
                        <div class="card-body">
                            <h5 class="text-center"><?php echo $total_ibu_hamil; ?></h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-warning text-white h-100">
                        <div class="card-header"><i class="ri-calendar-check-line card-icon"></i> Kunjungan Bulan Ini</div>
                        <div class="card-body">
                            <h5 class="text-center">0</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card bg-danger text-white h-100">
                        <div class="card-header"><i class="ri-hospital-line card-icon"></i> Imunisasi</div>
                        <div class="card-body">
                            <h5 class="text-center">0</h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <h2 class="text-success fw-bold">Selamat Datang, <?php echo $_SESSION['username']; ?> <i class="ri-group-fill"></i></h2>
                <!-- <div class="image">
                    <img src="./image/logo.png" alt="logo">
                </div> -->
            </div>
        </div>
    </main>

    <script src="./js/bootstrap.bundle.min.js"></script>
    <script src="./admin/js/script.js"></script>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const pesan = urlParams.get('pesan');

        if (pesan === "berhasil") {
            alert("Anda berhasil login!");
        }
    </script>


</body>

</html>