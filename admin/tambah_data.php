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
                        <h1 class="h3 mb-0 text-gray-800">Tambah Data Tempat Wisata</h1>
                    </div>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Tambah Data</h6>
                        </div>
                        <div class="card-body">

                            <!-- Main content -->
                            <form class="form-horizontal style-form" style="margin-top: 10px;" action="tambah_data.php" method="post" enctype="multipart/form-data" name="form1" id="form1">

                                <div class="form-group">
                                    <label class="col-sm-2 col-sm-2 control-label">Nama Wisata</label>
                                    <div class="col-sm-6">
                                        <input name="nama_Wisata" type="text" class="form-control" placeholder="Nama Wisata" required />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 col-sm-4 control-label">Alamat</label>
                                    <div class="col-sm-6">
                                        <input name="alamat" class="form-control" type="text" placeholder="Alamat" required />
                                    </div>
                                </div>
                                
                                <!-- Multiple image input -->
                                <div class="form-group">
                                    <label class="col-sm-2 col-sm-4 control-label">Gambar</label>
                                    <div class="col-sm-6">
                                        <input name="gambar[]" type="file" class="form-control-file" accept="image/*" multiple />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Deskripsi</label>
                                    <div class="col-sm-6">
                                        <textarea name="deskripsi" class="form-control" placeholder="Deskripsi" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 col-sm-4 control-label">Latitude</label>
                                    <div class="col-sm-6">
                                        <input name="latitude" class="form-control" type="text" placeholder="-7.3811577" required />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 col-sm-4 control-label">Longitude</label>
                                    <div class="col-sm-6">
                                        <input name="longitude" class="form-control" type="text" placeholder="109.2550945" required />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Kategori</label>
                                    <div class="col-sm-6">
                                        <label>
                                            <input type="checkbox" name="kategori[]" value="alam"> Alam
                                        </label><br>
                                        <label>
                                            <input type="checkbox" name="kategori[]" value="buatan"> Buatan
                                        </label><br>
                                        <label>
                                            <input type="checkbox" name="kategori[]" value="sejarah"> Sejarah
                                        </label><br>
                                        <label>
                                            <input type="checkbox" name="kategori[]" value="religi"> Religi
                                        </label>
                                    </div>
                                </div>


                                <div class="form-group" style="margin-bottom: 20px;">
                                    <label class="col-sm-2 col-sm-4 control-label"></label>
                                    <div class="col-sm-8">
                                        <input type="submit" name='simpan' value="Simpan" class="btn btn-sm btn-primary" />
                                    </div>
                                </div>
                                <div style="margin-top: 20px;"></div>
                                
                            </form>

                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->
            </div>

<?php
if (isset($_POST['simpan'])) {
    // Mengamankan input lainnya tetap sama
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_Wisata']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $latitude = mysqli_real_escape_string($koneksi, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($koneksi, $_POST['longitude']);
    $id_admin = 1; // Ambil id_admin dari session

    // Proses kategori
    $kategori = $_POST['kategori']; // Data kategori sebagai array
    $valid_kategori = ['alam', 'buatan', 'sejarah', 'religi'];

    // Validasi kategori
    foreach ($kategori as $kat) {
        if (!in_array($kat, $valid_kategori)) {
            echo "<script>alert('Kategori tidak valid.')</script>";
            exit;
        }
    }

    // Gabungkan kategori menjadi string dengan pemisah koma
    $kategoriStr = implode(',', $kategori);

    // Penanganan gambar tetap sama...
    $gambarFiles = $_FILES['gambar'];
    $uploadedFiles = [];
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    $errorMessage = "";

    for ($i = 0; $i < count($gambarFiles['name']); $i++) {
        $filename = $gambarFiles['name'][$i];
        $tmp_name = $gambarFiles['tmp_name'][$i];
        $fileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        $newName = 'img_' . time() . "_" . $i . '.' . $fileType;

        if (!in_array($fileType, $allowedTypes)) {
            $errorMessage = "Format file gambar tidak diizinkan.";
            break;
        } else {
            if (move_uploaded_file($tmp_name, './img/' . $newName)) {
                $uploadedFiles[] = $newName;
            } else {
                $errorMessage = "Gagal mengupload gambar.";
                break;
            }
        }
    }

    if (empty($errorMessage)) {
        $gambarFilesStr = implode(',', $uploadedFiles);

        // Tambahkan kategori ke query INSERT
        $stmt = $koneksi->prepare("INSERT INTO wisata (id_admin, nama_wisata, alamat, deskripsi, gambar, latitude, longitude, kategori) 
                                   VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssss", $id_admin, $nama, $alamat, $deskripsi, $gambarFilesStr, $latitude, $longitude, $kategoriStr);

        if ($stmt->execute()) {
            echo "<script>alert('Tambah data berhasil dilakukan'); window.location='tampil_data.php';</script>";
        } else {
            echo "Gagal: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "<script>alert('$errorMessage')</script>";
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