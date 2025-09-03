<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Quiz</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('img/favicon.png') }}" rel="icon">
    <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="{{ asset('https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i') }}" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/remixicon/remixicon.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top header-inner-pages">
        <div class="container d-flex align-items-center">
            <h1 class="logo me-auto"><a href="{{ route('quiz') }}">Prevenção Inteligente</a></h1>
        </div>
    </header>
    <!-- End Header -->

    <main id="main">

        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('index') }}">Página Inicial</a></li>
                    <li><a href="{{ route('quiz') }}">Quiz</a></li>
                    <li><a href="{{ route('pergunta4') }}">Pergunta 4</a></li>
                </ol>
                <h2>Pergunta 5 de 5</h2>
            </div>
        </section>
        <!-- End Breadcrumbs -->

        <!-- ======= Team Section ======= -->
        <section id="team" class="team section-bg">
            <div class="container" data-aos="fade-up">

                <div class="section-title">
                    <h2>Você espera que seu método anticoncepcional deixe a sua menstruação…</h2>
                </div>
                <form method="POST" action="{{ route('quiz.p5.submit') }}">
                    @csrf
                    <div class="text-center mb-4 fs-5">
                        <input type="radio" id="p5_1" name="p5" value="Mais curta e mais leve" required>
                        <label for="p5_1">Mais curta e mais leve.</label><br>
                        <input type="radio" id="p5_2" name="p5" value="Regular e previsível">
                        <label for="p5_2">Regular e previsível.</label><br>
                        <input type="radio" id="p5_3" name="p5" value="Desaparecer completamente">
                        <label for="p5_3">Desaparecer completamente.</label><br>
                        <input type="radio" id="p5_4" name="p5" value="Continuar sem alteração">
                        <label for="p5_4">Continuar sem alteração.</label>
                    </div>
                    <div class="quiz-navigation">
                        <button type="button" class="btn-back"><a href="{{ route('pergunta4') }}" style="color: #BF454F;">❮ Voltar</a></button>
                        <button type="submit" class="btn-next" style="color: white;">Continuar</button>
                    </div>
                </form>

            </div>
        </section>
        <!-- End Team Section -->

    </main>
    <!-- End #main -->

    <div id="preloader"></div>
    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{ asset('vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/waypoints/noframework.waypoints.js') }}"></script>
    <script src="{{ asset('vendor/php-email-form/validate.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('js/main.js') }}"></script>

</body>

</html>
