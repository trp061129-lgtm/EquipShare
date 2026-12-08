@extends('layouts.app')

@section('hero')
    <section class="es-hero" aria-labelledby="hero-titulo">
        <div class="container">
            <h1 id="hero-titulo">Requisitar equipamentos na Universidade dos Açores</h1>
            <p class="lead mb-4">
                Projetores, portáteis, câmaras, material de laboratório e de trabalho de campo.
                Veja o que está disponível, peça a reserva e levante o equipamento no campus indicado.
            </p>

            <form action="{{ route('equipment.index') }}" method="GET" class="es-search" role="search">
                <label for="pesquisa-inicio" class="visually-hidden">Pesquisar equipamentos</label>
                <input type="search" id="pesquisa-inicio" name="search" class="form-control" placeholder="Ex.: projetor, GPS">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-search me-1" aria-hidden="true"></i>Pesquisar
                </button>
            </form>

            <p class="es-campus mb-0">
                <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Levantamento nos campus de Ponta Delgada, Angra do Heroísmo e Horta
                @auth
                    @if(auth()->user()->isAdmin())
                        <span class="d-block d-md-inline ms-md-3 mt-2 mt-md-0">
                            <a href="{{ route('dashboard') }}" class="link-light">Abrir o painel de controlo</a>
                        </span>
                    @endif
                @endauth
            </p>
        </div>
    </section>
    <div class="es-calcada" aria-hidden="true"></div>
@endsection

@section('content')
    <!-- Categorias -->
    @if($categories->isNotEmpty())
        <section class="mb-5" aria-labelledby="titulo-categorias">
            <h2 id="titulo-categorias" class="h4 mb-3">Procurar por categoria</h2>
            <div class="es-categorias">
                @foreach($categories as $category)
                    <a href="{{ route('equipment.index', ['category' => $category->category]) }}" class="es-categoria">
                        <span class="es-cat-icone" aria-hidden="true"><i class="bi {{ \App\Models\Equipment::iconForCategory($category->category) }}"></i></span>
                        <span>
                            <span class="es-cat-nome">{{ $category->category }}</span>
                            <span class="es-cat-total">{{ (int) $category->available }} de {{ $category->total }} disponíveis</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Disponíveis agora -->
    <section class="mb-5" aria-labelledby="titulo-disponiveis">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
            <h2 id="titulo-disponiveis" class="h4 mb-0">Disponíveis agora</h2>
            <a href="{{ route('equipment.index') }}">Ver o catálogo completo</a>
        </div>

        <div class="row g-3">
            @forelse($featuredEquipment as $item)
                <div class="col-sm-6 col-lg-4">
                    @include('equipment._card', ['equipment' => $item, 'headingLevel' => 3])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info mb-0">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>Neste momento não há equipamentos disponíveis. Consulte o catálogo para ver quando voltam a estar livres.
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <!-- Como funciona: é mesmo uma sequência, por isso vai numerada -->
    <section aria-labelledby="titulo-passos">
        <h2 id="titulo-passos" class="h4 mb-3">Como funciona</h2>
        <ol class="row g-3 list-unstyled mb-0">
            <li class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h6 mb-1"><i class="bi bi-1-circle me-2 text-primary" aria-hidden="true"></i>Peça a reserva</h3>
                        <p class="text-muted mb-0">Escolha o equipamento e as datas em que precisa dele. É preciso ter sessão iniciada.</p>
                    </div>
                </div>
            </li>
            <li class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h6 mb-1"><i class="bi bi-2-circle me-2 text-primary" aria-hidden="true"></i>Aguarde a aprovação</h3>
                        <p class="text-muted mb-0">Os serviços confirmam que o equipamento está livre. O estado aparece em «As minhas reservas».</p>
                    </div>
                </div>
            </li>
            <li class="col-md-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h3 class="h6 mb-1"><i class="bi bi-3-circle me-2 text-primary" aria-hidden="true"></i>Levante e devolva</h3>
                        <p class="text-muted mb-0">Levante o equipamento no campus indicado e devolva-o até à data combinada, nas mesmas condições.</p>
                    </div>
                </div>
            </li>
        </ol>
    </section>
@endsection
