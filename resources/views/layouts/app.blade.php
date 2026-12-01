<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EquipShare - Gestão de Equipamentos</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<!-- Barra de Navegação (Navbar) Fixa no Topo -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 shadow-sm sticky-top" style="z-index: 1030;">
    <div class="container">
        <!-- Brand / Logo -->
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            📦 EquipShare
        </a>

        <!-- Botão de colapso para ecrãs pequenos (Mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Links Principais -->
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('equipment.*') ? 'active fw-semibold' : '' }}" href="{{ route('equipment.index') }}">Equipamentos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservations.*') ? 'active fw-semibold' : '' }}" href="{{ route('reservations.index') }}">Reservas</a>
                </li>

                <!-- Opção visível apenas para Administradores -->
                @if(auth()->check() && auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link text-warning {{ request()->routeIs('loans.*') ? 'active fw-bold' : '' }}" href="{{ route('loans.index') }}">Empréstimos</a>
                    </li>
                @endif

                <!-- Opções visíveis para Administradores e Gestores/Técnicos -->
                @can('manage-maintenance')
                    <li class="nav-item">
                        <a class="nav-link text-warning {{ request()->routeIs('devolutions.*') ? 'active fw-bold' : '' }}" href="{{ route('devolutions.index') }}">Devoluções</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning {{ request()->routeIs('unavailabilities.*') ? 'active fw-bold' : '' }}" href="{{ route('unavailabilities.index') }}">Manutenção</a>
                    </li>
                @endcan

                @if(auth()->check() && auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link text-warning {{ request()->routeIs('users.*') ? 'active fw-bold' : '' }}" href="{{ route('users.index') }}">
                            Utilizadores
                        </a>
                    </li>
                @endif
            </ul>

            <!-- Menu de Autenticação (Lado Direito) -->
            <ul class="navbar-nav ms-auto">
                @guest
                    <!-- Se o utilizador não estiver autenticado -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">Registar</a>
                    </li>
                @else
                    <!-- Se o utilizador estiver autenticado -->
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                            👤 {{ Auth::user()->name }}
                            @if(Auth::user()->isAdmin())
                                <span class="badge bg-danger ms-1">Admin</span>
                            @elseif(Auth::user()->isManager())
                                <span class="badge bg-warning text-dark ms-1">Gestor</span>
                            @endif
                        </a>

                        <div class="dropdown-menu dropdown-menu-end shadow-sm border-0" aria-labelledby="navbarDropdown">
                            <!-- Opção para ir ao Dashboard (Caso seja admin) -->
                            @if(Auth::user()->isAdmin())
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    📊 Painel / Dashboard
                                </a>
                                <div class="dropdown-divider"></div>
                            @endif

                            <!-- OPÇÃO DE EDITAR O PRÓPRIO PERFIL -->
                            <a class="dropdown-item" href="{{ route('users.edit', Auth::id()) }}">
                                ✏️ Editar o Meu Perfil
                            </a>

                            <div class="dropdown-divider"></div>

                            <!-- Botão de Logout -->
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                🚪 Terminar Sessão
                            </a>

                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<!-- Conteúdo Principal da Página -->
<main class="container flex-grow-1 mb-5">
    <!-- Alerta de Sucesso -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            ✅ {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    <!-- Alerta de Erro -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            ⚠️ {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    <!-- Injeção do conteúdo Blade de cada página -->
    @yield('content')
</main>

<!-- Rodapé (Footer) -->
<footer class="bg-dark text-white-50 py-3 mt-auto text-center border-top border-secondary">
    <div class="container">
        <small>&copy; {{ date('Y') }} EquipShare. Todos os direitos reservados.</small>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle com Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
