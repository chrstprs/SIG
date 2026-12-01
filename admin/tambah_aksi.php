<?php
// koneksi database
include '../koneksi.php';

// menangkap data yang di kirim dari form
$nama = $_POST['nama_wisata'];
$alamat = $_POST['alamat'];
$deskripsi = $_POST['deskripsi'];
$gambar = $_POST['gambar'];
$latitude = $_POST['latitude'];
$longitude = $_POST['longitude'];

// menginput data ke database
mysqli_query($koneksi, "insert into wisata values('','$nama','$alamat','$deskripsi','$gambar','$latitude','$longitude')");

// mengalihkan halaman kembali ke index.php
header("location:tampil_data.php");
?>
<?php
// ... (kode yang sudah ada)

if (isset($_FILES['gambar'])) {
    $file_name = $_FILES['gambar']['name'];
    $file_tmp = $_FILES['gambar']['tmp_name'];
    $upload_dir = "img/";  // Ganti dengan direktori yang sesuai di server Anda

    // Pindahkan gambar ke direktori yang diinginkan
    move_uploaded_file($file_tmp, $upload_dir . $file_name);
}

// Lanjutkan dengan pengolahan data lainnya

// ...
?>

<?php
// ... (kode yang sudah ada)

if (isset($_FILES['gambar'])) {
    $file_name = $_FILES['gambar']['name'];
    $file_tmp = $_FILES['gambar']['tmp_name'];
    $upload_dir = "uploads/";  // Ganti dengan direktori yang sesuai di server Anda

    // Pindahkan gambar ke direktori yang diinginkan
    move_uploaded_file($file_tmp, $upload_dir . $file_name);
}

// Lanjutkan dengan pengolahan data lainnya

// ...
?>

