<?php
// Sertakan file koneksi
include('koneksi.php');

// Periksa jika ada pencarian
$search_query = isset($_GET['search_query']) ? mysqli_real_escape_string($koneksi, $_GET['search_query']) : '';

// Jika ada pencarian, ambil data tempat wisata berdasarkan pencarian
if (!empty($search_query)) {
    $sql = "SELECT * FROM wisata WHERE nama_wisata LIKE '%$search_query%' LIMIT 1";
    $result = mysqli_query($koneksi, $sql);

    // Jika data ditemukan, arahkan ke detail.php
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        header("Location: detail.php?id_wisata=" . $row['id_wisata']);
        exit(); // Hentikan eksekusi lebih lanjut
    }
}
?>

<!-- Tampilkan form pencarian -->
<form action="search.php" method="GET">
    <input type="text" name="search_query" placeholder="Cari tempat wisata..." value="<?php echo isset($_GET['search_query']) ? $_GET['search_query'] : ''; ?>">
    <button type="submit">Cari</button>
</form>

<!-- Tampilkan hasil jika tidak ditemukan -->
<?php if (!empty($search_query)) { ?>
    <h2>Hasil Pencarian untuk: <?php echo htmlspecialchars($search_query); ?></h2>
    <p>Tidak ditemukan tempat wisata yang sesuai dengan pencarian Anda.</p>
<?php } ?>
