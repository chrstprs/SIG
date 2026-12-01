<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../tampil_data.php?pesan=belum_login");
}
include "../koneksi.php";

// Query untuk menghitung jumlah data
$queryWisata = "SELECT COUNT(*) AS total_wisata FROM wisata";
$resultWisata = mysqli_query($koneksi, $queryWisata);
$dataWisata = mysqli_fetch_assoc($resultWisata);

$queryAdmin = "SELECT COUNT(*) AS total_admin FROM admin";
$resultAdmin = mysqli_query($koneksi, $queryAdmin);
$dataAdmin = mysqli_fetch_assoc($resultAdmin);

$queryKomentar = "SELECT COUNT(*) AS total_komentar FROM komentar";
$resultKomentar = mysqli_query($koneksi, $queryKomentar);
$dataKomentar = mysqli_fetch_assoc($resultKomentar);

$queryArtikel = "SELECT COUNT(*) AS total_artikel FROM artikel";
$resultArtikel = mysqli_query($koneksi, $queryArtikel);
$dataArtikel = mysqli_fetch_assoc($resultArtikel);
?>

<!DOCTYPE html>
<html lang="en">
<?php include "header.php"; ?>

<body id="page-top">
    <!-- Page Wrapper -->
    <div id="wrapper">
        <?php include "menu_sidebar.php"; ?>
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <?php include "menu_topbar.php"; ?>

                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                    </div>

                    <!-- Content Row -->
                    <div class="row">
                        <!-- Card Wisata -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <a href="tampil_data.php" style="text-decoration: none;">
                                <div class="card border-left-primary shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                    Jumlah Wisata</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo $dataWisata['total_wisata']; ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-map-marker-alt fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Card Admin -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <a href="daftar_akun.php" style="text-decoration: none;">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    Jumlah Admin</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo $dataAdmin['total_admin']; ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-user-shield fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Card Komentar -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <a href="tampil_komentar.php" style="text-decoration: none;">
                                <div class="card border-left-info shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                    Jumlah Komentar</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo $dataKomentar['total_komentar']; ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-comments fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Card Artikel -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <a href="tampil_artikel.php" style="text-decoration: none;">
                                <div class="card border-left-warning shadow h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                    Jumlah Artikel</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                    <?php echo $dataArtikel['total_artikel']; ?>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <center><img src="img/bengkulu.png" alt="logobkllogo" width="150px"> </center>
                <br>
                <h2>
                    <center><b>SISTEM INFORMASI GEOGRAFIS </b> </center>
                </h2>
                <h2>
                    <center><b>PEMETAAN OBJEK WISATA </b> </center>
                </h2>
                <h2>
                    <center><a href="../index.php"><button class="btn btn-primary" type="button" href="../index.php">Lihat Web</button></a></center>
                </h2>
            </div>
        </div>
    </div>

    <!-- Add the jQuery and Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
</body>
</html>
