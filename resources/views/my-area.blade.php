@extends('layouts.app')

@section('title', 'A minha área')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>A minha área</h1>
            <p>As suas reservas, os equipamentos que tem consigo e os prazos de devolução.</p>
        </div>
        <a href="{{ route('equipment.index') }}" class="btn btn-primary">
            <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i>Nova reserva
        </a>
    </div>

    <!-- Alertas de devolução -->
    @foreach($overdueLoans as $loan)
        <div class="alert alert-danger" role="alert">
            <i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i>
            <strong>Devolução em atraso:</strong>
            {{ $loan->equipment->name ?? $loan->serial_number }} devia ter sido devolvido a {{ $loan->expected_return_at->format('d/m/Y \à\s H:i') }}.
            Por favor, devolva-o o mais depressa possível.
        </div>
    @endforeach
    @foreach($dueSoonLoans as $loan)
        <div class="alert alert-warning" role="status">
            <i class="bi bi-clock me-1" aria-hidden="true"></i>
            <strong>Devolução próxima:</strong>
            {{ $loan->equipment->name ?? $loan->serial_number }} deve ser devolvido até {{ $loan->expected_return_at->format('d/m/Y \à\s H:i') }}.
        </div>
    @endforeach

    <!-- Resumo -->
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <div class="card h-100 es-metrica {{ $overdueLoans->isNotEmpty() ? 'es-metrica-alerta' : '' }}">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $openLoans->count() }}</span>
                    <span class="es-metrica-nome">Equipamentos por devolver</span>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card h-100 es-metrica">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $upcomingReservations->where('status', 'pending')->count() }}</span>
                    <span class="es-metrica-nome">Reservas à espera de aprovação</span>
                </div>
            </div>
        </div>
        <div class="col-sm-4">
            <div class="card h-100 es-metrica">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $upcomingReservations->where('status', 'approved')->count() }}</span>
                    <span class="es-metrica-nome">Reservas aprovadas por levantar</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Empréstimos por devolver -->
    <h2 class="h5 mb-3">Equipamentos que tem consigo</h2>
    <div class="card mb-4">
        @if($openLoans->isEmpty())
            <div class="card-body text-muted">Não tem nenhum equipamento por devolver.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">Equipamento</th>
                        <th scope="col">Levantado</th>
                        <th scope="col">Devolver até</th>
                        <th scope="col" class="pe-3">Estado</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($openLoans as $loan)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold">{{ $loan->equipment->name ?? 'Equipamento removido' }}</span>
                                <div class="small text-muted">{{ $loan->serial_number }}</div>
                            </td>
                            <td class="text-nowrap">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ $loan->expected_return_at->format('d/m/Y H:i') }}</td>
                            <td class="pe-3"><span class="{{ $loan->statusClass() }}">{{ $loan->statusLabel() }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Reservas em curso -->
    <div class="d-flex justify-content-between align-items-baseline mb-3">
        <h2 class="h5 mb-0">Próximas reservas</h2>
        <a href="{{ route('reservations.index') }}" class="small">Ver todas as reservas</a>
    </div>
    <div class="card mb-4">
        @if($upcomingReservations->isEmpty())
            <div class="card-body text-muted">Não tem reservas pendentes nem por levantar.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">Equipamento</th>
                        <th scope="col">De</th>
                        <th scope="col">Até</th>
                        <th scope="col" class="pe-3">Estado</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($upcomingReservations as $reservation)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold">{{ $reservation->equipment->name ?? 'Equipamento removido' }}</span>
                                <div class="small text-muted">{{ $reservation->serial_number }}</div>
                            </td>
                            <td class="text-nowrap">{{ $reservation->requested_start_date->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ $reservation->requested_end_date->format('d/m/Y') }}</td>
                            <td class="pe-3"><span class="{{ $reservation->statusClass() }}">{{ $reservation->statusLabel() }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Histórico -->
    <h2 class="h5 mb-3">Histórico de empréstimos</h2>
    <div class="card">
        @if($pastLoans->isEmpty())
            <div class="card-body text-muted">Ainda não devolveu nenhum equipamento.</div>
        @else
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">Equipamento</th>
                        <th scope="col">Levantado</th>
                        <th scope="col">Devolvido</th>
                        <th scope="col" class="pe-3">Condição</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($pastLoans as $loan)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold">{{ $loan->equipment->name ?? 'Equipamento removido' }}</span>
                                <div class="small text-muted">{{ $loan->serial_number }}</div>
                            </td>
                            <td class="text-nowrap">{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ $loan->devolution?->returned_at->format('d/m/Y') ?? '—' }}</td>
                            <td class="pe-3">
                                @if($loan->devolution)
                                    <span class="{{ $loan->devolution->conditionClass() }}">{{ $loan->devolution->conditionLabel() }}</span>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
