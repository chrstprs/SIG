<?php
include "koneksi.php";  // Pastikan Anda memiliki koneksi ke database

// Atur zona waktu
date_default_timezone_set('Asia/Jakarta'); 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_wisata = $_POST['id_wisata'];
    $nama_pengguna = $_POST['nama_pengguna'];
    $isi_komentar = $_POST['isi_komentar'];

    // Menambahkan tanggal komentar dengan menggunakan fungsi NOW() untuk mendapatkan waktu server saat ini
    $query = "INSERT INTO komentar (id_wisata, nama_pengguna, isi_komentar, tanggal_komentar) 
              VALUES ('$id_wisata', '$nama_pengguna', '$isi_komentar', NOW())";

    if (mysqli_query($koneksi, $query)) {
        // Redirect kembali ke halaman detail setelah berhasil menambah komentar
        header("Location: detail.php?id_wisata=$id_wisata");
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>
