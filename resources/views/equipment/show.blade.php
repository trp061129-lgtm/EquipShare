@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">🔍 Detalhes do Equipamento</h1>
                <p class="text-muted small">Informações detalhadas sobre o item selecionado.</p>
            </div>
            <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary fw-semibold">
                ⬅️ Voltar à Lista
            </a>
        </div>

        <!-- Cartão de Detalhes -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold d-flex justify-content-between align-items-center py-3">
                        <span>📦 {{ $equipment->name }}</span>
                        @if($equipment->status === 'available')
                            <span class="badge bg-success">Disponível</span>
                        @else
                            <span class="badge bg-danger">Indisponível</span>
                        @endif
                    </div>

                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="fw-semibold text-muted">Categoria</span>
                                <span class="badge bg-secondary">{{ $equipment->category ?? 'N/A' }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                                <span class="fw-semibold text-muted">Número de Série</span>
                                <code>{{ $equipment->serial_number ?? 'N/A' }}</code>
                            </li>
                            <li class="list-group-item py-3">
                                <span class="fw-semibold text-muted d-block mb-1">Descrição</span>
                                <p class="mb-0 text-dark">{{ $equipment->description ?? 'Sem descrição disponível para este equipamento.' }}</p>
                            </li>
                        </ul>
                    </div>

                    <div class="card-footer bg-white d-flex justify-content-between align-items-center py-3">
                        <!-- Botão de Reservar (Disponível para utilizadores autenticados) -->
                        @auth
                            @if($equipment->status === 'available')
                                <a href="{{ route('reservations.create', ['serial_number' => $equipment->serial_number]) }}" class="btn btn-success fw-semibold">
                                    📅 Reservar Equipamento
                                </a>
                            @else
                                <button class="btn btn-secondary fw-semibold" disabled>Indisponível para Reserva</button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-primary fw-semibold btn-sm">
                                Iniciar sessão para reservar
                            </a>
                        @endauth

                        <!-- Ações exclusivas para Administradores -->
                        @if(auth()->check() && auth()->user()->isAdmin())
                            <div>
                                <a href="{{ route('equipment.edit', $equipment->id) }}" class="btn btn-primary fw-semibold btn-sm me-1">
                                    ✏️ Editar
                                </a>
                                <form action="{{ route('equipment.destroy', $equipment->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja apagar este equipamento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger fw-semibold btn-sm">
                                        🗑️ Apagar
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
