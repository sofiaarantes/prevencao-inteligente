<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Gerenciar</title>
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
            <h1 class="logo me-auto"><a href="{{ route('dashboard') }}">Prevenção Inteligente</a></h1>
        </div>
    </header>
    <!-- End Header -->

    <main id="main">

        <!-- ======= Breadcrumbs ======= -->
        <section id="breadcrumbs" class="breadcrumbs">
            <div class="container">
                <ol>
                    <li><a href="{{ route('index') }}">Página Inicial</a></li>
                    <li><a href="">Gerenciar Conteúdos</a></li>
                </ol>
                <h2>Gerenciar Conteúdos</h2>
            </div>
        </section>
        <!-- End Breadcrumbs -->

        <!-- ======= Portfolio Section ======= -->
        <section id="saiba" class="portfolio">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2>Gerenciar Conteúdos</h2>
                    <a href="{{ route('conteudos.create') }}">Adicionar Conteúdo</a>
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                </div>
                <br>
                <div class="btn-group mb-3 d-flex justify-content-center" role="group">
                    <a href="{{ route('conteudos.index') }}" class="btn filtro-btn {{ request('categoria') ? '' : 'active' }}">Todos</a>
                    <a href="{{ route('conteudos.index', ['categoria' => 'Doenças Femininas']) }}" class="btn filtro-btn {{ request('categoria') == 'Doenças Femininas' ? 'active' : '' }}">Doenças Femininas</a>
                    <a href="{{ route('conteudos.index', ['categoria' => 'Métodos Contraceptivos']) }}" class="btn filtro-btn {{ request('categoria') == 'Métodos Contraceptivos' ? 'active' : '' }}">Métodos Contraceptivos</a>
                    <a href="{{ route('conteudos.index', ['categoria' => 'Corpo da Mulher']) }}" class="btn filtro-btn {{ request('categoria') == 'Corpo da Mulher' ? 'active' : '' }}">Corpo da Mulher</a>
                    <a href="{{ route('conteudos.index', ['categoria' => 'Gravidez']) }}" class="btn filtro-btn {{ request('categoria') == 'Gravidez' ? 'active' : '' }}">Gravidez</a>
                </div>
                              
                <br>                
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Imagem</th>
                            <th>Título</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($conteudos as $conteudo)
                            <tr>
                                <td>
                                    <img src="{{ asset('storage/' . $conteudo->img) }}" alt="{{ $conteudo->titulo }}" style="width: 100px; height: auto; max-height: 100px;">
                                </td>
                                <td>{{ $conteudo->titulo }}</td>
                                <td>
                                    <a href="{{ route('conteudos.edit', $conteudo->id) }}" class="btn btn-warning" style="background-color: #D99E89; border-color: #D99E89; color: white;">Editar</a>
                                    <form action="{{ route('conteudos.destroy', $conteudo->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3">Nenhum conteúdo encontrado para esta categoria.</td>
                            </tr>
                        @endforelse
                    </tbody>                    
                </table>
                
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
