<?php include "header1.php"; ?>

<!-- custom css file link  -->
<link rel="stylesheet" href="Visit-Srilanka-Web-main/css/allstyle.css">


<style>
  /* CSS untuk memperbaiki grid */
  .single-wisata {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .single-wisata:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.3);
  }

  .single-wisata .thumb img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }

  .single-wisata .details {
    padding: 15px;
    text-align: center;
  }

  .single-wisata .details h4 {
    font-size: 18px;
    margin-bottom: 10px;
  }

/* Styling untuk tombol "Lihat Detail" */
.single-wisata .details .primary-btn {
    padding: 8px 15px; /* Ukuran padding lebih kecil */
    font-size: 14px; /* Ukuran teks lebih kecil */
    font-weight: bold; /* Membuat teks menjadi bold */
    border-radius: 15px; /* Radius sudut lebih kecil */
    background-color: #02673a;
    color: white;
    text-transform: uppercase;
    border: none;
    transition: all 0.3s;
    display: inline-block;
}

  .single-wisata .details .primary-btn:hover {
    background-color: #02673a;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    color: #fff;
    text-decoration: none;
  }

  /* CSS untuk pagination */
  .pagination .page-item {
    margin: 0 5px;
  }

  /* Styling untuk pagination */
.pagination .page-item .page-link {
    padding: 8px 15px;
    border-radius: 5px;
    transition: background-color 0.3s;
    color: #02673a; /* Warna teks pagination */
}

.pagination .page-item .page-link:hover {
    background-color: #02673a;
    color: #fff;
}

  /* CSS untuk banner */
  .about-banner {
    background-image: url('Visit-Srilanka-Web-main/images/sigiriya12.webp');
    background-size: cover;
    background-position: center;
    height: 300px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
  }

  .about-banner .overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1;
  }

  .about-banner .about-content {
    position: relative;
    z-index: 2;
    text-align: center;
  }

  /* Ukuran teks untuk Informasi Wisata */
  .title h1 {
    font-size: 36px; /* Ukuran teks lebih besar */
    color: #333;
    font-weight: bold;
    margin-bottom: 20px;
  }

   /* Styling untuk Filter Kategori */
