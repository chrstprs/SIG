<?php
// mengaktifkan session php
session_start();

// menghubungkan dengan koneksi
include '../koneksi.php';

// menangkap data yang dikirim dari form
$username = $_POST['username'];
$password = $_POST['password'];

// menyeleksi data admin dengan username dan password yang sesuai
$data = mysqli_query($koneksi, "select * from admin where username='$username' and password='$password'");

// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($data);

if ($cek > 0) {
    // Ambil data admin dari database
    $row = mysqli_fetch_assoc($data);
    $admin_name = $row['nama'];      // Ambil nama admin
    $admin_photo = $row['foto'];     // Ambil foto admin (misal kolom 'foto' di database)

    // Simpan data ke dalam session
    $_SESSION['admin_name'] = $admin_name;
    $_SESSION['admin_photo'] = $admin_photo; // Menyimpan nama dan foto ke dalam session
    $_SESSION['status'] = "login";

    // Alihkan ke halaman index
    header("location:index.php");
} else {
    // Jika login gagal, kembali ke halaman login
    header("location:login.php?pesan=gagal");
}
?>
