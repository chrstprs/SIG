<?php include "header1.php"; ?>
<?php
$id = $_GET['id_wisata'];
include_once "ambildata_id.php";
$obj = json_decode($data);
$id_wisata = "";
$nama_wisata = "";
$alamat = "";
$deskripsi = "";
$lat = "";
$long = "";
$gambar = "";
foreach ($obj->results as $item) {
  $id_wisata .= $item->id_wisata;
  $nama_wisata .= $item->nama_wisata;
  $alamat .= $item->alamat;
  $deskripsi .= $item->deskripsi;
  $lat .= $item->latitude;
  $long .= $item->longitude;
  $gambar .= $item->gambar;
}

$title = 'Detail dan Lokasi : ' . $nama_wisata;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?></title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.css" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.js"></script>
  <!-- Tambahkan Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <link rel="stylesheet" href="css/detail.css">

</head>
<body>

<!-- start banner Area -->
<section class="about-banner relative">
  <div class="overlay overlay-bg"></div>
  <div class="container">
    <div class="row d-flex align-items-center justify-content-center">
      <div class="about-content col-lg-12">
        <h1 class="text-white">Detail Informasi Geografis Wisata</h1>
      </div>
    </div>
  </div>
</section>
<!-- End banner Area -->

<!-- Start about-info Area -->
<section class="about-info-area"class="section-gap">
  <div class="container">
  <div class="title text-center">
      <h1 class="mb-10 title" style="background-color: white; font-size: 36px; font-weight: bold;">Informasi Wisata</h1>
  </div>
    <div class="row">

    <!-- Kolom Kiri: Informasi Wisata -->
<div class="col-md-7" data-aos="fade-up" data-aos-delay="200">
  <div class="panel panel-info panel-dashboard">
    <div class="panel-heading centered">
    <h4 class="font-weight-bold mt-4">Detail Wisata:</h4>
    </div>
    <div class="panel-body">
      <!-- Tabel Informasi Wisata -->
      <table class="table table-bordered table-striped table-hover custom-table">
        <tr>
          <th style="width: 30%; font-size: 12px; padding: 12px;">Nama Wisata</th>
          <td style="font-size: 12px; padding: 12px;"><?= $nama_wisata ?></td>
        </tr>
        <tr>
          <th style="font-size: 12px; padding: 12px;">Alamat</th>
          <td style="font-size: 12px; padding: 12px;"><?= $alamat ?></td>
        </tr>
        <tr>
          <th style="font-size: 12px; padding: 12px;">Latitude</th>
          <td style="font-size: 12px; padding: 12px;"><?= $lat ?></td>
        </tr>
        <tr>
          <th style="font-size: 12px; padding: 12px;">Longitude</th>
          <td style="font-size: 12px; padding: 12px;"><?= $long ?></td>
        </tr>
      </table>

      <!-- Judul Deskripsi Wisata -->
      <h4 class="font-weight-bold mt-4">Deskripsi Wisata:</h4>

      <!-- Deskripsi Wisata -->
      <p class="deskripsi-text"><?php echo nl2br($deskripsi); ?></p>

      <!-- Gambar Wisata -->
      <div class="image-view mt-4">
        <h4  class="font-weight-bold mt-4">Gambar Wisata:</h4>
        <img src="admin/img/<?= $gambar ?>" class="img-fluid rounded shadow" alt="Gambar Wisata" style="width: 100%; max-width: 300px;">
      </div>
    </div>
  </div>
</div>


      <!-- Kolom Kanan: Lokasi Peta -->
      <div class="col-md-5" data-aos="zoom-in">
        <div class="panel panel-info panel-dashboard">
          <div class="panel-heading centered">
            <h2 class="panel-title"><strong>Lokasi</strong></h2>
          </div>
          <div class="panel-body">
            <div id="map" style="width:100%;height:380px;"></div>
            <div style="text-align: center; margin-top: 10px;">
              <a href="https://www.google.com/maps/dir/?api=1&destination=<?php echo $lat; ?>,<?php echo $long; ?>" target="_blank" 
                 class="btn btn-primary">Directions</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- End about-info Area -->

