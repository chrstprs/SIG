<?php include "header1.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="About Us - Visit Sri Lanka">
    <meta name="description" content="Sri Lanka is an island nation located in the Indian Ocean, just off the southeastern coast of India.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://visitsrilanka.live/about.php">
    <meta property="og:title" content="About Us - Visit Sri Lanka">
    <meta property="og:description" content="Sri Lanka is an island nation located in the Indian Ocean, just off the southeastern coast of India.">
    <meta property="og:image" content="/images/preview.webp">
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://visitsrilanka.live/about.php">
    <meta property="twitter:title" content="About Us - Visit Sri Lanka">
    <meta property="twitter:description" content="Sri Lanka is an island nation located in the Indian Ocean, just off the southeastern coast of India.">
    <meta property="twitter:image" content="/images/preview.webp">

    <title>About Us</title>

    <link rel="icon" type="image/x-icon" href="/images/tablogo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="css/allstyle.css">

    <style>
        /* Add background color to the entire page */
        body {
            background-color: #eeeeee;
        }

        /* Banner Area with Background Image */
        .banner-area {
            background-image: url('Visit-Srilanka-Web-main/images/sigiriya12.webp');
            background-size: cover;
            background-position: center;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .banner-area::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1;
        }

        .banner-area > * {
            position: relative;
            z-index: 2;
        }

        .content-area .title h1 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .paragraph p {
            text-align: justify;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .section_title h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .section_description p {
            font-size: 18px;
            line-height: 1.6;
        }

        .to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #007bff;
            color: white;
            padding: 10px;
            border-radius: 50%;
            font-size: 20px;
        }

        /* Background color for Vision and Mission sections */
        .section.vision, .section.mission {
            background-color: #eee6b9;  /* Set background color */
            padding: 40px 0;
        }

        /* Optional: Adding some spacing between content and borders */
        .section_content {
            padding: 20px;
        }

            .paragraph p {
        text-align: justify !important; /* Forces text to align left */
        margin: 0; /* Optional: removes any default margin */
        }

        .section.national_law {
        margin-top: 60px; /* Tambahkan jarak antar section */
        }

        /* Background color for Vision section */
        .vision {
            background-color: #eee6b9; /* Warna latar khusus */
            padding: 40px;
            border-radius: 8px; /* Opsional: Tambahkan sudut melengkung */
        }

        /* Background color for Mission section */
        .mission {
            background-color: #eee6b9; /* Warna latar khusus */
            padding: 40px;
            border-radius: 8px; /* Opsional: Tambahkan sudut melengkung */
        }

        /* Styling for National Law list */
        .section_content ul {
            font-size: 14px; /* Perbesar ukuran font */
            line-height: 1.8; /* Tingkatkan jarak antar baris */
            margin-left: 20px; /* Opsional: Atur margin kiri */
        }

        .section_content ul li {
            margin-bottom: 10px; /* Tambahkan jarak antar item */
        }

        /* Styling for National Law specific list */
        .national-law-list {
            font-size: 18px;
            line-height: 1.8;
            margin-left: 20px;
        }

        .national-law-list li {
            margin-bottom: 10px;
        }

        /* Tambahkan gaya untuk elemen H1 */
        h1 {
            font-weight: bold; /* Membuat teks menjadi tebal */
            text-align: center; /* Menjadikan teks rata tengah */
        }

        .about-content p {
        text-align: center;  /* Menyelaraskan teks di tengah */
        margin-top: 10px;     /* Memberikan jarak atas */
        font-size: 18px;      /* Ukuran teks lebih besar */
        }


    </style>
</head>

<body>
    <div id="top"></div>

    <!-- Banner Area -->
    <div class="banner-area">
    <div class="overlay"></div>
    <div class="container">
        <div class="row d-flex align-items-center justify-content-center">
        <div class="about-content col-lg-12">
            <h1 class="text-white">About</h1>
            <p class="text-white link-nav">Halaman ini memuat informasi di website</p>
        </div>
        </div>
    </div>
    </div>
    

   <!-- Content Area -->
