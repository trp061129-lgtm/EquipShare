@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Cabeçalho da Página -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">📦 Lista de Equipamentos</h1>
                <p class="text-muted small">Consulte e reserve os equipamentos disponíveis.</p>
            </div>

            <!-- Botão para Criar Novo Equipamento (Apenas para Admins) -->
            @if(auth()->check() && auth()->user()->isAdmin())
                <a href="{{ route('equipment.create') }}" class="btn btn-primary fw-semibold shadow-sm">
                    ➕ Novo Equipamento
                </a>
            @endif
        </div>

        <!-- 🔍 Barra de Pesquisa e Filtros -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <form action="{{ route('equipment.index') }}" method="GET" class="row g-3 align-items-center">

                    <!-- Campo de Pesquisa Geral -->
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">🔍</span>
                            <input type="text"
                                   name="search"
                                   class="form-control border-start-0 ps-0"
                                   placeholder="Nome ou Nº de Série..."
                                   value="{{ request('search') }}">
                        </div>
                    </div>

                    <!-- Filtro por Categoria -->
                    <div class="col-md-3">
                        <select name="category" class="form-select">
                            <option value="">Todas as Categorias</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filtro por Estado -->
                    <div class="col-md-2">
                        <select name="status" class="form-select">
                            <option value="">Todos os Estados</option>
                            <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Disponível</option>
                            <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                        </select>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-dark w-100 fw-semibold">Filtrar</button>
                        @if(request()->anyFilled(['search', 'category', 'status']))
                            <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary" title="Limpar Filtros">❌</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabela de Equipamentos -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Nome</th>
                            <th>Categoria</th>
                            <th>Nº de Série</th>
                            <th>Estado</th>
                            <th class="text-end pe-3">Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($equipments as $equipment)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $equipment->name }}
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $equipment->category }}</span>
                                </td>
                                <td class="text-muted small">
                                    <code>{{ $equipment->serial_number }}</code>
                                </td>
                                <td>
                                    @if($equipment->status === 'available')
                                        <span class="badge bg-success">Disponível</span>
                                    @else
                                        <span class="badge bg-danger">Indisponível</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('equipment.show', $equipment->id) }}" class="btn btn-sm btn-outline-info" title="Ver Detalhes">
                                        👁️
                                    </a>

                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        <a href="{{ route('equipment.edit', $equipment->id) }}" class="btn btn-sm btn-outline-primary" title="Editar">
                                            ✏️
                                        </a>
                                        <form action="{{ route('equipment.destroy', $equipment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja apagar este equipamento?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Apagar">
                                                🗑️
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Nenhum equipamento encontrado.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Paginação -->
                <div class="mt-3">
                    {{ $equipments->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
