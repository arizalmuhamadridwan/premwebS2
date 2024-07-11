@include('layouts.header');
@include('layouts.sidebar');
<div class="content-wrapper">
<x-app-layout>
    <x-slot name="header">
      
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
   
    <!-- ***** Preloader End ***** -->
    
    
    <!-- ***** Header Area Start ***** -->
   
    <!-- ***** Header Area End ***** -->


    <!-- ***** Welcome Area Start ***** -->
    <div class="welcome-area" id="welcome">

        <!-- ***** Header Text Start ***** -->
        <div class="header-text">
            <div class="container">
                <div class="row">
                    <div class="left-text col-lg-6 col-md-6 col-sm-12 col-xs-12" data-scroll-reveal="enter left move 30px over 0.4s after 0.4s">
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


  

    <!-- ***** Footer Start ***** -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-12 col-sm-12">
                    <p class="copyright">Copyright &copy; 2024
                
                . Design By: <a rel="nofollow" href="https://templatemo.com">Kelompok 3 SI05</a></p>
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

 

</x-app-layout>
</div>
@include('layouts.footer');

