<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Park - Diversão Garantida</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <nav class="navbar navbar-expand-lg park-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="fa-solid fa-ferris-wheel text-magic fs-2"></i>
                The Park
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    
                    <!-- Menu Público / Cliente -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('brinquedos.index') }}">Atrações</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pacotes.index') }}">Pacotes</a>
                    </li>

                    @auth
                        @if(!Auth::user()->hasGerencia())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vendas.index') }}"><i class="fa-solid fa-ticket me-1"></i> Comprar Ingressos</a>
                            </li>
                        @endif

                        <!-- Menu Gerente / Administrador -->
                        @if(Auth::user()->hasGerencia())
                            <li class="nav-item">
                                <a class="nav-link text-magic-menu" href="{{ route('vendas.index') }}"><i class="fa-solid fa-store me-1"></i> Bilheteria</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-magic-menu" href="{{ route('ingressos.index') }}"><i class="fa-solid fa-tags me-1"></i> Ingressos</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-magic-menu" href="{{ route('vendas.relatorio') }}"><i class="fa-solid fa-chart-line me-1"></i> Relatórios</a>
                            </li>
                        @endif

                        <!-- Menu Exclusivo Administrador -->
                        @if(Auth::user()->isAdm())
                            <li class="nav-item">
                                <a class="nav-link text-danger-menu" href="{{ route('usuarios.index') }}"><i class="fa-solid fa-users-gear me-1"></i> Usuários</a>
                            </li>
                        @endif

                        <!-- Identificação e Logout -->
                        <li class="nav-item ms-lg-4 d-flex align-items-center">
                            <span class="fw-bold me-3 text-muted">
                                Olá, {{ explode(' ', Auth::user()->nome)[0] }}!
                            </span>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">Sair</button>
                            </form>
                        </li>
                    @else
                        <!-- Visitante Não Logado -->
                        <li class="nav-item ms-lg-4">
                            <a class="nav-link" href="{{ route('login') }}">Entrar</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-park-primary ms-2 px-4" href="{{ route('register') }}">Cadastre-se</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white py-4 mt-auto border-top">
        <div class="container text-center text-muted">
            <p class="mb-0 fw-bold">&copy; {{ date('Y') }} The Park. Toda a diversão garantida.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
