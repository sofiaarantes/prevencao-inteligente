<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>{{ $categoria }}</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="img/favicon.png" rel="icon">
    <link href="img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="vendor/aos/aos.css" rel="stylesheet">
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="css/style.css" rel="stylesheet">

</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center">

            <h1 class="logo me-auto"><a href="">Prevenção Inteligente</a></h1>
        
        </div>
    </header>
    <!-- End Header -->

    <main id="main">

        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
            <div class="container">

                <ol>
                    <li><a href="{{ route('index')}}">Página Inicial</a></li>
                    <li><a href="">{{ $categoria }}</a></li>
                </ol>
                <h2>{{ $categoria }}</h2>

            </div>
        </section>
        <!-- End Breadcrumbs -->


        <!-- ======= Portfolio Section ======= -->
        <section id="saiba" class="portfolio">
            <div class="container" data-aos="fade-up">

                <!-- Seção Saiba Mais -->
                <section id="saiba" class="portfolio">
                    <div class="container" data-aos="fade-up">
                        <div class="section-title">
                            <h2>{{ $categoria }}</h2>
                        </div>
                
                        <div class="row portfolio-container">
                            @if($conteudos->isEmpty())
                                <p class="text-center">Nenhum conteúdo encontrado para esta categoria.</p>
                            @else
                                @foreach ($conteudos as $conteudo)
                                    <div class="col-lg-4 col-md-6 portfolio-item">
                                        <div class="portfolio-img">
                                            <a href="{{ route('conteudo.show', $conteudo->id) }}">
                                                <img src="{{ asset('storage/' . $conteudo->img) }}" class="img-fluid" alt="{{ $conteudo->titulo }}">
                                            </a>
                                        </div>
                                        <div class="portfolio-info">
                                            <br>
                                            <a href="{{ route('conteudo.show', $conteudo->id) }}">
                                                <h4>{{ $conteudo->titulo }}</h4>
                                            </a>                   
                                            <p>Saiba mais sobre o assunto clicando aqui. </p> 
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </section>                        

            </div>
        </section>
        <!-- End Portfolio Section -->

    </main>
    <!-- End #main -->

    <div id="preloader"></div>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="vendor/aos/aos.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/glightbox/js/glightbox.min.js"></script>
    <script src="vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="vendor/swiper/swiper-bundle.min.js"></script>
    <script src="vendor/waypoints/noframework.waypoints.js"></script>
    <script src="vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="js/main.js"></script>

</body>

</html>