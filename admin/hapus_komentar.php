<?php
// koneksi database
include '../koneksi.php';

// menangkap data id yang di kirim dari url
$id = $_GET['id_komentar'];


// menghapus data dari database
$query = mysqli_query($koneksi, "delete from komentar where id_komentar='$id'");
if ($query) {
    echo "<script>alert('komentar Berhasil Dihapus!'); window.location = 'tampil_komentar.php'</script>";
} else {
    echo "<script>alert('Komentar Gagal Dihapus!'); window.location = 'tampil_komentar.php'</script>";
}
