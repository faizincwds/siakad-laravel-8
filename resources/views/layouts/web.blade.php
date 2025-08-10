<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title> {{ $title ?? 'Home' }} {{ '| '.$app->nama_app ?? '' }} </title>
    <meta content="{{ $app->meta_app ?? '' }}" name="description">
    <meta content="{{ $app->keyword_app ?? '' }}" name="keywords">
    <meta content="{{ $app->nama_app ?? '' }}" name="author">
    <link rel="shortcut icon" href="storage/images/logo/{{ $app->fav_app ?? '' }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,600;1,700&family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&family=Raleway:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap">
    

    <!-- Vendor CSS Files -->
    <link href="assets/web/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/web/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/web/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/web/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/web/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    @yield('title')
    <!-- Template Main CSS File -->
    <link href="assets/web/css/main.css" rel="stylesheet">

</head>

<body>

    <header id="header" class="header d-flex align-items-center">

        <div class="container-fluid container-xl d-flex align-items-center justify-content-between">
            <a href="/" class="logo d-flex align-items-center">
                @if ($app->logo_web != null)
                    <img src="storage/images/logo/{{ $app->logo_web }}" alt="{{ $app->nama_app }}" style="width: 150px">
                @else
                    <h1 style="font-size: 16pt">{{ $app->nama_app ?? '' }}<span>.</span></h1>
                @endif
                
            </a>
            <nav id="navbar" class="navbar">
                <ul>
                    <li><a href="/">Home</a></li>
                    <li><a href="/realisasi">Badan Usaha</a></li>
                    <li><a href="/galeri">Galeri</a></li>
                    @if ($panduan && $panduan->file != null) 
                    <li><a href="storage/images/web/{{ $panduan->file }}" target="_blank">Panduan</a></li>  
                    @endif
                    @auth
                        <li> <a href="/app">Dashboard</a> </li>
                    @else    
                        <li><a href="/auth">Daftar / Masuk</a> </li>
                    @endauth
                    
                </ul>
            </nav>
            <i class="mobile-nav-toggle mobile-nav-show bi bi-list"></i>
            <i class="mobile-nav-toggle mobile-nav-hide d-none bi bi-x"></i>
            

        </div>
    </header>

    @yield('content')


    <!-- ======= kontak Section ======= -->
        <section id="kontak" class="contact sections-bg-gray">
            <div class="container" data-aos="fade-up">

                <div class="section-header">
                    <h2>Kontak Kami</h2>
                    <div class="row gy-4">
                        <div class="col-sm-12 col-md-4">
                            @if($app->alamat != null)
                            <div class="info-item d-flex">
                                <i class="bi bi-geo-alt flex-shrink-0"></i>
                                <div class="text-left">
                                <h4>Alamat Kantor:</h4>
                                <p>{{ $app->alamat }}</p>
                                </div>
                            </div>
                            @endif
                            @if($app->telp != null)
                            <div class="info-item d-flex">
                                <i class="bi bi-telephone flex-shrink-0"></i>
                                <div class="text-left">
                                <h4>Telp./Fax:</h4>
                                <p>{{ $app->telp }}</p>
                                </div>
                            </div>
                            @endif
                            @if($app->email_app != null)
                            <div class="info-item d-flex">
                                <i class="bi bi-envelope flex-shrink-0"></i>
                                <div class="text-left">
                                <h4>Email Kantor</h4>
                                <p>{{ $app->email_app }}</p>
                                </div>
                            </div>
                            @endif
                            @if($app->jam != null)
                            <div class="info-item d-flex">
                                <i class="bi bi-clock flex-shrink-0"></i>
                                <div class="text-left">
                                <h4>Jam Kerja:</h4>
                                <p>{{ $app->jam }}</p>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="col-sm-12 col-md-8">
                            @if ($app->maps !== null)
                                <iframe src="{{ $app->maps }}" style="border:0; border-radius:10px;" allowfullscreen="" width="100%" height="350px"></iframe>
                            @endif
                        </div>

                    </div>

                </div>
                
            </div>
        </section><!-- End Contact Section -->
    <!-- ======= Footer ======= -->
    <div class="foot sections-bg-gray">
        <div class="container copyright">
            Hak Cipta &copy; 2022 <span> @if($app->copyright != null) <a href="/"> - {{ $app->copyright}} </a> @endif </span>
        </div>
    </div>
    <!-- End Footer -->

    <a href="#" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <div id="preloader"></div>

    @yield('js')
    <!-- Vendor JS Files -->
    <script src="assets/web/vendor/aos/aos.js"></script>
    <script src="assets/web/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/web/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/web/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/web/js/main.js"></script>

</body>

</html>
