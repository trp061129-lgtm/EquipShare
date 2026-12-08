@extends('layouts.app')

@section('title', 'Catálogo de equipamentos')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>Catálogo de equipamentos</h1>
            <p>Pesquise o que precisa e veja se está disponível. Para reservar, abra o equipamento.</p>
        </div>
        @if(auth()->check() && auth()->user()->isAdmin())
            <a href="{{ route('equipment.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Novo equipamento
            </a>
        @endif
    </div>

    <!-- Pesquisa e filtros -->
    <form action="{{ route('equipment.index') }}" method="GET" class="card mb-4" role="search">
        <div class="card-body row g-3 align-items-end">
            <div class="col-lg-5">
                <label for="search" class="form-label">Pesquisar</label>
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="bi bi-search"></i></span>
                    <input type="search" id="search" name="search" class="form-control" placeholder="Nome ou número de série" value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label for="category" class="form-label">Categoria</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Todas</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') == $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label for="status" class="form-label">Estado</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Todos</option>
                    <option value="available" @selected(request('status') == 'available')>Disponível</option>
                    <option value="borrowed" @selected(request('status') == 'borrowed')>Emprestado</option>
                    <option value="maintenance" @selected(request('status') == 'maintenance')>Em manutenção</option>
                    <option value="unavailable" @selected(request('status') == 'unavailable')>Indisponível</option>
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-dark flex-grow-1">Filtrar</button>
                @if(request()->anyFilled(['search', 'category', 'status']))
                    <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary btn-icon" title="Limpar filtros" aria-label="Limpar filtros">
                        <i class="bi bi-x-lg" aria-hidden="true"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>

    <!-- Resultados -->
    <p class="text-muted mb-3" role="status">
        @if($equipments->total() === 1)
            1 equipamento encontrado
        @else
            {{ $equipments->total() }} equipamentos encontrados
        @endif
    </p>

    @if($equipments->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-search fs-2 text-muted" aria-hidden="true"></i>
                <h2 class="h5 mt-3">Nenhum equipamento corresponde à pesquisa</h2>
                <p class="text-muted mb-3">Experimente outra palavra, outra categoria ou todos os estados.</p>
                <a href="{{ route('equipment.index') }}" class="btn btn-outline-primary">Ver todos os equipamentos</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($equipments as $equipment)
                <div class="col-sm-6 col-lg-4">
                    @include('equipment._card', ['equipment' => $equipment, 'headingLevel' => 2])
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $equipments->links() }}
        </div>
    @endif
@endsection
