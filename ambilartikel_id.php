<?php
include "header.php";

// Periksa apakah id_artikel ada dalam URL dan valid
if (isset($_GET['id_artikel']) && is_numeric($_GET['id_artikel'])) {
    $id_artikel = intval($_GET['id_artikel']); // Pastikan menjadi integer

    // Query untuk mengambil data artikel berdasarkan ID
    $query = "SELECT * FROM artikel WHERE id_artikel = $id_";
    $result = mysqli_query($koneksi, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $artikel = mysqli_fetch_assoc($result);
    } else {
        $artikel = null; // Artikel tidak ditemukan
    }
} else {
    $artikel = null; // ID tidak valid
}
?>

<section class="artikel-detail">
    <?php if ($artikel): ?>
        <h1><?php echo htmlspecialchars($artikel['judul']); ?></h1>
        <img src="admin/img/<?php echo htmlspecialchars($artikel['gambar']); ?>" alt="<?php echo htmlspecialchars($artikel['judul']); ?>" class="img-fluid">
        <p><?php echo nl2br(htmlspecialchars($artikel['konten'])); ?></p>
    <?php else: ?>
        <h2>Artikel Tidak Ditemukan</h2>
        <p>Maaf, artikel yang Anda cari tidak tersedia atau ID artikel salah.</p>
    <?php endif; ?>
</section>

<?php include "footer.php"; ?>