<div class="content-area">
    <!-- Who We Are Section -->
    <div class="who-we-are">
        <div class="title">
            <h1>Tentang Kami</h1>
        </div>
        <div class="paragraph">
        <p>Selamat datang di Sistem Informasi Geografis (SIG) Pariwisata Bengkulu! Platform ini hadir untuk memberikan akses yang mudah dan 
                akurat terhadap informasi geospasial mengenai objek wisata di Provinsi Bengkulu. Dengan memanfaatkan teknologi sistem informasi 
                geografis (GIS), kami menawarkan peta interaktif yang memungkinkan wisatawan untuk menjelajahi berbagai destinasi wisata yang 
                tersebar di seluruh wilayah Bengkulu, lengkap dengan informasi penting seperti lokasi, fasilitas, dan detail lainnya.<br>
            <br>SIG Pariwisata Bengkulu dirancang untuk mempermudah wisatawan, pemerintah, dan pengelola pariwisata dalam mengakses data mengenai 
                objek wisata. Selain itu, platform ini juga memungkinkan pengguna untuk melihat rute terbaik menuju objek wisata pilihan, serta
                menyediakan informasi terkini mengenai event atau kegiatan yang sedang berlangsung di daerah tersebut. Kami mengelompokkan objek 
                wisata berdasarkan kategori seperti alam, sejarah, budaya, dan kuliner, sehingga wisatawan dapat dengan mudah menemukan destinasi 
                yang sesuai dengan minat mereka.<br>
            <br>Bengkulu adalah provinsi yang kaya akan keindahan alam, situs bersejarah, dan warisan budaya yang mungkin belum banyak diketahui 
                oleh wisatawan. Melalui SIG Pariwisata Bengkulu, kami berkomitmen untuk membuka peluang lebih besar bagi sektor pariwisata, 
                memungkinkan masyarakat dan wisatawan untuk menjelajahi berbagai tempat menarik dengan lebih mudah. Kami percaya bahwa dengan 
                memanfaatkan teknologi yang ada, pariwisata di Bengkulu dapat berkembang lebih pesat dan berkelanjutan.</p>
    </div>

    <!-- Vision, Mission, and National Law Section -->
    <div class="section vision-mission-law mb-5">
        <div class="container">
           <!-- Vision -->
            <div class="row section_content vision mb-5">
                <div class="col-md-4 mb-5 mb-md-0">
                    <img src="admin/img/BTG.jpeg" alt="Vision Image" class="w-100 jumbotron_img object-fit-cover rounded">
                </div>
                <div class="col-md-8 d-flex flex-column justify-content-center px-md-4">
                    <h2>Visi</h2>
                    <p>“Menjadi Organisasi Pengelola Destinasi yang profesional dan menjadikan Bengkulu sebagai destinasi pariwisata berbasis budaya utama di dunia.”</p>
                    </div>
            </div>

            <!-- Mission -->
            <div class="row section_content mission mb-5">
                <div class="col-md-4 order-1 order-md-2 mb-5 mb-md-0">
                    <img src="admin/img/parr.jpg" alt="Mission Image" class="w-100 jumbotron_img object-fit-cover rounded">
                </div>
                <div class="col-md-8 d-flex flex-column justify-content-center px-md-4 order-2 order-md-1">
                    <h2>MisI</h2>
                    <p>“Untuk mempromosikan, mengembangkan, dan mengelola Bengkulu sebagai destinasi pariwisata berbasis budaya.”</p>
                    </div>
            </div>


            <!-- National Law -->
            <div class="row section_content">
                <div class="col-md-12">
                    <h2>FUNGSI MENURUT UNDANG-UNDANG PARIWISATA REPUBLIK INDONESIA:</h2>
                    <ul class="national-law-list">
                        <li>Menetapkan dan menegakkan Kode Etik Dewan Pariwisata Bengkulu;</li>
                        <li>Mendistribusikan aspirasi dan menjaga keharmonisan serta kepentingan anggota dalam partisipasi mereka dalam pengembangan pariwisata;</li>
                        <li>Mempererat hubungan dan kerja sama antara industri pariwisata Indonesia dan industri pariwisata luar negeri untuk pengembangan pariwisata;</li>
                        <li>Mencegah persaingan bisnis yang tidak sehat di sektor pariwisata;</li>
                        <li>Mengorganisir pusat informasi bisnis dan menyebarluaskan kebijakan pemerintah di sektor pariwisata.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Scroll to Top Button -->
    <a href="#top" class="to-top">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script src="js/allscript.js"></script>
</body>
</html>

<?php include "footer.php"; ?>