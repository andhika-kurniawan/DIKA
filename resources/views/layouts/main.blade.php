<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    
  </head>
  <body>
   <!-- navbar start -->
 <nav class="navbar">
    <!-- logo container -->
    <div class="logo-container">
        <img src="jpg/logo.jpg" alt="Dimsum Tara Logo">
        <a href="#" class="navbar-logo">Dimsum<span>Tara.</span></a>
    </div>

    <div class="navbar-nav">
        <a href="#home">Home</a>
        <a href="#about">Tentang Kami</a>
        <a href="#menu">Menu</a>
        <a href="#contact">Kontak</a>
    </div>

    <div class="navbar-extra">
        <a href="#" id="search"> <i data-feather="search"></i></a>
        <a href="#" id="shopping-cart"> <i data-feather="shopping-cart"></i></a>
        <a href="#" id="hamburger-menu"> <i data-feather="menu"></i></a>
    </div>

 </nav>
<!-- navbar end -->


      

      <div class="container mt-4">
        @yield('container') 
      </div>

      <div class="footer">
        <div class="container">
            <div class="info">
                <h3>Informasi</h3>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Menu</a></li>
                    <li><a href="#">kontak</a></li>
                </ul>
            </div>
            <div class="products">
                <h3>Produk</h3>
                <ul>
                    <li><a href="#">Dimsum Kukus</a></li>
                    <li><a href="#">Dimsum Goreng</a></li>
                    <li><a href="#">Yumm Bento</a></li>
                </ul>
            </div>
            <div class="follow-us">
                <h3>Follow Kami</h3>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="location">
                <h3>Lokasi</h3>
                <p><i class="fas fa-map-marker-alt"></i> Gg. Irit No.4, Pasirlayung, Kec. Cibeunying Kidul, Kota Bandung</p>
                <p><i class="fas fa-map-marker-alt"></i> Jalan Melati 4, Jl. Ampera Raya No.5-6, Kota Jakarta Selatan.</p>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        Copyright © 2024 Yumm Dimsum
    </div>
    
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  </body>
</html>