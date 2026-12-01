<?php
// koneksi database
include '../koneksi.php';

// menangkap data yang dikirim dari form
$id = $_POST['id_artikel'];
$judul = $_POST['judul'];
$isi_artikel = $_POST['isi_artikel'];
$link_terkait = $_POST['link_terkait'];
$tanggal_publikasi = $_POST['tanggal_publikasi'];
$jenis_artikel = $_POST['jenis_artikel']; // Ambil jenis artikel dari form

// cek apakah user mengupload gambar baru
if (isset($_FILES['gambar']['name']) && $_FILES['gambar']['name'] != "") {
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];
    $path = "../admin/img/" . $gambar;  // Pastikan path ini sesuai dengan lokasi folder "images"

    // pindahkan file gambar baru ke folder tujuan
    if (move_uploaded_file($tmp, $path)) {
        // update data beserta gambar dan jenis artikel ke database
        $query = "UPDATE artikel SET judul='$judul', isi_artikel='$isi_artikel', link_terkait='$link_terkait', tanggal_publikasi='$tanggal_publikasi', gambar='$gambar', jenis_artikel='$jenis_artikel' WHERE id_artikel='$id'";
    } else {
        echo "Gagal mengupload gambar";
        exit;
    }
} else {
    // update data tanpa mengubah gambar
    $query = "UPDATE artikel SET judul='$judul', isi_artikel='$isi_artikel', link_terkait='$link_terkait', tanggal_publikasi='$tanggal_publikasi', jenis_artikel='$jenis_artikel' WHERE id_artikel='$id'";
}

// eksekusi query update
mysqli_query($koneksi, $query);

// mengalihkan halaman kembali ke tampil_artikel.php
header("location:tampil_artikel.php");
?>
