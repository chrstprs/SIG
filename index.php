<?php include "header1.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-S79Y2FRX1H"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-S79Y2FRX1H');
    </script>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Meta Tags Start -->
    <meta http-equiv='content-language' content='en-US'>
    <meta name="title" content="Peta Lokasi Wisata - Visit Bengkulu">
    <meta name="description" content="Explore the tourist map and favorite destinations in Bengkulu.">
    <meta name="keywords" content="Bengkulu, tourism, map, favorite places">
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://visitsrilanka.live/index.php">
    <meta property="og:title" content="Peta Lokasi Wisata - Visit Bengkulu">
    <meta property="og:description" content="Explore the tourist map and favorite destinations in Bengkulu.">
    <meta property="og:image" content="/images/preview.webp">

    <title>Peta Lokasi Wisata</title>

    <!-- tab logo -->
    <link rel="icon" type="image/x-icon" href="/images/tablogo.png">

    <!-- font awesome cdn link  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- bootstrap CSS file link -->
    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <!-- custom css file link  -->
    <link rel="stylesheet" href="Visit-Srilanka-Web-main/css/allstyle.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

    <!-- Swiper JS -->
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>

    <link rel="stylesheet" href="css/index.css">

</head>
<body>
        <!-- search form  -->

    <div class="search-form">

    <div id="close-search" class="fas fa-times"></div>

    <form action="">
        <input type="search" name="" placeholder="search here..." id="search-box">
        <label for="search-box" class="fas fa-search"></label>
    </form>
    </div>
    <div id="top"></div>

    <!-- Start banner Area -->
    <section class="home" id="home">
        <div class="swiper home-slider">
            <div class="swiper-wrapper">
                <!-- Banner Slides -->
                <div class="swiper-slide slide">
                    <div class="box second" style="background: linear-gradient(45deg, rgba(0, 0, 0, 0.615), rgba(255, 255, 0, 0)), url(Visit-Srilanka-Web-Main/images/sigiriya12.webp) center/cover no-repeat;">
                        <div class="content">
                            <span style="color:white;">SIG PROVINSI</span>
                            <h3>Bengkulu</h3>
                            <p style="color:white;">Sistem informasi ini merupakan aplikasi pemetaan geografis
                                <br>tempat wisata di wilayah Bengkulu. Aplikasi ini memuat informasi 
                                <br>dan lokasi dari tempat wisata di Bengkulu.
                            </p>
                            <a href="#" class="hbtn">Get Started</a>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="box second" style="background: linear-gradient(45deg, rgba(0, 0, 0, 0.615), rgba(255, 255, 0, 0)), url(Visit-Srilanka-Web-Main/images/9arch2.jpg) center/cover no-repeat;">
                        <div class="content">
                            <span style="color:white;">SIG PROVINSI</span>
                            <h3>Bengkulu</h3>
                            <p style="color:white;">Sistem informasi ini merupakan aplikasi pemetaan geografis
                                <br>tempat wisata di wilayah Bengkulu. Aplikasi ini memuat informasi 
                                <br>dan lokasi dari tempat wisata di Bengkulu.
                            </p>
                            <a href="#" class="hbtn">Get Started</a>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide slide">
                    <div class="box second" style="background: linear-gradient(45deg, rgba(0, 0, 0, 0.615), rgba(255, 255, 0, 0)), url(Visit-Srilanka-Web-Main/images/beach.jpg) center/cover no-repeat;">
                        <div class="content">
                            <span style="color:white;">SIG PROVINSI</span>
                            <h3>Bengkulu</h3>
                            <p style="color:white;">Sistem informasi ini merupakan aplikasi pemetaan geografis
                                <br>tempat wisata di wilayah Bengkulu. Aplikasi ini memuat informasi 
                                <br>dan lokasi dari tempat wisata di Bengkulu.
                            </p>
                            <a href="#" class="hbtn">Get Started</a>
                        </div>
                    </div>
                </div>
                <!-- Additional slides can be added here -->
            </div>

        </div>
        <div class="swiper-pagination"></div>

    </section>
    <!-- End banner Area -->

    <main id="main">
        <!-- Start about-info Area -->
        <section class="price-area section-gap">
            <section id="peta_wisata" class="about-info-area section-gap">
                <div class="container">
                    <div class="title text-center">
                        <h1 class="mb-10" style="background-color: white;">Peta Lokasi Wisata</h1>
                        <br>
                    </div>

                    <div class="row">
                        <!-- Map Section: 8 columns wide -->
                        <div class="col-lg-8 col-md-12 mb-4">
                            <div id="map" style="height: 450px;"></div>

                            <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
                            <script>
                                // Initialize the map and set view to a default location
                                var map = L.map('map').setView([-3.9030008, 102.3067188], 15);

                                // Add OpenStreetMap tile layer
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                                }).addTo(map);

                                // Data from the server
                                var officeLocations = [
                                    <?php
                                    $data = file_get_contents('http://localhost/ppl/pplsig/ambildata.php');
                                    if (json_decode($data, true)) {
                                        $obj = json_decode($data);
                                        foreach ($obj->results as $item) {
                                    ?>[<?php echo $item->latitude ?>, <?php echo $item->longitude ?>, '<?php echo $item->nama_wisata ?>', '<?php echo $item->alamat ?>', '<?php echo $item->id_wisata ?>'],
                                    <?php
                                        }
                                    }
                                    ?>
                                ];

                                // Add markers to the map
                                officeLocations.forEach(function(location) {
                                    var marker = L.marker([location[0], location[1]]).addTo(map)
                                        .bindPopup("<strong>" + location[2] + "</strong><br>" + location[3] + "<br><a href='detail.php?id_wisata=" + location[4] + "'>Info Detail</a>");
                                });
                            </script>
                        </div>

                        <!-- Content Section: 4 columns wide -->
                        <div class="col-lg-4 col-md-12 mb-4">
                            <div class="content">
                                <h3>Explore Bengkulu</h3>
                                <p style="text-align: justify; font-size: 16px;">
                                    Temukan keindahan menakjubkan Bengkulu melalui peta interaktif ini. Dari situs sejarah hingga keajaiban alam, Bengkulu menawarkan beragam pengalaman yang kaya untuk setiap pelancong.
                                </p>
                                <p style="text-align: justify; font-size: 16px;">
                                    Apakah Anda seorang pencari petualangan atau ingin meresapi budaya, peta ini akan memandu Anda ke destinasi terbaik di daerah ini.
                                </p>
                                <a href="data_wisata.php" class="btn btn-primary btn-block text-uppercase font-weight-bold">Explore More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </section>

        <!-- kategori -->
        <section class="category adventure" id="adventure">
            <h1 class="heading"><strong>Kategori Wisata</strong></h1>
            <div class="box-container">
                <!-- Kategori Sejarah -->
                <div class="box">
                    <img src="admin/img/BTG.jpeg" alt="">
                    <h3>Sejarah</h3>
                    <p>Temukan kisah menarik dan warisan budaya dari berbagai tempat bersejarah di Provinsi Bengkulu yang sarat akan nilai perjuangan...</p>
                    <!-- Tombol Read More dengan parameter kategori -->
                    <a href="data_wisata.php?kategori=sejarah" class="btn">read more</a>
                </div>

                <!-- Kategori Alam -->
                <div class="box">
                    <img src="admin/img/bkt.jpg" alt="">
                    <h3>Alam</h3>
                    <p>Jelajahi keindahan alam Bengkulu yang memukau dengan panorama menakjubkan, dari pantai hingga pegunungan yang memikat hati...</p>
                    <a href="data_wisata.php?kategori=alam" class="btn">read more</a>
                </div>

                <!-- Kategori Buatan -->
                <div class="box">
                    <img src="admin/img/whn.jpg" alt="">
                    <h3>Buatan</h3>
                    <p>Kunjungi keajaiban buatan manusia yang inovatif di Bengkulu dan nikmati berbagai pengalaman rekreasi unik yang mengesankan...</p>
                    <a href="data_wisata.php?kategori=buatan" class="btn">read more</a>
                </div>

                <!-- Kategori Religi -->
                <div class="box">
                    <img src="admin/img/grj.jpg" alt="">
                    <h3>Religi</h3>
                    <p>Mulailah perjalanan spiritual Anda dengan mengunjungi situs-situs religi di Bengkulu yang sarat akan makna dan inspirasi...</p>
                    <a href="data_wisata.php?kategori=religi" class="btn">read more</a>
                </div>
            </div>
        </section>

        <!-- Section: Wisata Terfavorit -->
        <section id="wisata_terfavorit" class="section-gap">
            <div class="container">
                <div class="title text-center">
                    <h1 class="mb-10" style="background-color: white;">Destinasi Wisata</h1>
                </div>
                <div class="swiper wisata-slider">
                    <div class="swiper-wrapper">
                        <?php
                        $data = file_get_contents('http://localhost/ppl/pplsig/ambildata.php');
                        $results = json_decode($data, true)['results'] ?? [];
                        $results = array_slice($results, 0, 18); // Batasi ke 3 tempat wisata

                        if (!empty($results)) {
                            foreach ($results as $wisata) {
                        ?>
                        <div class="swiper-slide">
                            <div class="single-wisata">
                                <div class="thumb">
                                    <img src="admin/img/<?php echo $wisata['gambar']; ?>" alt="<?php echo $wisata['nama_wisata']; ?>" style="height: 200px; object-fit: cover;">
                                </div>
                                <div class="details">
                                    <h4><?php echo $wisata['nama_wisata']; ?></h4>
                                    <p><?php echo $wisata['alamat']; ?></p>
                                    <a href="detail.php?id_wisata=<?php echo $wisata['id_wisata']; ?>" class="primary-btn text-uppercase" style="font-weight: bold;">Lihat Detail</a>
                                </div>
                            </div>
                        </div>
                        <?php
                            }
                        } else {
                        ?>
                        <div class="swiper-slide text-center">
                            <p>Tidak ada data wisata yang tersedia.</p>
                        </div>
                        <?php
                        }
                        ?>
                    </div>

                    <!-- Swiper Buttons -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                </div>
            </div>
