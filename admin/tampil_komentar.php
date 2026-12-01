<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../tampil_data.php?pesan=belum_login");
}
include "../koneksi.php";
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

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Data Komentar</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>NO</th>
                                            <th>Nama Pengguna</th>
                                            <th>Komentar</th>
                                            <th>Nama Wisata</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 0;
                                        $data = mysqli_query($koneksi, "
                                            SELECT komentar.id_komentar, komentar.nama_pengguna, komentar.isi_komentar, wisata.nama_wisata
                                            FROM komentar
                                            JOIN wisata ON komentar.id_wisata = wisata.id_wisata
                                        ");
                                        while ($d = mysqli_fetch_array($data)) {
                                            $no++;
                                        ?>
                                            <tr>
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $d['nama_pengguna']; ?></td>
                                                <td><?php echo $d['isi_komentar']; ?></td>
                                                <td><?php echo $d['nama_wisata']; ?></td>
                                                <td>
                                                    <a href="hapus_komentar.php?id_komentar=<?php echo $d['id_komentar']; ?>" class="btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus komentar ini?');"><span class="fas fa-trash"></a>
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
                <!-- /.container-fluid -->
            </div>
            <!-- /.content -->
            
            <!-- Footer -->
            <?php include "footer.php"; ?>
        </div>
        <!-- /.content-wrapper -->
    </div>
    <!-- End of Page Wrapper -->
</body>
</html>
