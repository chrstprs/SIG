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
    
    <!-- Meta Tags -->
    <meta http-equiv="content-language" content="en-US">
    <meta name="title" content="Home - Visit Sri Lanka">
    <meta name="description" content="Sri Lanka is an island nation located in the Indian Ocean, just off the southeastern coast of India.">
    <meta name="keywords" content="">
    
    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://visitsrilanka.live">
    <meta property="og:title" content="Home - Visit Sri Lanka">
    <meta property="og:description" content="Sri Lanka is an island nation located in the Indian Ocean, just off the southeastern coast of India.">
    <meta property="og:image" content="/images/preview.jpg">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://visitsrilanka.live">
    <meta property="twitter:title" content="Home - Visit Sri Lanka">
    <meta property="twitter:description" content="Sri Lanka is an island nation located in the Indian Ocean, just off the southeastern coast of India.">
    <meta property="twitter:image" content="/images/preview.jpg">
    
    <!-- Title -->
    <title>SIG BENGKULU</title>

    <!-- Tab Logo -->
    <link rel="icon" type="image/x-icon" href="admin/img/bengkulu.png">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />

    <!-- Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="Visit-Srilanka-Web-Main/css/style.css">

    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.js"></script>
    
    <!-- Custom Styles for Active Header -->
    <style>
       /* CSS for active header */
        .header.active {
            background: #fff !important; /* Change the background color to white */
            color: #000; /* Ensure the text color remains visible (black) */
            -webkit-box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); /* Soft shadow for Webkit browsers */
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); /* Soft shadow for all browsers */
            transition: background 0.3s ease, box-shadow 0.3s ease; /* Smooth transition effect */
        }

        /* Ensuring the navigation links inside the header also appear correctly when active */
        .header.active a {
            color: #000; /* Change the link color to black when header is active */
        }

        /* Optional: If you want to make the header's active state visible only when it scrolls */
        .header.active.sticky {
            position: fixed; /* Fix the header at the top */
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000; /* Ensure it's above other content */
        }

        #map {
            position: sticky;
            top: 0;
            bottom: 0;
            width: 100%;
            height: 500px;
        }

     
        .search-form {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .search-form.active {
            display: block;
        }
    </style>

    <!-- CSS for other styles -->
     <link rel="stylesheet" href="Visit-Srilanka-Web-main/css/style.css"
    <link rel="stylesheet" href="travelista-master/css/linearicons.css">
    <link rel="stylesheet" href="travelista-master/css/bootstrap.css">
    <link rel="stylesheet" href="travelista-master/css/magnific-popup.css">
    <link rel="stylesheet" href="travelista-master/css/jquery-ui.css">
    <link rel="stylesheet" href="travelista-master/css/nice-select.css">
    <link rel="stylesheet" href="travelista-master/css/animate.min.css">
    <link rel="stylesheet" href="travelista-master/css/owl.carousel.css">
    <script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="Visit-Srilanka-Web-main/js/script.js"></script>
</head>
<body>
    <div id="top"></div>

    <!-- Header Section -->
    <header class="header">
    <a href="#" class="logo">
        <img src="admin/img/bengkulu.png" alt="" style="width: 40px; height: 40px; margin-right: 10px;">
        SIG Bengkulu
    </a>

        <nav class="navbar">
            <div id="nav-close" class="fas fa-times"></div>
            <a href="index.php">home</a>
            <a href="about.php">about</a>
            <a href="data_wisata.php">Data Wisata</a>
            <a href="artikel.php">artikel</a>
            
        </nav>

        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="search-btn" class="fas fa-search"></div>
        </div>
    </header>

    <!-- Search Form -->
    <div class="search-form">
        <div id="close-search" class="fas fa-times"></div>
        <form action="search.php" method="GET">
            <input type="search" name="search_query" placeholder="Search here..." id="search-box">
            <label for="search-box" class="fas fa-search"></label>
        </form>
    </div>

    
    <!-- JavaScript for header scroll effect -->
    <script>
        // JavaScript to toggle "active" class on header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 50) { // When the page scrolls down 50px
                header.classList.add('active');
            } else {
                header.classList.remove('active');
            }
        });
    </script>

    <script>
    // Mengatur menu toggle
    const menuBtn = document.getElementById('menu-btn');
    const navBar = document.querySelector('.navbar');
    const navClose = document.getElementById('nav-close');

    // Fungsi untuk membuka navbar
    menuBtn.addEventListener('click', () => {
        navBar.classList.toggle('active'); // Tambahkan atau hapus class "active"
    });

    // Fungsi untuk menutup navbar
    navClose.addEventListener('click', () => {
        navBar.classList.remove('active'); // Hapus class "active"
    });

    // Menghapus navbar ketika ukuran layar diperbesar (opsional)
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) { // Ganti dengan breakpoint sesuai kebutuhan
            navBar.classList.remove('active');
        }
    });
</script>

    <script>
        const searchBtn = document.getElementById('search-btn');
        const searchForm = document.querySelector('.search-form');
        const closeSearch = document.getElementById('close-search');

        searchBtn.addEventListener('click', () => {
            searchForm.classList.add('active'); // Tampilkan form pencarian
        });

        closeSearch.addEventListener('click', () => {
            searchForm.classList.remove('active'); // Sembunyikan form pencarian
        });
    </script>


</body>
</html>
