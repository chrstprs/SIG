<!DOCTYPE html>
<html lang="en">
<?php include "header.php"; ?>
<?php
session_start();
include "../koneksi.php";
?>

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
                        <h1 class="h3 mb-0 text-gray-800">Buat Akun Admin</h1>
                    </div>

                    <!-- Card for creating account -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Akun Admin</h6>
                        </div>
                        <div class="card-body">
                            <!-- Form for creating account -->
                            <form class="form-horizontal style-form" style="margin-top: 10px;" action="" method="post" enctype="multipart/form-data">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Nama</label>
                                    <div class="col-sm-6">
                                        <input name="nama" type="text" class="form-control" placeholder="Nama Admin" required />
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Username</label>
                                    <div class="col-sm-6">
                                        <input name="username" type="text" class="form-control" placeholder="Username" required />
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Password</label>
                                    <div class="col-sm-6">
                                        <input name="password" type="text" class="form-control" placeholder="Password" required />
                                    </div>
                                </div>

                                <!-- Tambahkan Input untuk Upload Gambar -->
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Foto</label>
                                    <div class="col-sm-6">
                                        <input name="foto" type="file" class="form-control" accept="image/*" required />
                                    </div>
                                </div>

                                <div class="form-group" style="margin-bottom: 20px;">
                                    <div class="col-sm-8">
                                        <input type="submit" name="simpan" value="Simpan" class="btn btn-sm btn-primary" />
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>

            <?php
            if (isset($_POST['simpan'])) {
                $nama = $_POST['nama'];
                $username = $_POST['username'];
                $password = $_POST['password']; // Simpan password tanpa hashing
                $foto = $_FILES['foto'];

                // Proses upload gambar
                $target_dir = "uploads/"; // Folder untuk menyimpan file
                $foto_name = basename($foto['name']);
                $target_file = $target_dir . $foto_name;
                $upload_ok = true;
                $image_file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

                // Validasi jenis file
                if (!in_array($image_file_type, ['jpg', 'png', 'jpeg', 'gif'])) {
                    $upload_ok = false;
                    echo "<script>alert('Hanya file gambar yang diperbolehkan (JPG, PNG, JPEG, GIF)');</script>";
                }

                // Cek ukuran file (maksimal 2MB)
                if ($foto['size'] > 2097152) {
                    $upload_ok = false;
                    echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB');</script>";
                }

                // Upload file jika validasi lolos
                if ($upload_ok && move_uploaded_file($foto['tmp_name'], $target_file)) {
                    // Simpan data ke database
                    $insert = mysqli_query($koneksi, "INSERT INTO admin (nama, username, password, foto) VALUES ('$nama', '$username', '$password', '$foto_name')");

                    if ($insert) {
                        echo "<script>alert('Akun admin berhasil ditambahkan'); window.location.href='daftar_akun.php';</script>";
                    } else {
                        echo "Gagal: " . mysqli_error($koneksi);
                    }
                } else {
                    echo "<script>alert('Gagal mengupload file');</script>";
                }
            }
            ?>
            <!-- End of Main Content -->
            <?php include "footer.php"; ?>
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
</body>

</html>
