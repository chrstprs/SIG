<?php
// Koneksi database
include '../koneksi.php';

// Menangkap data id yang dikirim melalui URL
$id = $_GET['id'];

// Cek jumlah akun admin yang tersisa
$result = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM admin");
$data = mysqli_fetch_assoc($result);

if ($data['total'] <= 1) {
    // Jika hanya ada satu akun admin, tolak penghapusan
    echo "<script>alert('Penghapusan ditolak! Minimal harus ada satu akun admin di sistem.'); window.location = 'daftar_akun.php'</script>";
} else {
    // Lanjutkan penghapusan
    $query = mysqli_query($koneksi, "DELETE FROM admin WHERE id='$id'");

    if ($query) {
        echo "<script>alert('Akun Admin Berhasil Dihapus!'); window.location = 'daftar_akun.php'</script>";
    } else {
        echo "<script>alert('Akun Admin Gagal Dihapus!'); window.location = 'daftar_akun.php'</script>";
    }
}
?>