.filter-kategori {
    background: #f8f9fa;
    padding: 20px 0;
    margin-bottom: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.filter-kategori .form-group {
    margin: 0;
}

.filter-kategori label {
    font-size: 16px;
    color: #333;
}

.filter-kategori .form-control {
    border: 1px solid #ddd;
    border-radius: 30px;
    padding: 20px 20px;  /* Meningkatkan padding agar lebih luas */
    font-size: 14px;  /* Memperbesar ukuran font */
    background: #fff;
    transition: all 0.3s ease;
    width: 100%;  /* Mengatur lebar menjadi 100% agar memenuhi ruang */
    max-width: 300px;  /* Menambahkan batasan lebar maksimal */
    margin-top: 10px; /* Memberikan jarak atas */
}

.filter-kategori .form-control:hover,
.filter-kategori .form-control:focus {
    border-color: #007bff;
    outline: none;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
}

.filter-kategori .btn-primary {
    padding: 10px 20px;
    border-radius: 25px;
    text-transform: uppercase;
    font-size: 14px;
    transition: background-color 0.3s ease;
}

.filter-kategori .btn-primary:hover {
    background-color: #0056b3;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.filter-kategori .form-group {
  display: flex;
  align-items: center; /* Menyelaraskan elemen secara vertikal */
  justify-content: center; /* Menyelaraskan elemen di tengah secara horizontal */
  gap: 10px; /* Memberikan jarak antar elemen */
}

.filter-kategori .form-control {
  width: auto; /* Lebar mengikuti isi */
  max-width: 150px; /* Lebar maksimal */
  flex: 1; /* Elemen dapat merentang jika diperlukan */
}

.filter-kategori .btn-primary {
  margin-left: 10px; /* Memberikan sedikit jarak kiri pada tombol */
  flex-shrink: 0; /* Tombol tidak akan mengecil */
}

.filter-kategori .form-control {
  text-align: center; /* Menyelaraskan teks secara horizontal */
  text-align-last: center; /* Menyelaraskan teks opsi yang dipilih di browser modern */
}

.about-banner:hover {
    background-position: center top;
    filter: brightness(1.1);
    transition: filter 0.3s ease, background-position 0.3s ease;
}

.single-wisata {
  border: 1px solid #e6e6e6;
  border-radius: 5px;
  overflow: hidden;
  box-shadow: 0px 2px 6px rgba(0, 0, 0, 0.1);
  background: #fff;
  transition: all 0.3s ease-in-out;
}

.single-wisata:hover {
  transform: translateY(-5px);
  box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
}

.single-wisata .details {
  padding: 15px;
}

.primary-btn {
  display: inline-block;
  padding: 8px 15px;
  background: #5cb85c;
  color: #fff;
  text-transform: uppercase;
  font-weight: bold;
  border-radius: 3px;
  text-decoration: none;
  transition: background 0.3s;
}

.primary-btn:hover {
  background: #4cae4c;
}


/* Tambahkan ukuran font pada <p> */
.about-content p {
  text-align: center;  /* Menyelaraskan teks di tengah */
  margin-top: 10px;     /* Memberikan jarak atas */
  font-size: 18px;      /* Ukuran teks lebih besar */
}

/* Menambahkan efek zoom pada gambar */
.single-wisata .thumb img {
    width: 100%;
    height: 200px; /* Tetap menjaga tinggi gambar yang sama */
    object-fit: cover; /* Memastikan gambar tidak terdistorsi */
    transition: transform 0.3s ease; /* Efek transisi zoom */
}

/* Efek zoom saat hover */
.single-wisata .thumb img:hover {
    transform: scale(1.1); /* Zoom in gambar dengan skala 1.1 */
}

</style>
<!-- Start banner Area -->
<section class="about-banner relative">
  <div class="overlay overlay-bg"></div>
  <div class="container">
    <div class="row d-flex align-items-center justify-content-center">
      <div class="about-content col-lg-12">
        <h1 class="text-white"><strong>Data Wisata</strong></h1>
        <p class="text-white link-nav">Halaman ini memuat informasi Wisata di Kota Bengkulu</p>
      </div>
    </div>
  </div>
</section>
<!-- End banner Area -->

<!-- Filter Kategori -->
<section class="filter-kategori section-gap">
  <div class="container text-center">
    <form method="GET" action="">
      <div class="form-group">
        <label for="kategori" class="text-uppercase font-weight-bold">Pilih Kategori Wisata:</label>
        <select name="kategori" id="kategori" class="form-control" style="display: inline-block; width: auto;">
          <option value="">Semua</option>
          <option value="alam" <?php echo isset($_GET['kategori']) && $_GET['kategori'] === 'alam' ? 'selected' : ''; ?>>Wisata Alam</option>
          <option value="buatan" <?php echo isset($_GET['kategori']) && $_GET['kategori'] === 'buatan' ? 'selected' : ''; ?>>Wisata Buatan</option>
          <option value="religi" <?php echo isset($_GET['kategori']) && $_GET['kategori'] === 'religi' ? 'selected' : ''; ?>>Wisata Religi</option>
          <option value="sejarah" <?php echo isset($_GET['kategori']) && $_GET['kategori'] === 'sejarah' ? 'selected' : ''; ?>>Wisata Sejarah</option>
        </select>
        <button type="submit" class="btn btn-primary ml-2">Tampilkan</button>
      </div>
    </form>
  </div>
</section>

<!-- Start about-info Area -->
<section id="about_info" class="section-gap">
  <div class="container">
    <div class="title text-center">
      <h1 class="mb-10 title" style="background-color: white; font-size: 36px; font-weight: bold;">Informasi Wisata</h1>
    </div>
    <div class="row">
      <?php
      // Ambil data kategori dari GET
      $kategori = $_GET['kategori'] ?? '';

      // Mengambil data dari ambildata.php
      $data = file_get_contents('http://localhost/ppl/pplsig/ambildata.php');
      $results_per_page = 9; // Jumlah data per halaman
      $page = $_GET["page"] ?? 1;
      $start_from = ($page - 1) * $results_per_page;

      if (json_decode($data, true)) {
        $obj = json_decode($data);

       // Filter data berdasarkan kategori
        if ($kategori !== '') {
          $obj->results = array_filter($obj->results, function ($item) use ($kategori) {
              return stripos($item->kategori, $kategori) !== false;
          });
        }
        
        $total_results = count($obj->results);
        $total_pages = ceil($total_results / $results_per_page);
        $data_page = array_slice($obj->results, $start_from, $results_per_page);

        foreach ($data_page as $item) {
      ?>
          <div class="col-lg-4 col-md-6 mb-4">
            <div class="single-wisata">
              <div class="thumb" style="height: 200px; overflow: hidden;">
                <img src="admin/img/<?php echo $item->gambar; ?>" alt="<?php echo $item->nama_wisata; ?>" style="height: 100%; width: 100%; object-fit: cover;">
              </div>
              <div class="details text-center" style="padding: 15px;">
                <h4 style="font-size: 18px; font-weight: bold;"><?php echo $item->nama_wisata; ?></h4>
                <p style="margin-bottom: 10px;"><?php echo $item->alamat; ?></p>
                <a href="detail.php?id_wisata=<?php echo $item->id_wisata; ?>" class="primary-btn text-uppercase" style="font-weight: bold;">Lihat Detail</a>
              </div>
            </div>
          </div>
      <?php
        }
      } else {
        echo "<div class='col-12 text-center'><p>Data tidak ada.</p></div>";
      }
      ?>
    </div>

    <!-- Pagination -->
    <div class="row">
      <div class="col-12 text-center">
        <nav>
          <ul class="pagination justify-content-center" style="font-size: 14px;">
            <?php
            for ($i = 1; $i <= $total_pages; $i++) {
              echo "<li class='page-item'><a class='page-link' href='?page=$i&kategori=$kategori'>$i</a></li>";
            }
            ?>
          </ul>
        </nav>
      </div>
    </div>
  </div>
</section>
<!-- End about-info Area -->

<?php include "footer.php"; ?>