<?php
// koneksi database
include '../koneksi.php';

// menangkap data yang dikirim dari form
$id = $_POST['id_wisata'];
$nama = mysqli_real_escape_string($koneksi, $_POST['nama_wisata']);
$alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
$latitude = mysqli_real_escape_string($koneksi, $_POST['latitude']);
$longitude = mysqli_real_escape_string($koneksi, $_POST['longitude']);

// Memproses kategori sebagai array
if (isset($_POST['kategori'])) {
    $kategori = $_POST['kategori']; // Data kategori dikirim sebagai array
    $kategoriStr = implode(',', $kategori); // Gabungkan kategori menjadi string dengan pemisah koma
} else {
    $kategoriStr = ''; // Jika tidak ada kategori dipilih
}

// Update data ke database
$query = "UPDATE wisata SET 
            nama_wisata = '$nama',
            alamat = '$alamat',
            deskripsi = '$deskripsi',
            latitude = '$latitude',
            longitude = '$longitude',
            kategori = '$kategoriStr' 
          WHERE id_wisata = '$id'";

if (mysqli_query($koneksi, $query)) {
    // Jika berhasil, redirect ke tampil_data.php
    header("location:tampil_data.php");
} else {
    // Jika gagal, tampilkan error
    echo "Error: " . mysqli_error($koneksi);
}
?>
