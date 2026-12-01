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
                        <h1 class="h3 mb-0 text-gray-800">Buat Artikel</h1>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Artikel</h6>
                        </div>
                        <div class="card-body">

                            <!-- Main content -->
                            <form class="form-horizontal style-form" style="margin-top: 10px;" action="" method="post" enctype="multipart/form-data" name="form1" id="form1">

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Judul Artikel</label>
                                    <div class="col-sm-6">
                                        <input name="judul_artikel" type="text" class="form-control" placeholder="Judul Artikel" required />
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Artikel</label>
                                    <div class="col-sm-6">
                                        <textarea name="artikel" class="form-control" rows="5" placeholder="Isi artikel..." required></textarea>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Jenis Artikel</label>
                                    <div class="col-sm-6">
                                        <select name="jenis_artikel" class="form-control" required>
                                            <option value="" disabled selected>Pilih Jenis Artikel</option>
                                            <option value="Artikel Unggulan">Artikel Unggulan</option>
                                            <option value="Artikel Populer">Artikel Populer</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Gambar</label>
                                    <div class="col-sm-6">
                                        <input name="gambar" type="file" class="form-control-file" accept="image/*" required />
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Link Informasi Terkait</label>
                                    <div class="col-sm-6">
                                        <input name="link_info" type="url" class="form-control" placeholder="Masukkan URL artikel terkait" />
                                    </div>
                                </div>

                                <div class="form-group" style="margin-bottom: 20px;">
                                    <div class="col-sm-8">
                                        <input type="submit" name='simpan' value="Simpan" class="btn btn-sm btn-primary" />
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
                // Mengamankan input untuk mencegah SQL Injection
                $judul_artikel = mysqli_real_escape_string($koneksi, $_POST['judul_artikel']);
                $artikel = mysqli_real_escape_string($koneksi, $_POST['artikel']);
                $jenis_artikel = mysqli_real_escape_string($koneksi, $_POST['jenis_artikel']);
                $link_info = mysqli_real_escape_string($koneksi, $_POST['link_info']);
                $tanggal_publikasi = date('Y-m-d H:i:s');
                $id_admin = 1; // Ambil dari session jika tersedia

                $filename = $_FILES['gambar']['name'];
                $tmp_name = $_FILES['gambar']['tmp_name'];
                $type1 = explode('.', $filename);
                $type2 = strtolower(end($type1));
                $newname = 'img' . time() . '.' . $type2;
                $tipe_diizinkan = array('jpg', 'jpeg', 'png', 'gif');

                if (!in_array($type2, $tipe_diizinkan)) {
                    echo "<script>alert('Format file tidak diizinkan')</script>";
                } else {
                    move_uploaded_file($tmp_name, './img/' . $newname);

                    // Menggunakan prepared statement untuk kueri
                    $stmt = $koneksi->prepare("INSERT INTO artikel (judul, isi_artikel, jenis_artikel, gambar, link_terkait, tanggal_publikasi, id_admin) 
                                               VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssssssi", $judul_artikel, $artikel, $jenis_artikel, $newname, $link_info, $tanggal_publikasi, $id_admin);

                    if ($stmt->execute()) {
                        echo "<script>alert('Tambah data berhasil dilakukan')</script>";
                    } else {
                        echo "Gagal: " . $stmt->error;
                    }

                    $stmt->close();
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
