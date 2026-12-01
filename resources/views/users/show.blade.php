@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">👤 Detalhes do Utilizador</h1>
                <p class="text-muted small">Informações e histórico associado a {{ $user->name }}.</p>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary fw-semibold">
                ⬅️ Voltar à Lista
            </a>
        </div>

        <!-- Informações Básicas do Utilizador -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-dark text-white fw-bold py-3">
                📋 Dados Pessoais
            </div>
            <div class="card-body">
                <p class="mb-2"><strong>Nome:</strong> {{ $user->name }}</p>
                <p class="mb-2"><strong>Email:</strong> {{ $user->email }}</p>
                <p class="mb-2"><strong>Papel (Role):</strong>
                    <span class="badge {{ $user->isAdmin() ? 'bg-danger' : ($user->isManager() ? 'bg-warning text-dark' : 'bg-primary') }}">
                        {{ $user->isAdmin() ? 'Administrador' : ($user->isManager() ? 'Gestor/Técnico' : 'Utilizador') }}
                    </span>
                </p>
                <p class="mb-0"><strong>Data de Registo:</strong> {{ $user->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Reservas do Utilizador -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-secondary text-white fw-bold py-3">
                📅 Reservas de Equipamentos
            </div>
            <div class="card-body">
                @if($user->reservations->isEmpty())
                    <p class="text-muted mb-0">Este utilizador não tem reservas registadas.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Equipamento (Serial)</th>
                                <th>Data de Início</th>
                                <th>Data de Fim</th>
                                <th>Estado</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($user->reservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->id }}</td>
                                    <td>{{ $reservation->serial_number }}</td>
                                    <td>{{ $reservation->requested_start_date ?? 'N/A' }}</td>
                                    <td>{{ $reservation->requested_end_date ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge bg-info text-dark">{{ $reservation->status ?? 'Ativa' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Empréstimos do Utilizador -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-secondary text-white fw-bold py-3">
                🤝 Empréstimos Atribuídos
            </div>
            <div class="card-body">
                @if($user->loans->isEmpty())
                    <p class="text-muted mb-0">Este utilizador não tem empréstimos registados.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Equipamento (Serial)</th>
                                <th>Data do Empréstimo</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($user->loans as $loan)
                                <tr>
                                    <td>{{ $loan->id }}</td>
                                    <td>{{ $loan->serial_number }}</td>
                                    <td>{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