</section>

    <!-- End of Section -->
     
<!-- Section: Our Daily Posts -->
<section id="daily_posts" class="section-gap">
    <div class="container">
        <div class="title text-center">
            <h1 class="mb-10" style="background-color: white;">Artikel Populer</h1>
        </div>
        <div class="row">
            <?php
            // Pastikan koneksi database di-include
            include "koneksi.php"; // Koneksi ke database

            // Query untuk artikel populer
            $query_populer = "SELECT * FROM artikel WHERE jenis_artikel = 'Artikel populer' ORDER BY tanggal_publikasi DESC LIMIT 3";
            $result_populer = mysqli_query($koneksi, $query_populer);

            // Check if there are any popular articles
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
                        <p class="text-center"><i class="fas fa-user"></i> Admin</p>
                        <a href="<?php echo $row_populer['link_terkait']; ?>" class="primary-btn text-uppercase" style="font-weight: bold;" target="_blank">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
            ?>
            <div class="col-12 text-center">
                <p>Tidak ada artikel populer yang tersedia.</p>
            </div>
            <?php
            }
            ?>
        </div>
    </div>
</section>
<!-- End of Our Daily Posts Section -->

    </main>

<a href="#top" class="to-top">
  <i class="fas fa-chevron-up"></i>
</a>

<!-- custom js file link  -->
<script src="js/allscript.js"></script>

<script>
    // Swiper untuk Banner Area
    const bannerSwiper = new Swiper('.home-slider', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
    });

    // Swiper untuk Wisata Terfavorit
    const wisataSwiper = new Swiper('.wisata-slider', {
        loop: true, // Tetap berulang saat mencapai slide terakhir
        slidesPerView: 1, // Menampilkan satu slide per view secara default
        spaceBetween: 20, // Jarak antar slide
        navigation: {
            nextEl: '.swiper-button-next', // Tombol next
            prevEl: '.swiper-button-prev', // Tombol prev
        },

        breakpoints: {
            640: { slidesPerView: 1 },
            768: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        },
    });
</script>

<?php include "footer.php"; ?>
</body>
</html>