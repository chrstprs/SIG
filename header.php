<!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
	<!-- Mobile Specific Meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Favicon-->
	<link rel="shortcut icon" href="img/fav.png">
	<!-- Author Meta -->
	<meta name="author" content="colorlib">
	<!-- Meta Description -->
	<meta name="description" content="">
	<!-- Meta Keyword -->
	<meta name="keywords" content="">
	<!-- meta character set -->
	<meta charset="UTF-8">
	<!-- Site Title -->
	<title>SIG WISATA</title>

	<link rel="icon" href="admin/img/bengkulu.png">

	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.js"></script>

	<!-- Include Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

	<style>
		#map {
			position: sticky;
			top: 0;
			bottom: 0;
			width: 100%;
			height: 500px;
		}
		/* Custom styles for search form */
		.search-bar {
			display: flex;
			align-items: center;
			border: 1px solid #ccc;
			border-radius: 5px;
			padding: 5px;
			width: 300px;
		}
		.search-bar input {
			border: none;
			outline: none;
			padding: 5px;
			width: 80%;
		}
		.search-bar button {
			background-color: transparent;
			color: #333;
			border: none;
			cursor: pointer;
		}
		.search-bar button i {
			font-size: 20px;
		}
	</style>
	<!--
			CSS
			============================================= -->
	<link href="assets/css/style.css" rel="stylesheet">
	<link rel="stylesheet" href="travelista-master/css/linearicons.css">
	<link rel="stylesheet" href="travelista-master/css/font-awesome.min.css">
	<link rel="stylesheet" href="travelista-master/css/bootstrap.css">
	<link rel="stylesheet" href="travelista-master/css/magnific-popup.css">
	<link rel="stylesheet" href="travelista-master/css/jquery-ui.css">
	<link rel="stylesheet" href="travelista-master/css/nice-select.css">
	<link rel="stylesheet" href="travelista-master/css/animate.min.css">
	<link rel="stylesheet" href="travelista-master/css/owl.carousel.css">
	<link rel="stylesheet" href="travelista-master/css/main.css">
	<script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
</head>

<body>
	<header id="header">
		<div class="header-top">
			<div class="container">
				<div class="row align-items-center">
				</div>
			</div>
		</div>
		<div class="container main-menu">
			<div class="row align-items-center justify-content-between d-flex">
				<div id="logo">
					<a href="index.php"><img src="admin/img/bengkulu.png" width="50px" height="50px" alt="" title="" /></a>
				</div>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbarNav"></div>
				<ul class="nav-menu">
					<li><a href="index.php">Home</a></li>
					<li><a href="data_wisata.php">Data Wisata</a></li>
					<li><a href="artikel.php">Artikel</a></li>
					<li><a href="admin/login.php">Login</a></li>
				</ul>

				<!-- Search Form -->
				<div class="search-bar">
					<form action="search_results.php" method="get"><!DOCTYPE html>
<html lang="zxx" class="no-js">

<head>
	<!-- Mobile Specific Meta -->
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Favicon-->
	<link rel="shortcut icon" href="img/fav.png">
	<!-- Author Meta -->
	<meta name="author" content="colorlib">
	<!-- Meta Description -->
	<meta name="description" content="">
	<!-- Meta Keyword -->
	<meta name="keywords" content="">
	<!-- meta character set -->
	<meta charset="UTF-8">
	<!-- Site Title -->
	<title>SIG WISATA</title>

	<link rel="icon" href="admin/img/bengkulu.png">

	<link href="https://fonts.googleapis.com/css?family=Poppins:100,200,400,300,500,600,700" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.7.1/leaflet.js"></script>

	<!-- Include Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

	<style>
		#map {
			position: sticky;
			top: 0;
			bottom: 0;
			width: 100%;
			height: 500px;
		}
		/* Custom styles for search form */
		.search-bar {
			display: flex;
			align-items: center;
			border: 1px solid #ccc;
			border-radius: 5px;
			padding: 5px;
			width: 300px;
		}
		.search-bar input {
			border: none;
			outline: none;
			padding: 5px;
			width: 80%;
		}
		.search-bar button {
			background-color: transparent;
			color: #333;
			border: none;
			cursor: pointer;
		}
		.search-bar button i {
			font-size: 20px;
		}
	</style>
	<!--
			CSS
			============================================= -->
	<link href="assets/css/style.css" rel="stylesheet">
	<link rel="stylesheet" href="travelista-master/css/linearicons.css">
	<link rel="stylesheet" href="travelista-master/css/font-awesome.min.css">
	<link rel="stylesheet" href="travelista-master/css/bootstrap.css">
	<link rel="stylesheet" href="travelista-master/css/magnific-popup.css">
	<link rel="stylesheet" href="travelista-master/css/jquery-ui.css">
	<link rel="stylesheet" href="travelista-master/css/nice-select.css">
	<link rel="stylesheet" href="travelista-master/css/animate.min.css">
	<link rel="stylesheet" href="travelista-master/css/owl.carousel.css">
	<link rel="stylesheet" href="travelista-master/css/main.css">
	<script src="//ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
</head>

<body>
	<header id="header">
		<div class="header-top">
			<div class="container">
				<div class="row align-items-center">
				</div>
			</div>
		</div>
		<div class="container main-menu">
			<div class="row align-items-center justify-content-between d-flex">
				<div id="logo">
					<a href="index.php"><img src="admin/img/bengkulu.png" width="50px" height="50px" alt="" title="" /></a>
				</div>
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse" id="navbarNav"></div>
				<ul class="nav-menu">
					<li><a href="index.php">Home</a></li>
					<li><a href="data_wisata.php">Data Wisata</a></li>
					<li><a href="artikel.php">Artikel</a></li>
					<li><a href="admin/login.php">Login</a></li>
				</ul>

				<!-- Search Form -->
				 <div class="search-bar">
                    <form action="search_results.php" method="get">
                        <input type="text" name="search" placeholder="Cari tempat wisata..." required>
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>

			</div>
		</div>
	</header><!-- #header -->
</body>

</html>

						<button type="submit"><i class="fas fa-search"></i></button>
					</form>
				</div>

			</div>
		</div>
	</header><!-- #header -->
</body>

</html>
