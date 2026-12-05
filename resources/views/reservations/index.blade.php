@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">📅 Lista de Reservas</h1>
                <p class="text-muted small">
                    @if(auth()->user()->isAdmin())
                        Gerira todas as reservas efetuadas no sistema.
                    @else
                        Consulte o estado das suas reservas.
                    @endif
                </p>
            </div>
        </div>

        <!-- Tabela de Reservas -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Equipamento</th>
                            @if(auth()->user()->isAdmin())
                                <th>Utilizador</th>
                            @endif
                            <th>Data de Início</th>
                            <th>Data de Fim</th>
                            <th>Estado</th>

                            <!-- Coluna Ações visível apenas para o Administrador -->
                            @if(auth()->user()->isAdmin())
                                <th class="text-end pe-3">Ações</th>
                            @endif
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($reservations as $reservation)
                            <tr>
                                <td class="ps-3 fw-semibold">
                                    {{ $reservation->equipment->name ?? 'Equipamento removido' }}
                                </td>

                                @if(auth()->user()->isAdmin())
                                    <td>
                                        <span class="text-dark">{{ $reservation->user->name ?? 'Utilizador desconhecido' }}</span>
                                    </td>
                                @endif

                                <td>{{ \Carbon\Carbon::parse($reservation->requested_start_date)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($reservation->requested_end_date)->format('d/m/Y') }}</td>
                                <td>
                                    @if($reservation->status === 'pending' || $reservation->status === 'pendente')
                                        <span class="badge bg-warning text-dark">Pendente</span>
                                    @elseif($reservation->status === 'approved')
                                        <span class="badge bg-success">Aprovada</span>
                                    @elseif($reservation->status === 'canceled')
                                        <span class="badge bg-secondary">Cancelada</span>
                                    @else
                                        <span class="badge bg-danger">Rejeitada</span>
                                    @endif
                                </td>

                                <!-- Célula de Ações restrita ao Administrador -->
                                @if(auth()->user()->isAdmin())
                                    <td class="text-end pe-3">
                                        @if($reservation->status === 'pending' || $reservation->status === 'pendente')
                                            <!-- Botão Aceitar -->
                                            <form action="{{ route('reservations.accept', $reservation->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Aceitar Reserva">
                                                    ✅ Aceitar
                                                </button>
                                            </form>

                                            <!-- Botão Rejeitar -->
                                            <form action="{{ route('reservations.reject', $reservation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja rejeitar esta reserva?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Rejeitar Reserva">
                                                    ❌ Rejeitar
                                                </button>
                                            </form>

                                            <!-- Botão Cancelar -->
                                            <form action="{{ route('reservations.cancel', $reservation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja cancelar esta reserva?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Cancelar Reserva">
                                                    🚫 Cancelar
                                                </button>
                                            </form>
                                        @elseif($reservation->status === 'approved' && !$reservation->loan)
                                            <!-- Botão Registar Levantamento (converte em empréstimo) -->
                                            <form action="{{ route('reservations.convert', $reservation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Registar o levantamento e criar o empréstimo?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary" title="Registar Levantamento">
                                                    📦 Levantamento
                                                </button>
                                            </form>

                                            <!-- Botão Cancelar -->
                                            <form action="{{ route('reservations.cancel', $reservation->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja cancelar esta reserva?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary" title="Cancelar Reserva">
                                                    🚫 Cancelar
                                                </button>
                                            </form>
                                        @elseif($reservation->status === 'approved' && $reservation->loan)
                                            <span class="text-muted small">Empréstimo #{{ $reservation->loan->id }}</span>
                                        @else
                                            <span class="text-muted small">Sem ações disponíveis</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <!-- Ajuste do colspan consoante o tipo de utilizador -->
                                <td colspan="{{ auth()->user()->isAdmin() ?  '5' : '4' }}" class="text-center py-4 text-muted">
                                    Nenhuma reserva encontrada.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Paginação -->
                <div class="mt-3">
                    {{ $reservations->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
