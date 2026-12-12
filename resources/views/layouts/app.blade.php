<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@hasSection('title')@yield('title') | @endif EquipShare, Universidade dos Açores</title>
    <meta name="description" content="Requisição de equipamentos da Universidade dos Açores: consulte a disponibilidade e reserve projetores, portáteis, material de laboratório e de campo.">

    <!-- Bootstrap 5 e Bootstrap Icons (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Tema da aplicação (cores, letra e ajustes ao Bootstrap) -->
    <link href="{{ asset('css/equipshare.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

<!-- Atalho para quem navega com o teclado -->
<a href="#conteudo" class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-light">Saltar para o conteúdo</a>

<!-- Menu principal -->
<nav class="navbar navbar-expand-xl navbar-dark es-navbar sticky-top" aria-label="Menu principal">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <span class="es-brand-mark" aria-hidden="true"><i class="bi bi-box-seam"></i></span>
            <span>
                EquipShare
                <span class="es-brand-sub">Universidade dos Açores</span>
            </span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir o menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto gap-xl-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Início</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('equipment.*') ? 'active' : '' }}" href="{{ route('equipment.index') }}" @if(request()->routeIs('equipment.*')) aria-current="page" @endif>Equipamentos</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}" href="{{ route('reservations.index') }}" @if(request()->routeIs('reservations.*')) aria-current="page" @endif>
                            {{ auth()->user()->isAdmin() ? 'Reservas' : 'As minhas reservas' }}
                        </a>
                    </li>
                @endauth
            </ul>

            <!-- Gestão: Administradores e Gestores/Técnicos -->
            @can('manage-maintenance')
                <ul class="navbar-nav es-nav-gestao gap-xl-1 me-xl-3">
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}" href="{{ route('loans.index') }}">Empréstimos</a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('devolutions.*') ? 'active' : '' }}" href="{{ route('devolutions.index') }}">Devoluções</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('unavailabilities.*') ? 'active' : '' }}" href="{{ route('unavailabilities.index') }}">Manutenção</a>
                    </li>
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('users.index', 'users.show', 'users.create') ? 'active' : '' }}" href="{{ route('users.index') }}">Utilizadores</a>
                        </li>
                    @endif
                </ul>
            @endcan

            <!-- Conta -->
            <ul class="navbar-nav">
                @guest
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Iniciar sessão</a>
                    </li>
                @else
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @include('users._avatar', ['user' => Auth::user(), 'size' => 'sm', 'class' => 'me-1'])<span class="align-middle">{{ Auth::user()->name }}</span>
                            @if(Auth::user()->isAdmin())
                                <span class="badge bg-danger ms-1">Admin</span>
                            @elseif(Auth::user()->isManager())
                                <span class="badge bg-warning ms-1">Gestor</span>
                            @endif
                        </a>

                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            @if(Auth::user()->isAdmin())
                                <a class="dropdown-item" href="{{ route('dashboard') }}">
                                    <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>Painel de controlo
                                </a>
                                <div class="dropdown-divider"></div>
                            @endif

                            <a class="dropdown-item" href="{{ route('users.edit', Auth::id()) }}">
                                <i class="bi bi-person-gear me-2" aria-hidden="true"></i>Editar o meu perfil
                            </a>
                            <a class="dropdown-item" href="{{ route('tokens.index') }}">
                                <i class="bi bi-key me-2" aria-hidden="true"></i>Tokens da API
                            </a>

                            <div class="dropdown-divider"></div>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Terminar sessão
                                </button>
                            </form>
                        </div>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<!-- Faixa de entrada (só na página inicial) -->
@yield('hero')

<!-- Conteúdo principal -->
<main id="conteudo" class="container flex-grow-1 pt-4 pb-5">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="status">
            <i class="bi bi-check-circle" aria-hidden="true"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle" aria-hidden="true"></i>{{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
        </div>
    @endif

    @yield('content')
</main>

<!-- Rodapé -->
<footer class="es-footer mt-auto">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <div>
            <strong>EquipShare</strong>, requisição de equipamentos da Universidade dos Açores.
        </div>
        <div>
            <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Ponta Delgada, Angra do Heroísmo e Horta
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
