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
                        <h1 class="h3 mb-0 text-gray-800">Edit Data Akun Admin</h1>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Akun Admin</h6>
                        </div>
                        <div class="card-body">

                            <?php
                            include '../koneksi.php';
                            $id = $_GET['id'];
                            $query = mysqli_query($koneksi, "SELECT * FROM admin WHERE id='$id'");
                            $data  = mysqli_fetch_array($query);
                            ?>

                            <div class="panel-body">
                                <form class="form-horizontal style-form" style="margin-top: 20px;" action="edit_aksi_akun.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">ID Admin</label>
                                        <div class="col-sm-8">
                                            <input name="id" type="text" id="id" class="form-control" value="<?php echo $data['id']; ?>" readonly />
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Nama</label>
                                        <div class="col-sm-8">
                                            <input name="nama" type="text" id="nama" class="form-control" value="<?php echo $data['nama']; ?>" required />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Username</label>
                                        <div class="col-sm-8">
                                            <input name="username" type="text" id="username" class="form-control" value="<?php echo $data['username']; ?>" required />
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Password</label>
                                        <div class="col-sm-8">
                                            <input name="password" type="text" id="password" class="form-control" value="<?php echo $data['password']; ?>" required />
                                        </div>
                                    </div>

                                    <!-- Tambahkan form untuk foto -->
                                    <div class="form-group">
                                        <label class="col-sm-2 col-sm-2 control-label">Foto</label>
                                        <div class="col-sm-8">
                                            <!-- Tampilkan foto lama jika ada -->
                                            <?php if (!empty($data['foto'])): ?>
                                                <img src="uploads/<?php echo $data['foto']; ?>" alt="Foto Admin" style="width: 150px; height: auto; margin-bottom: 10px;">
                                            <?php endif; ?>
                                            
                                            <!-- Input file untuk mengganti foto -->
                                            <input name="foto" type="file" id="foto" class="form-control" accept="image/*" />
                                            <input type="hidden" name="foto_lama" value="<?php echo $data['foto']; ?>">
                                            <p style="margin-top: 10px; font-size: 12px; color: #888;">
                                                Biarkan kosong jika tidak ingin mengganti foto.
                                            </p>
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
