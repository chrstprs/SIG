<?php
// Koneksi database
include '../koneksi.php';

// Menangkap data id yang dikirim melalui URL
$id = $_GET['id_artikel'];  // Pastikan nama parameter di URL adalah 'id_artikel'

// Menghapus data dari tabel artikel
$query = mysqli_query($koneksi, "DELETE FROM artikel WHERE id_artikel='$id'");

if ($query) {
    echo "<script>alert('Artikel Berhasil Dihapus!'); window.location = 'tampil_artikel.php'</script>";
} else {
    echo "<script>alert('Artikel Gagal Dihapus!'); window.location = 'tampil_artikel.php'</script>";
}
?>
