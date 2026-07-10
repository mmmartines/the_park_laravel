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
<body class="d-flex flex-column vh-100 overflow-hidden">
    <!-- Top Navbar (Full Width) -->
    <nav class="navbar navbar-expand-lg park-navbar sticky-top px-4 z-3">
        <div class="container-fluid p-0">
            <!-- Title & Sidebar Toggle -->
            <div class="d-flex align-items-center gap-3">
                @if(Auth::check() && Auth::user()->hasGerencia())
                    <button class="btn rounded-circle border-0 text-white p-2" style="background: rgba(255,255,255,0.2);" id="sidebarToggle" title="Recolher/Expandir Menu">
                        <i class="fa-solid fa-bars fs-5"></i>
                    </button>
                @endif
                <a class="navbar-brand d-flex align-items-center gap-2 m-0" href="{{ url('/') }}">
                    <i class="fa-solid fa-ferris-wheel text-magic fs-3"></i>
                    <span class="fw-black text-magic m-0" style="letter-spacing: -1px; font-size: 1.25rem;">The Park</span>
                </a>
            </div>

            <!-- Right Aligned User Info & Navigation -->
            <div class="d-flex align-items-center ms-auto">
                @auth
                    @if(!Auth::user()->hasGerencia())
                        <ul class="navbar-nav flex-row align-items-center me-4 gap-4 d-none d-lg-flex">
                            <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ route('loja.atracoes') }}"><i class="fa-solid fa-wand-magic-sparkles me-1"></i> Atrações</a></li>
                            <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ route('loja.pacotes') }}"><i class="fa-solid fa-gift me-1"></i> Pacotes</a></li>
                            <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ route('carrinho.index') }}"><i class="fa-solid fa-cart-shopping me-1"></i> Meu Carrinho</a></li>
                            <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ route('loja.compras') }}"><i class="fa-solid fa-bag-shopping me-1"></i> Minhas Compras</a></li>
                            <li class="nav-item"><a class="nav-link text-white fw-bold" href="{{ route('perfil.edit') }}"><i class="fa-solid fa-user-pen me-1"></i> Meu Perfil</a></li>
                        </ul>
                    @endif
                    
                    <div class="d-flex align-items-center bg-white rounded-pill px-4 py-2 shadow-sm">
                        <i class="fa-solid fa-user-circle text-muted fs-4 me-2"></i>
                        <span class="fw-bold me-3 text-dark">
                            Olá, {{ explode(' ', Auth::user()->nome)[0] }}!
                        </span>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm">Sair <i class="fa-solid fa-right-from-bracket ms-1"></i></button>
                        </form>
                    </div>
                @else
                    <a class="nav-link fw-bold text-white me-4" href="{{ route('login') }}">Entrar</a>
                    <a class="btn btn-light text-primary rounded-pill px-4 fw-bold" href="{{ route('register') }}">Cadastre-se</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Layout Below Header -->
    <div class="d-flex w-100 flex-grow-1 overflow-hidden">
        @if(Auth::check() && Auth::user()->hasGerencia())
            <!-- Sidebar -->
            <aside class="park-sidebar d-flex flex-column py-3 px-2 shadow-lg z-2" id="mainSidebar">
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item text-uppercase small fw-bold px-2 mb-1 mt-2 section-title" style="font-size: 0.75rem;">Menu Principal</li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('brinquedos.index') }}">
                            <i class="fa-solid fa-wand-magic-sparkles fa-fw me-2"></i> <span class="sidebar-text">Atrações</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pacotes.index') }}">
                            <i class="fa-solid fa-gift fa-fw me-2"></i> <span class="sidebar-text">Pacotes</span>
                        </a>
                    </li>

                    @auth

                        @if(Auth::user()->hasGerencia())
                            <li class="nav-item text-uppercase small fw-bold px-2 mb-1 mt-4 section-title">Gestão</li>
                            <li class="nav-item">
                                <a class="nav-link text-magic-menu" href="{{ route('vendas.index') }}">
                                    <i class="fa-solid fa-store fa-fw me-2"></i> <span class="sidebar-text">Bilheteria</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-magic-menu" href="{{ route('ingressos.index') }}">
                                    <i class="fa-solid fa-tags fa-fw me-2"></i> <span class="sidebar-text">Ingressos</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-magic-menu" href="{{ route('vendas.relatorio') }}">
                                    <i class="fa-solid fa-chart-line fa-fw me-2"></i> <span class="sidebar-text">Relatórios</span>
                                </a>
                            </li>
                        @endif

                        @if(Auth::user()->isAdm())
                            <li class="nav-item text-uppercase small fw-bold px-2 mb-1 mt-4 section-title">Sistema</li>
                            <li class="nav-item">
                                <a class="nav-link text-danger-menu" href="{{ route('usuarios.index') }}">
                                    <i class="fa-solid fa-users-gear fa-fw me-2"></i> <span class="sidebar-text">Usuários</span>
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <!-- Footer Inside Sidebar -->
                <div class="park-footer mt-auto pt-4 border-top border-secondary text-center small" style="border-color: rgba(255,255,255,0.1) !important;">
                    <p class="mb-0 fw-bold">&copy; {{ date('Y') }} The Park.<br>Diversão garantida.</p>
                </div>
            </aside>
        @endif

        <!-- Main Content Area -->
        <main class="d-flex flex-column flex-grow-1 bg-light overflow-auto">
            <div class="container-fluid px-4 py-3">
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
            </div>
        </main>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title fw-bold text-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i> Confirmar Exclusão</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body text-center py-4">
            <p class="fs-5 mb-0 text-muted" id="deleteConfirmMessage">Você tem certeza que deseja excluir este item?</p>
          </div>
          <div class="modal-footer border-0 pt-0 d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
            <button type="button" class="btn btn-danger rounded-pill px-4 fw-bold" id="confirmDeleteBtn">Sim, Excluir</button>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let formToSubmit = null;
        function confirmDelete(button, message) {
            formToSubmit = button.closest('form');
            document.getElementById('deleteConfirmMessage').innerText = message;
            let deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
            deleteModal.show();
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if(formToSubmit) {
                formToSubmit.submit();
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('mainSidebar');
            
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('collapsed');
                });
            }
        });
    </script>
</body>
</html>
