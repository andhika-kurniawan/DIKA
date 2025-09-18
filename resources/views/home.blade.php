<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <!-- fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Poppins:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">
<!-- feather icons -->
<script src="https://unpkg.com/feather-icons"></script>
    <title>Document</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dimsum Tara</title>

<!-- fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Poppins:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">

<!-- feather icons -->
<script src="https://unpkg.com/feather-icons"></script>

<!-- my style -->
    
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
    
<!-- navbar start -->
 <nav class="navbar">
    <!-- logo container -->
    <div class="logo-container">
        <img src="gambar/logo dimsun.png" alt="Dimsum Tara Logo">
        <a href="#" class="navbar-logo">Dimsum<span>Tara.</span></a>
    </div>

    <div class="navbar-nav">  
        <a href="/home" class="nav-link" style="color: black;">Home</a>
        <a href="/about" class="nav-link">Tentang Kami</a>
        <a href="/produk" class="nav-link">Menu</a>
        <a href="/kontak" class="nav-link">Kontak</a>
    </div>

    <div class="navbar-extra">
        <a href="#" id="search"> <i data-feather="search"></i></a>
        <a href="#" id="shopping-cart"> <i data-feather="shopping-cart"></i></a>
        <a href="#" id="hamburger-menu"> <i data-feather="menu"></i></a>
    </div>

 </nav>
<!-- navbar end -->

<!-- hero section start -->
 <section class="hero" id="home">
    <main class="content">
        <h1>Dimsum <span>Tara</span></h1>
        <p>Pabrik & Supplier Dimsum Untuk Nusantara.</p>
        <a href="Https://wa.me/+6282113710006" class="cta">Daftar Reseller</a> <!--masukin link cta nya zull-->
    </main>
 </section>
<!-- hero section end -->

<!-- Content 2 !-->
<div class="container">
        <h1>Semua Produk dari Dimsum Tara sudah melewati</h1>
        <h2>Quality Control</h2>
    </div>
    <div class="cards">
    <div class="card">
            <i class="fas fa-undo-alt"></i>
            <h3>Garansi Return</h3>
            <p>Garansi return jika produk yang anda terima tidak sesuai</p>
        </div>
        <div class="card">
            <i class="fas fa-money-bill-wave"></i>
            <h3>Garansi 100% uang Kembali</h3>
            <p>Garansi 100% uang kembali jika produk yang anda terima tidak layak dikonsumsi</p>
        </div>
        <div class="card">
            <i class="fas fa-users"></i>
            <h3>Tim Berpengalaman</h3>
            <p>Tim professional dan berpengalaman yang menjamin kualitas produk</p>
        </div>
        <div class="card">
            <i class="fas fa-headset"></i>
            <h3>Customer Service Ramah</h3>
            <p>Pelayanan CS yang professional, ramah dan fast response.</p>
        </div>
        <div class="card">
            <i class="fas fa-shopping-cart"></i>
            <h3>Proses Order Mudah</h3>
            <p>Kami memberikan kemudahan sistem order untuk Anda dan akan dilayani oleh Customer Service dengan baik</p>
        </div>
        <div class="card">
            <i class="fas fa-award"></i>
            <h3>Produk Berkualitas</h3>
            <p>Kami menjamin kualitas produk kami dan memberikan pelayanan terbaik kepada pelanggan.</p>
        </div>
</div>

<!-- footer section start -->
<footer class="footer">
    <div class="footer-banner">
        <div class="brand-section">
            <img src="gambar/logo dimsun.png" alt="PDY Logo" class="pdy-logo">
            <div class="brand-text">
                <h2># PABRIK & SUPPLIER DIMSUM UNTUK<br>NUSANTARA</h2>
                <div class="partnership-info">
                    <span>Info Kemitraan:</span>
                    <a href="Https://wa.me/+6282113710006" class="whatsapp-button">
                        <i class="fab fa-whatsapp"></i> 0821 1371 0006
                    </a>
                </div>
            </div>
        </div>

        <div class="platforms-section">
            <div class="available-on">
                <h3>Hubungi Kami</h3>
                <div class="delivery-platforms">
                    <img src="gambar/wa icon.png" alt="Whaatsapp">
                    <img src="gambar/email icon.png" alt="Email">
                    <img src="gambar/ig icon.png" alt="Instagram">
                </div>
            </div>
            <div class="order-frozen">
                <h3>Kantor Pusat</h3>
                <div class="office-address">
                    <p><strong>Dimsum Tara Official</strong></p>
                    <p>Jl. Pd Cabe Raya No.5, Pd Cabe Udik, </p>
                    <p>Kec. Pamulang</p>
                    <p>Kota Tangerang Selatan, Banten 15418</p>
                </div>
            </div>
        </div>

        <div class="copyright-section">
            <p class="copyright">© PT.Amanah Wira Nusantara 2023. All Right Reserved.</p>
        </div>
    </div>
</footer>
<!-- footer section end -->
    
<!-- feather icons -->
    <script>
      feather.replace();
    </script>

    <!-- javascript -->
     <script src="js/script.js"></script>
</body>
</html>

