<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../tampil_artikel.php?pesan=belum_login");
}
include "../koneksi.php";
?>

<style>
    /* CSS untuk merapikan kolom Aksi */
    .table td .btn-sm {
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 3px 3px; /* Memberi sedikit jarak antar tombol */
    }

    .table td .btn-sm .fas {
        margin: 0; /* Menghapus margin bawaan icon */
    }

    .table td {
        text-align: left; /* Menyejajarkan isi kolom Aksi */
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
                            <h6 class="m-0 font-weight-bold text-primary">Artikel</h6>
                            <a href="tambah_artikel.php" class="btn btn-sm btn-success">
                                <span class="fas fa-plus"></span> Tambah Artikel
                            </a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>NO</th>
                                            <th>Judul</th>
                                            <th>Jenis Artikel</th> <!-- Kolom baru untuk Jenis Artikel -->
                                            <th>Isi Artikel</th>
                                            <th>Link Terkait</th>
                                            <th>Tanggal Publikasi</th>
                                            <th>Gambar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 0;
                                        $data = mysqli_query($koneksi, "SELECT * FROM artikel");
                                        while ($d = mysqli_fetch_array($data)) {
                                            $no++;
                                        ?>
                                            <tr>
                                                <td><?php echo $no ?></td>
                                                <td><b><a href="detail_artikel.php?id_artikel=<?php echo $d['id_artikel']; ?>"> <?php echo $d['judul']; ?> </a></b></td>
                                                <td><?php echo ucfirst($d['jenis_artikel']); ?></td> <!-- Menampilkan jenis artikel -->
                                                <td><?php echo substr($d['isi_artikel'], 0, 50) . '...'; ?></td>
                                                <td><?php echo $d['link_terkait']; ?></td>
                                                <td><?php echo date('d-m-Y H:i', strtotime($d['tanggal_publikasi'])); ?></td>
                                                <td>
                                                    <?php if ($d['gambar']): ?>
                                                        <img src="path/to/your/images/<?php echo $d['gambar']; ?>" alt="Gambar Artikel" style="width: 50px; height: auto;">
                                                    <?php else: ?>
                                                        Tidak Ada Gambar
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <a href="edit_artikel.php?id_artikel=<?php echo $d['id_artikel']; ?>" class="btn btn-sm btn-primary mx-1">
                                                        <span class="fas fa-edit"></span>
                                                    </a>
                                                    <a href="hapus_artikel.php?id_artikel=<?php echo $d['id_artikel']; ?>" class="btn btn-sm btn-danger mx-1" onclick="return confirm('Yakin ingin menghapus artikel ini?');">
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
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php include "footer.php"; ?>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->
</body>

</html>