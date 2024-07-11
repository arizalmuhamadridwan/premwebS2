
<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="Template Mo">
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,300,400,500,700,900" rel="stylesheet">

    <title>Usaha Mikro Kecil dan Menengah</title>
<!--

ART FACTORY

https://templatemo.com/tm-537-art-factory

-->
    <!-- Additional CSS Files -->
    <link rel="stylesheet" type="text/css" href="{{ asset('landing/css/bootstrap.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('landing/css/font-awesome.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('landing/css/templatemo-art-factory.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('landing/css/owl-carousel.css') }}">

    </head>
    
    <body>
    
    <!-- ***** Preloader Start ***** -->
    <div id="preloader">
        <div class="jumper">
            <div></div>
            <div></div>
            <div></div>
        </div>
    </div>  
    <!-- ***** Preloader End ***** -->
    
    
    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="#" class="logo">Usaha Mikro, Kecil, dan Menengah</a>
                        <!-- ***** Logo End ***** -->
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav" >
                            @if (Route::has('login'))
                            <nav class="flex justify-end items-center px-3 py-2">
                            @auth
                            <a href="{{ url('/dashboard') }}"
                            class="rounded-md px-3 py-2 bg-black text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                                Dashboard
                            </a>
                            @else
                            <a href="{{ route('login') }}"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                               Log in
                            </a>
                            @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                            class="rounded-md px-3 py-2 text-black ring-1 ring-transparent transition hover:text-black/70 focus:outline-none focus-visible:ring-[#FF2D20] dark:text-white dark:hover:text-white/80 dark:focus-visible:ring-white">
                                Register
                            </a>
                            @endif
                            @endauth
                        </nav>


                        @endif
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                        <!-- ***** Menu End ***** -->
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->


    <!-- ***** Welcome Area Start ***** -->
    <div class="welcome-area" id="welcome">

        <!-- ***** Header Text Start ***** -->
        <div class="header-text">
            <div class="container">
                <div class="row">
                    <div class="left-text col-lg-6 col-md-6 col-sm-12 col-xs-12" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                        <h1><strong>UMKM Hebat, Indonesia Kuat</strong></h1>
                        <p>"Setiap produk UMKM adalah langkah menuju Indonesia yang lebih kuat. Bangga beli lokal! #UMKMHebatIndonesiaKuat"</p>
                        <a href="#about" class="main-button-slider">Find Out More</a>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12" data-scroll-reveal="enter right move 30px over 0.6s after 0.4s">
                        <img src="{{asset('landing/images/slider-icon.png') }}" class="rounded img-fluid d-block mx-auto" alt="First Vector Graphic">
                    </div>
                </div>
            </div>
        </div>
        <!-- ***** Header Text End ***** -->
    </div>
    <!-- ***** Welcome Area End ***** -->


    <!-- ***** Features Big Item Start ***** -->
    <section class="section" id="about">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-12 col-sm-12" data-scroll-reveal="enter left move 30px over 0.6s after 0.4s">
                    <img src="{{asset('landing/images/left-image.png')}}" class="rounded img-fluid d-block mx-auto" alt="App">
                </div>
                <div class="right-text col-lg-5 col-md-12 col-sm-12 mobile-top-fix">
                    <div class="left-heading">
                        <h5>Usaha Mikro, Kecil, dan Menengah</h5>
                    </div>
                    <div class="left-text">
                        <p>UMKM (Usaha Mikro, Kecil, dan Menengah) merupakan tulang punggung perekonomian Indonesia. Mereka berperan penting dalam menciptakan lapangan kerja, mengurangi tingkat pengangguran, dan mendorong pertumbuhan ekonomi lokal. UMKM mencakup berbagai sektor seperti perdagangan, manufaktur, pertanian, dan jasa, yang sering kali menjadi sumber penghidupan utama bagi masyarakat di berbagai daerah. Dengan fleksibilitas dan kemampuan untuk beradaptasi dengan cepat terhadap perubahan pasar, UMKM sering kali menjadi pionir dalam inovasi produk dan layanan yang sesuai dengan kebutuhan konsumen lokal.</p>
                        <a href="#about2" class="main-button">Discover More</a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="hr"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Features Big Item End ***** -->


    <!-- ***** Features Big Item Start ***** -->
    <section class="section" id="about2">
        <div class="container">
            <div class="row">
                <div class="left-text col-lg-5 col-md-12 col-sm-12 mobile-bottom-fix">
                    <div class="left-heading">
                        <h5>Pengertian UMKM</h5>
                    </div>
                    <p>UMKM adalah singkatan dari Usaha Mikro, Kecil, dan Menengah.</p>
                    <ul>
                        <li>
                            <img src="{{asset('landing/images/about-icon-01.png') }}" alt="">
                            <div class="text">
                                <h6>Usaha Mikro</h6>
                                <p>Usaha Mikro adalah jenis usaha yang termasuk dalam kategori UMKM (Usaha Mikro, Kecil, dan Menengah) dengan skala paling kecil. </p>
                            </div>
                        </li>
                        <li>
                            <img src="{{asset('landing/images/about-icon-02.png') }}" alt="">
                            <div class="text">
                                <h6>Usaha Kecil</h6>
                                <p>usaha kecil yaitu yang memiliki skala lebih besar dibandingkan usaha mikro namun masih lebih kecil daripada usaha menengah.</p>
                            </div>
                        </li>
                        <li>
                            <img src="{{asset('landing/images/about-icon-03.png') }}" alt="">
                            <div class="text">
                                <h6>Usaha Menengah</h6>
                                <p>Usaha Menengah adalah usaha yang memiliki skala operasi yang lebih besar dibandingkan usaha mikro dan kecil.</p>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="right-image col-lg-7 col-md-12 col-sm-12 mobile-bottom-fix-big" data-scroll-reveal="enter right move 30px over 0.6s after 0.4s">
                    <img src="{{asset('landing/images/right-image.png')}}" class="rounded img-fluid d-block mx-auto" alt="App">
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Features Big Item End ***** -->


    <!-- ***** Features Small Start ***** -->
    <section class="section" id="services">
        <div class="container">
        <h2 style="text-align center; color: #EEEDEB;" >Our Team</h2>
            <div class="row">
                <div class="owl-carousel owl-theme">
                    <div class="item service-item">
                        <div >
                            <i><img src="{{asset('landing/images/ris.jpg') }}" alt=""></i>
                        </div>
                        <h5 class="service-title">Arizal Muhammad Ridwan</h5>
                        <p>as back-end Developer and Project Manager </p>
                        <a href="https://www.instagram.com/bjirsal._/?utm_source=ig_web_button_share_sheet" class="main-button">More Detail</a>
                    </div>
                    <div class="item service-item">
                        <div >
                            <i><img src="{{asset('landing/images/fani.jpg')}}" alt=""></i>
                        </div>
                        <h5 class="service-title">Syarifani Fauziah</h5>
                        <p>as Database Administrator and Front-end Developer</p>
                        <a href="https://www.instagram.com/syarifan.i?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="main-button">More Detail</a>
                    </div>
                    <div class="item service-item">
                        <div>
                            <i><img src="{{asset('landing/images/bam.jpg')}}" alt=""></i>
                        </div>
                        <h5 class="service-title">Bagus Amin Muzizat</h5>
                        <p>as login & register Developer </p>
                        <a href="https://www.instagram.com/baamfirst_?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="main-button">More Detail</a>
                    </div>
                    <div class="item service-item">
                        <div class="icon">
                            <i><img src="{{asset('landing/images/service-icon-02.png')}}" alt=""></i>
                        </div>
                        <h5 class="service-title">Fourth Service Box</h5>
                        <p>Fusce sollicitudin feugiat risus, tempus faucibus arcu blandit nec. Duis auctor dolor eu scelerisque vestibulum.</p>
                        <a href="#" class="main-button">Read More</a>
                    </div>
                    <div class="item service-item">
                        <div class="icon">
                            <i><img src="{{asset('landing/images/service-icon-01.png') }}" alt=""></i>
                        </div>
                        <h5 class="service-title">Fifth Service Title</h5>
                        <p>Curabitur aliquam eget tellus id porta. Proin justo sapien, posuere suscipit tortor in, fermentum mattis elit.</p>
                        <a href="#" class="main-button">Discover</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Features Small End ***** -->


    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-12 col-sm-12">
                    <p class="copyright">Copyright &copy; 2024 Kelompok 3 SI05 
                
                . Design: <a rel="nofollow" href="https://templatemo.com">TemplateMo</a></p>
                </div>
                <div class="col-lg-5 col-md-12 col-sm-12">
                    <ul class="social">
                        <li><a href="https://www.instagram.com/baamfirst_?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fa fa-instagram"></i></a></li>
                        <li><a href="https://www.instagram.com/syarifan.i?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fa fa-instagram"></i></a></li>
                        <li><a href="https://www.instagram.com/bjirsal._/?utm_source=ig_web_button_share_sheet"><i class="fa fa-instagram"></i></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- jQuery -->
    <script src="{{asset('landing/js/jquery-2.1.0.min.js')}}"></script>

    <!-- Bootstrap -->
    <script src="{{asset('landing/js/popper.js') }}"></script>
    <script src="{{asset('/js/bootstrap.min.js') }}"></script>

    <!-- Plugins -->
    <script src="{{ asset('landing/js/owl-carousel.js') }}"></script>
    <script src="{{asset('landing/js/scrollreveal.min.js') }}"></script>
    <script src="{{asset('landing/js/waypoints.min.js')}}"></script>
    <script src="{{asset('landing/js/jquery.counterup.min.js') }}"></script>
    <script src="{{asset('landing/js/imgfix.min.js')}}"></script> 
    
    <!-- Global Init -->
    <script src="{{asset('landing/js/custom.js')}}"></script>

  </body>
</html>
