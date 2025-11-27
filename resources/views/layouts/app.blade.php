<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="shortcut icon" href="{{ asset('imagens/imagem1.ico') }}" type="image/x-icon">

    <title>Teste</title>
</head>
<body>
    @yield('overlay')

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top" >
    <div class="container-fluid px-3 px-lg-5">

        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="#">
            <img src="{{ asset ('imagens/logo1.0.png') }}" class="img-fluid me-2" alt="Logo" style="max-height: 50px">
            <span class="fw-bold"></span>
        </a>

        <!-- Botão mobile -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu colapsável -->
        <div class="collapse navbar-collapse" id="navbarContent">

            <!-- Links -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                    <a class="nav-link active" href="#">Início</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Dashboard</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Relatórios</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">Configurações</a>
                </li>
            </ul>

            <!-- Pesquisa -->
            <form class="d-flex me-3 mt-2 mt-lg-0" role="search">
                <input class="form-control me-2" type="search" placeholder="Pesquisar">
                <button class="btn btn-light text-primary" type="submit">Buscar</button>
            </form>

            <!-- Usuário -->
            <div class="dropdown">
                <a class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
                   href="#" id="accountMenu" data-bs-toggle="dropdown" aria-expanded="false">

                    <img src="{{ asset ('imagens/fotoPerfil.jpg') }}" class="rounded-circle object-fit-cover me-2" width="40" height="40">
                    <span class="fw-semibold">Minha Conta</span>

                </a>

   <ul class="dropdown-menu dropdown-menu-end">
   <li><a class="dropdown-item" href="{{ route('perfil') }}">Perfil</a></li>
    <li><a class="dropdown-item" href="#">Configurações</a></li>
    <li><hr class="dropdown-divider"></li>

    <li>
        <a href="#" class="dropdown-item text-danger"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-right"></i> Sair
        </a>
    </li>
</ul>

<form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
    @csrf
</form>
                </ul>

            </div>

        </div>
    </div>
</nav>

<!-- Conteúdo -->
<div class="container mt-4" style="min-height: 1000px;">
    @yield('conteudo')
</div>
<ul class="dropdown-menu dropdown-menu-end">
    
    @auth
        <li>
            {{-- 💡 ALTERAÇÃO AQUI: De 'name' para 'nome' --}}
            <span class="dropdown-item disabled text-primary">
                Olá, {{ Auth::user()->nome }}! 
            </span>
        </li>
        <li><hr class="dropdown-divider"></li>
    @endauth

    <li><a class="dropdown-item" href="{{ route('perfil') }}">Perfil</a></li>
    </ul>

<!-- Rodapé -->
<footer class="bg-primary text-white pt-4 mt-4">
    <div class="container">

        <div class="row">

            <div class="col-md-4 mb-3">
                <h5>Sobre o Projeto</h5>
                <p>Este é um projeto de exemplo usando Bootstrap e Laravel.</p>
            </div>

            <div class="col-md-4 mb-3">
                <h5>Ajuda & Suporte</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white text-decoration-none">FAQ</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Suporte</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Contato</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Documentação</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-3">
                <h5>Contato</h5>
                <p>Email: suporte@meuprojeto.com</p>
                <p>Telefone: (00) 1234-5678</p>

                <div class="d-flex gap-2 fs-4">
                    <a href="#" class="text-white"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="text-white"><i class="bi bi-linkedin"></i></a>
                </div>

            </div>
        </div>

        <hr class="bg-white">

        <div class="d-flex justify-content-between pb-3">
            <span>&copy; 2025 Meu Projeto. Todos os direitos reservados.</span>
            <span>Desenvolvido de ❤️ pra Você</span>
        </div>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
