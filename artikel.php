<?php include "header1.php"; ?>
<?php
// Pastikan koneksi database di-include
include "koneksi.php"; // File ini harus berisi konfigurasi koneksi database
?>

<link rel="stylesheet" href="css/artikel.css">

<!-- Banner Area -->
<section class="about-banner">
  <div class="overlay"></div>
  <div class="container">
    <div class="row d-flex align-items-center justify-content-center">
      <div class="about-content col-lg-12">
        <h1 class="text-white">Data Artikel</h1>
        <p class="text-white link-nav">Halaman ini memuat informasi artikel di website</p>
      </div>
    </div>
  </div>
</section>


<!-- Main Content Area -->
<section id="main_content" class="section-gap">
    <div class="container">
        <div class="row">
           <!-- Artikel Unggulan -->
                  <h2 class="mb-4">Artikel Unggulan</h2>
                  <div class="row">
                      <?php
                      // Query untuk artikel unggulan
                      $query_unggulan = "SELECT * FROM artikel WHERE jenis_artikel = 'Artikel unggulan' ORDER BY tanggal_publikasi DESC LIMIT 6";
                      $result_unggulan = mysqli_query($koneksi, $query_unggulan);

                      if ($result_unggulan && mysqli_num_rows($result_unggulan) > 0) {
                          while ($row_unggulan = mysqli_fetch_assoc($result_unggulan)) {
                      ?>
                      <div class="col-lg-4 col-md-6 mb-4">
                          <div class="single-wisata">
                              <div class="thumb">
                                  <img src="admin/img/<?php echo $row_unggulan['gambar']; ?>" alt="<?php echo $row_unggulan['judul']; ?>">
                              </div>
                              <div class="details">
                                  <h4><?php echo $row_unggulan['judul']; ?></h4>
                                  <p><?php echo substr($row_unggulan['isi_artikel'], 0, 100); ?>...</p>
                                  <a href="<?php echo $row_unggulan['link_terkait']; ?>" class="primary-btn text-uppercase" target="_blank">Baca Selengkapnya</a>
                              </div>
                          </div>
                      </div>
                      <?php
                          }
                      } else {
                          echo "<div class='col-12'><p>Tidak ada artikel unggulan saat ini.</p></div>";
                      }
                      ?>
                  </div>

                  <!-- Artikel Populer -->
                  <h2 class="mb-4">Artikel Populer</h2>
                  <div class="row">
                      <?php
                      // Query untuk artikel populer
                      $query_populer = "SELECT * FROM artikel WHERE jenis_artikel = 'Artikel populer' ORDER BY tanggal_publikasi DESC LIMIT 6";
                      $result_populer = mysqli_query($koneksi, $query_populer);

                      if ($result_populer && mysqli_num_rows($result_populer) > 0) {
                          while ($row_populer = mysqli_fetch_assoc($result_populer)) {
                      ?>
                      <div class="col-lg-4 col-md-6 mb-4">
                          <div class="single-wisata">
                              <div class="thumb">
                                  <img src="admin/img/<?php echo $row_populer['gambar']; ?>" alt="<?php echo $row_populer['judul']; ?>">
                              </div>
                              <div class="details">
                                  <h4><?php echo $row_populer['judul']; ?></h4>
                                  <p><?php echo substr($row_populer['isi_artikel'], 0, 100); ?>...</p>
                                  <a href="<?php echo $row_populer['link_terkait']; ?>" class="primary-btn text-uppercase" target="_blank">Baca Selengkapnya</a>
                              </div>
                          </div>
                      </div>
                      <?php
                          }
                      } else {
                          echo "<div class='col-12'><p>Tidak ada artikel populer saat ini.</p></div>";
                      }
                      ?>
                  </div>
        </div>
    </div>
</section>

<?php include "footer.php"; ?>
