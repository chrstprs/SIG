<?php
// Koneksi ke database
include 'koneksi.php';

// Query untuk mendapatkan data artikel
$query = "SELECT id_artikel, judul, konten, gambar FROM artikel ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);

$articles = [];
while ($row = mysqli_fetch_assoc($result)) {
    $articles[] = $row;
}

// Mengembalikan data dalam format JSON
echo json_encode(['results' => $articles]);
?>
