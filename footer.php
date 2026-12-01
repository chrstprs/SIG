<!-- start footer Area -->		
<footer class="footer-area section-gap">
    <div class="container">

        <div class="row">
        
            <!-- Quick Links -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h3>Quick Links</h3>
                <a href="index.php">Home</a>
                <a href="about.php">About </a>
                <a href="data_wisata.php">Data Wisata</a>
                <a href="artikel.php">Artikel</a>
            </div>

            <!-- Extra Links -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h3>Extra Links</h3>
                <a href="#">My Account</a>
                <a href="#">My Wishlist</a>
                <a href="#">Ask Questions</a>
                <a href="#">Terms of Use</a>
                <a href="#">Privacy Policy</a>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h3>Contact Info</h3>
                <a href="#"> <i class="fas fa-phone"></i> +628-3803-8547-1 </a>
                <a href="#"> <i class="fas fa-envelope"></i> sigbengkulu@gmail.com </a>
                <a href="#"> <i class="fas fa-map"></i> Bengkulu, Indonesia</a>
            </div>

            <!-- Follow Us -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h3>Follow Us</h3>
                <a href="https://www.facebook.com/" target="_blank"> <i class="fab fa-facebook-f"></i> Facebook </a>
                <a href="#" target="_blank"> <i class="fab fa-twitter"></i> Twitter </a>
                <a href="https://www.instagram.com/?hl=id" target="_blank"> <i class="fab fa-instagram"></i> Instagram </a>
                <a href="#" target="_blank"> <i class="fab fa-linkedin"></i> Linkedin </a>
                <a href="#" target="_blank"><i class="fa fa-pinterest"></i> Pinterest </a>
            </div>
        </div>

    </div>
</footer>
<!-- End footer Area -->	

<script src="travelista-master/js/vendor/jquery-2.2.4.min.js"></script>
<script src="travelista-master/js/popper.min.js"></script>
<script src="travelista-master/js/vendor/bootstrap.min.js"></script>			
<script src="travelista-master/js/jquery-ui.js"></script>					
<script src="travelista-master/js/easing.min.js"></script>			
<script src="travelista-master/js/hoverIntent.js"></script>
<script src="travelista-master/js/superfish.min.js"></script>	
<script src="travelista-master/js/jquery.ajaxchimp.min.js"></script>
<script src="travelista-master/js/jquery.magnific-popup.min.js"></script>						
<script src="travelista-master/js/jquery.nice-select.min.js"></script>					
<script src="travelista-master/js/owl.carousel.min.js"></script>							
<script src="travelista-master/js/mail-script.js"></script>	
<script src="travelista-master/js/main.js"></script>	

<!-- Vendor JS Files -->
<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/waypoints/jquery.waypoints.min.js"></script>
<script src="assets/vendor/counterup/counterup.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/venobox/venobox.min.js"></script>
<script src="assets/vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="assets/vendor/aos/aos.js"></script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/bootstrap-hover-dropdown.js"></script>
<script src="js/script.js"></script>
<script src="js/jquery.dataTables.min.js"></script>
<script src="js/datatable-bootstrap.js"></script>

<style>
/* Footer Background dengan Gambar dan Efek Gelap */
.footer-area {
    position: relative; /* Agar overlay dapat ditambahkan */
    background-image: url('Visit-Srilanka-Web-main/images/ftr2.jpg'); /* Ganti dengan path gambar Anda */
    background-size: cover; /* Agar gambar menutupi seluruh area footer */
    background-position: center; /* Agar gambar berada di tengah */
    color: #fff;
    padding: 40px 0;
}

/* Overlay Gelap */
.footer-area::before {
    content: ''; /* Membuat elemen kosong */
    position: absolute; /* Agar overlay berada di atas gambar */
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Efek gelap dengan transparansi */
    z-index: 1; /* Agar overlay berada di atas gambar */
}

/* Memastikan konten tetap terlihat di atas overlay */
.footer-area .container {
    position: relative; /* Agar konten berada di atas overlay */
    z-index: 2;
}

/* Gaya lainnya tetap sama seperti sebelumnya */
.footer-area h3 {
    font-size: 18px;
    margin-bottom: 15px;
    font-weight: bold;
    color: #fff;
}

.footer-area a {
    display: block;
    color: #bbb;
    font-size: 14px;
    margin-bottom: 8px;
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-area a:hover {
    color: #50b3a2;
}

.footer-area .container {
    max-width: 1200px;
    margin: 0 auto;
}

.footer-area .row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}

.footer-area .col-lg-3 {
    width: 22%;
    margin-bottom: 30px;
}

.footer-area .col-md-6 {
    width: 48%;
}

/* Responsiveness */
@media (max-width: 768px) {
    .footer-area .col-lg-3 {
        width: 48%;
    }
}

@media (max-width: 576px) {
    .footer-area .col-lg-3 {
        width: 100%;
        text-align: center;
    }
}


</style>
</body>
</html>
