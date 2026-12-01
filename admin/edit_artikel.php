<!DOCTYPE html>
<html lang="en">
<?php include "header.php"; ?>

<style>
    /* Pastikan content-wrapper dan footer saling melengkapi */
    #content-wrapper {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    /* Style footer untuk berada di bagian bawah tanpa overlap */
    #footer {
        background-color: #f8f9fa;
        padding: 10px;
        text-align: center;
        margin-top: auto; /* Menempatkan footer di bagian bawah */
    }
</style>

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
                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Edit Data Artikel</h1>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Artikel</h6>
                        </div>
                        <div class="card-body">

                            <?php
                            include '../koneksi.php';
                            $id = $_GET['id_artikel'];
                            $query = mysqli_query($koneksi, "SELECT * FROM artikel WHERE id_artikel='$id'");
                            $data  = mysqli_fetch_array($query);
                            ?>

                            <div class="panel-body">
                                <form class="form-horizontal style-form" style="margin-top: 20px;" action="edit_aksi_artikel.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">ID Artikel</label>
                                        <div class="col-sm-8">
                                            <input name="id_artikel" type="text" id="id_artikel" class="form-control" value="<?php echo $data['id_artikel']; ?>" readonly />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Judul</label>
                                        <div class="col-sm-8">
                                            <input name="judul" type="text" id="judul" class="form-control" value="<?php echo $data['judul']; ?>" required />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Isi Artikel</label>
                                        <div class="col-sm-8">
                                            <textarea name="isi_artikel" class="form-control" id="isi_artikel" rows="5" required><?php echo $data['isi_artikel']; ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Link Terkait</label>
                                        <div class="col-sm-8">
                                            <input name="link_terkait" class="form-control" id="link_terkait" type="text" value="<?php echo $data['link_terkait']; ?>" />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Tanggal Publikasi</label>
                                        <div class="col-sm-8">
                                            <input name="tanggal_publikasi" class="form-control" id="tanggal_publikasi" type="datetime-local" value="<?php echo date('Y-m-d\TH:i', strtotime($data['tanggal_publikasi'])); ?>" required />
                                        </div>
                                    </div>
                                    <!-- Penambahan input untuk jenis artikel -->
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Jenis Artikel</label>
                                        <div class="col-sm-8">
                                            <select name="jenis_artikel" class="form-control" id="jenis_artikel" required>
                                                <option value="artikel unggulan" <?php echo ($data['jenis_artikel'] == 'artikel unggulan') ? 'selected' : ''; ?>>Artikel Unggulan</option>
                                                <option value="artikel populer" <?php echo ($data['jenis_artikel'] == 'artikel populer') ? 'selected' : ''; ?>>Artikel Populer</option>
                                                <!-- Tambahkan jenis artikel lainnya jika ada -->
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Gambar</label>
                                        <div class="col-sm-8">
                                            <input name="gambar" class="form-control" id="gambar" type="file" />
                                            <small>Gambar saat ini: <?php echo $data['gambar']; ?></small>
                                        </div>
                                    </div>
                                    <div class="form-group" style="margin-bottom: 20px;">
                                        <label class="col-sm-2 col-sm-2 control-label"></label>
                                        <div class="col-sm-8">
                                            <input type="submit" value="Simpan" class="btn btn-sm btn-primary" />&nbsp;
                                        </div>
                                    </div>
                                    <div style="margin-top: 20px;"></div>
                                </form>
                            </div>

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <div id="footer">
                <?php include "footer.php"; ?>
            </div>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
</body>

</html>
