<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&family=Poppins:ital,wght@0,100;0,300;0,400;0,700;1,700&display=swap" rel="stylesheet">
<!-- feather icons -->
<script src="https://unpkg.com/feather-icons"></script>
    <title>Document</title>
<!-- my style -->
    <link rel="stylesheet" href="css/home.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar">
    <!-- logo container -->
    <div class="logo-container">
        <img src="gambar/logo dimsun.png" alt="Dimsum Tara Logo">
        <a href="#" class="navbar-logo">Dimsum<span>Tara.</span></a>
    </div>

    <div class="navbar-nav">  
        <a href="/home" class="nav-link">Home</a>
        <a href="/about" class="nav-link">Tentang Kami</a>
        <a href="/produk" class="active" style="color: black;">Menu</a>
        <a href="/kontak" class="nav-link">Kontak</a>
    </div>


    <div class="navbar-extra">
        <a href="#" id="search"> <i data-feather="search"></i></a>
        <a href="#" id="shopping-cart"> <i data-feather="shopping-cart"></i></a>
        <a href="#" id="hamburger-menu"> <i data-feather="menu"></i></a>
    </div>
 </nav>

 <div class="menu" id="menu">
          <img src="gambar/break paper.png" class="menu1" width="1512">
    </div>
    <div class="content">
        <img src="gambar/dimsum content.png" class="menu-produk" alt="" width="1200px" height="700px">
    </div>


    @section('container')
    <div class="title">Our Products</div>
        <div class="container">
            <div class="card-container">
                @foreach ($produk as $item)
                <div class="card">
                    <img alt="" height="200" src="{{ asset('gambar/' . $item->gambar) }}" width="200"/>
                    <div class="card-content">
                        <div class="card-title">{{ $item->nama }}</div>
                        <div class="card-description">{{ $item->deskripsi }}</div>
                    </div>
                    <div class="card-price">Rp{{ number_format($item->harga, 0, ',', '.') }}</div>
                </div>
                @endforeach
                
            </div>    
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