<!-- Section: Other Destinations -->
<section id="wisata_terfavorit" class="section-gap">
            <div class="container">
                <div class="title text-center">
                    <h1 class="mb-10" style="background-color: white;font-size: 36px; font-weight: bold;">Destinasi Wisata</h1>
                </div>
                <div class="row">
                    <?php
                    $data = file_get_contents('http://localhost/ppl/pplsig/ambildata.php');
                    $results = json_decode($data, true)['results'] ?? [];
                    $results = array_slice($results, 0, 3); // Batasi ke 3 tempat wisata

                    if (!empty($results)) {
                        foreach ($results as $wisata) {
                    ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="single-wisata">
                            <div class="thumb">
                                <img src="admin/img/<?php echo $wisata['gambar']; ?>" alt="<?php echo $wisata['nama_wisata']; ?>" style="height: 200px; object-fit: cover;">
                            </div>
                            <div class="details">
                                <h4><?php echo $wisata['nama_wisata']; ?></h4>
                                <p><?php echo $wisata['alamat']; ?></p>
                                <a href="detail.php?id_wisata=<?php echo $wisata['id_wisata']; ?>" class="primary-btn text-uppercase" style="font-weight: bold;">Lihat Detail</a>                                </div>
                            </div>
                    </div>
                    <?php
                        }
                    } else {
                    ?>
                    <div class="col-12 text-center">
                        <p>Tidak ada data wisata yang tersedia.</p>
                    </div>
                    <?php
                    }
                    ?>
                </div>
            </div>

        </section>
</section>
<!-- End of Section -->

<!-- Swiper JS -->
<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

<!-- Initialize Swiper -->
<script>
  var swiper = new Swiper('.swiper-container', {
    slidesPerView: 4,
    spaceBetween: 30,
    navigation: {
      nextEl: '.swiper-button-next',
      prevEl: '.swiper-button-prev',
    },
  });
</script>

<!-- End of Section -->
<!-- Bagian Komentar -->
<section class="comment-section">
  <div class="container">
    <h3><strong>Tambah Komentar</strong></h3>
    <form action="proses_komentar.php" method="POST">
      <div class="form-group">
        <label for="nama_pengguna">Nama Pengguna</label>
        <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna" required>
      </div>
      <div class="form-group">
        <label for="isi_komentar">Komentar</label>
        <textarea class="form-control" id="isi_komentar" name="isi_komentar" rows="3" required></textarea>
      </div>
      <input type="hidden" name="id_wisata" value="<?php echo $id_wisata; ?>">
      <button type="submit" class="btn btn-primary">Kirim Komentar</button>
    </form>
  </div>
</section>


<section class="display-comments">
  <div class="container">
    <h3 class="mb-4" style="font-size: 25px; font-weight: bold;">Komentar Pengunjung</h3>
    <?php
    // Retrieve and display comments
    $query_komentar = "SELECT * FROM komentar WHERE id_wisata = '$id_wisata' ORDER BY tanggal_komentar DESC";
    $result = mysqli_query($koneksi, $query_komentar);
    if (mysqli_num_rows($result) > 0) {
      while ($komentar = mysqli_fetch_assoc($result)) {
        echo "<div class='comment-card'>
                <div class='avatar'>
                    <img src='https://ui-avatars.com/api/?name=" . urlencode($komentar['nama_pengguna']) . "' alt='avatar' class='rounded-circle' width='40'>
                </div>
                <div class='comment-body'>
                    <div class='comment-header'>
                        <span class='username'>" . $komentar['nama_pengguna'] . "</span>
                        <span class='comment-date text-muted'><small>" . date('d F Y H:i', strtotime($komentar['tanggal_komentar'])) . "</small></span>
                    </div>
                    <p class='comment-text'>" . nl2br($komentar['isi_komentar']) . "</p>
                </div>
              </div>";
      }
    } else {
      echo "<p>Belum Ada Komentar.</p>";
    }
    ?>
  </div>
</section>



<!-- Map Initialization -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Inisialisasi lokasi awal
    const lat = <?php echo $lat; ?>;
    const lng = <?php echo $long; ?>;

    const map = L.map('map').setView([lat, lng], 13);

    // Tambahkan tile dari OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    // Tambahkan marker ke lokasi wisata
    const marker = L.marker([lat, lng], {
        icon: L.icon({
            iconUrl: 'img/markermap.png',
            iconSize: [50, 50] // Sesuaikan ukuran marker
        })
    }).addTo(map);

    // Tambahkan popup ke marker
    const popupContent = `
        <div>
            <h3><?php echo $nama_wisata; ?></h3>
            <p><?php echo $alamat; ?></p>
        </div>
    `;
    marker.bindPopup(popupContent).openPopup();
});
</script>


<?php include "footer.php"; ?>
