<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../tampil_data.php?pesan=belum_login");
}
include "../koneksi.php";
?>

<style>
    /* CSS untuk merapikan kolom Aksi */
    .table td .btn-sm {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 3 3px; /* Memberi sedikit jarak antar tombol */
    }

    .table td .btn-sm .fas {
        margin: 0; /* Menghapus margin bawaan icon */
    }

    .table td {
        text-align: left; /* Memusatkan isi kolom Aksi */
        vertical-align: middle; /* Menyejajarkan isi di tengah secara vertikal */
    }
</style>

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

                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Data Wisata</h6>
                            <a href="tambah_data.php" class="btn btn-sm btn-success">
                                <span class="fas fa-plus"></span> Tambah Wisata
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>NO</th>
                                        <th>Nama Wisata</th>
                                        <th>Alamat</th>
                                        <th>Latitude</th>
                                        <th>Longitude</th>
                                        <th>Kategori</th> <!-- Tambahan kolom -->
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 0;
                                    $data = mysqli_query($koneksi, "SELECT * FROM wisata");
                                    while ($d = mysqli_fetch_array($data)) {
                                        $no++;
                                    ?>
                                        <tr>
                                            <td><?php echo $no ?></td>
                                            <td>
                                                <b>
                                                <a href="detail_wisata.php?id_wisata=<?php echo $d['id_wisata']; ?>">
                                                        <?php echo $d['nama_wisata']; ?>
                                                    </a>
                                                </b>
                                            </td>
                                            <td><?php echo $d['alamat']; ?></td>
                                            <td><?php echo $d['latitude']; ?></td>
                                            <td><?php echo $d['longitude']; ?></td>
                                            <td><?php echo ucfirst($d['kategori']); ?></td> <!-- Menampilkan kategori -->
                                            <td>
                                                <a href="edit_data.php?id_wisata=<?php echo $d['id_wisata']; ?>" class="btn btn-sm btn-primary mx-1">
                                                    <span class="fas fa-edit"></span>
                                                </a>
                                                <a href="hapus_aksi.php?id_wisata=<?php echo $d['id_wisata']; ?>" class="btn btn-sm btn-danger mx-1">
                                                    <span class="fas fa-trash"></span>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include "footer.php"; ?>

        </div>
    </div>
    <!-- End of Page Wrapper -->
</body>
</html>
