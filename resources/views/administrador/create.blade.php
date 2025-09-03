<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Adicionar Conteúdo</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="{{ asset('img/favicon.png') }}" rel="icon">
    <link href="{{ asset('img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Jost:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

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
            <h1 class="logo me-auto"><a href="{{ route('index') }}">Prevenção Inteligente</a></h1>
        </div>
    </header>
    <!-- End Header -->

    <main id="main">

        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('index') }}">Página Inicial</a></li>
                    <li><a href="{{ route('dashboard') }}">Gerenciar Conteúdos</a></li>
                    <li><a href="">Adicionar Conteúdo</a></li>
                </ol>
                <h2>Adicionar Conteúdo</h2>
            </div>
        </section>
        <!-- End Breadcrumbs -->

        <!-- ======= Form Section ======= -->
        <section id="form-section" class="form-section section-bg">
            <div class="container" data-aos="fade-up">
                <h2>Adicionar Conteúdo</h2>

                <form action="{{ route('conteudos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <br>
                    <div class="form-group">
                        <label for="categoria">Categoria</label>
                        <select class="form-control" name="categoria" id="categoria" required>
                            <option value="">Selecione uma categoria</option>
                            <option value="Doenças Femininas">Doenças Femininas</option>
                            <option value="Métodos Contraceptivos">Métodos Contraceptivos</option>
                            <option value="Corpo da Mulher">Corpo da Mulher</option>
                            <option value="Gravidez">Gravidez</option>
                        </select>
                    </div>                              
                    <br>
                    <div class="form-group">
                        <label for="titulo">Título</label>
                        <input type="text" class="form-control" name="titulo" id="titulo" required>
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="texto">Texto</label>
                        <textarea class="form-control" name="texto" id="texto" required></textarea>
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="img">Imagem</label>
                        <input type="file" class="form-control" name="img" id="img" required>
                    </div>
                    <br>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </form>    
                <script>
                    // Seleciona o campo de texto pelo ID
                    const textarea = document.getElementById('texto');
                
                    // Função para ajustar a altura automaticamente
                    function autoResizeTextarea() {
                        textarea.style.height = 'auto'; // Reseta a altura
                        textarea.style.height = textarea.scrollHeight + 'px'; // Ajusta para o scrollHeight
                    }
                
                    // Adiciona o evento de input para chamar a função sempre que o usuário digitar
                    textarea.addEventListener('input', autoResizeTextarea);
                
                    // Chama a função ao carregar a página para ajustar o tamanho inicial
                    window.addEventListener('DOMContentLoaded', autoResizeTextarea);
                </script>                                          
                
            </div>
        </section>
        <!-- End Form Section -->
        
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
