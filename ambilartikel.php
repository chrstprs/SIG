<?php
include "koneksi.php";

// Periksa apakah ada parameter jenis artikel
$jenis_artikel = isset($_GET['jenis']) ? mysqli_real_escape_string($koneksi, $_GET['jenis']) : '';

$query = "SELECT * FROM artikel";

// Jika parameter jenis artikel ada, tambahkan klausa WHERE
if ($jenis_artikel) {
    $query .= " WHERE jenis_artikel = '$jenis_artikel'";
}

$Q = mysqli_query($koneksi, $query);
if ($Q) {
    $posts = array();
    if (mysqli_num_rows($Q)) {
        while ($post = mysqli_fetch_assoc($Q)) {
            $posts[] = $post;
        }
    }
    $data = json_encode(array('results' => $posts));
    echo $data;
}
?>
