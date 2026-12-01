<?php
session_start();
if (empty($_SESSION['username'])) {
    header('location:../index.php');
} else {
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

                    <?php
                    $id = $_GET['id_artikel'];
                    $query = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id_artikel='$id'");
                    $data  = mysqli_fetch_array($query);
                    ?>

                <?php } ?>
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Detail Artikel <?php echo $data['judul']; ?></h1>
                    </div>
                    <!-- Article Details -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Detail Artikel</h6>
                        </div>
                        <div class="card-body">
                            <div class="panel-body">
                                <table id="example" class="table table-hover table-bordered">
                                    <tr>
                                        <td width="250">Judul Artikel</td>
                                        <td width="550"><?php echo $data['judul']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Isi Artikel</td>
                                        <td><?php echo nl2br($data['isi_artikel']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Artikel</td>
                                        <td><?php echo $data['jenis_artikel']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Link Terkait</td>
                                        <td><a href="<?php echo $data['link_terkait']; ?>" target="_blank"><?php echo $data['link_terkait']; ?></a></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Publikasi</td>
                                        <td><?php echo date("d-m-Y H:i", strtotime($data['tanggal_publikasi'])); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Gambar</td>
                                        <td>
                                            <?php if (!empty($data['gambar'])) { ?>
                                                <img src="../uploads/<?php echo $data['gambar']; ?>" alt="Gambar Artikel" width="200">
                                            <?php } else { ?>
                                                <p>Tidak ada gambar.</p>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
                </div>
                <!-- End of Main Content -->
                <?php include "footer.php"; ?>
            </div>
            <!-- End of Content Wrapper -->
        </div>
        <!-- End of Page Wrapper -->
    </body>

    </html>
