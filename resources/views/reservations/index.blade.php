@extends('layouts.app')

@section('title', auth()->user()->isAdmin() ? 'Reservas' : 'As minhas reservas')

@php($isAdmin = auth()->user()->isAdmin())

@section('content')
    <div class="es-page-header">
        <div>
            @if($isAdmin)
                <h1>Reservas</h1>
                <p>Aprove ou rejeite os pedidos e registe o levantamento das reservas aprovadas.</p>
            @else
                <h1>As minhas reservas</h1>
                <p>Os seus pedidos de reserva, os equipamentos que tem consigo e os prazos de devolução. Depois de aprovada, levante o equipamento no campus indicado.</p>
            @endif
        </div>
        @unless($isAdmin)
            <a href="{{ route('equipment.index') }}" class="btn btn-primary">
                <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i>Nova reserva
            </a>
        @endunless
    </div>

    @unless($isAdmin)
        @include('reservations._my-loans')
    @endunless

    @if($reservations->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar3 fs-2 text-muted" aria-hidden="true"></i>
                @if($isAdmin)
                    <h2 class="h5 mt-3">Ainda não há pedidos de reserva</h2>
                    <p class="text-muted mb-0">Os pedidos feitos pelos utilizadores aparecem aqui.</p>
                @else
                    <h2 class="h5 mt-3">Ainda não fez nenhuma reserva</h2>
                    <p class="text-muted mb-3">Procure o equipamento no catálogo e peça a reserva a partir da página dele.</p>
                    <a href="{{ route('equipment.index') }}" class="btn btn-outline-primary">Abrir o catálogo</a>
                @endif
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">Equipamento</th>
                        @if($isAdmin)
                            <th scope="col">Pedido por</th>
                        @endif
                        <th scope="col">De</th>
                        <th scope="col">Até</th>
                        <th scope="col">Estado</th>
                        @if($isAdmin)
                            <th scope="col" class="text-end pe-3">Ações</th>
                        @endif
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($reservations as $reservation)
                        <tr>
                            <td class="ps-3">
                                @if($reservation->equipment)
                                    <a href="{{ route('equipment.show', $reservation->equipment->id) }}" class="fw-bold text-decoration-none">{{ $reservation->equipment->name }}</a>
                                    <div class="small text-muted">{{ $reservation->serial_number }}</div>
                                @else
                                    <span class="text-muted">Equipamento removido</span>
                                @endif
                            </td>

                            @if($isAdmin)
                                <td>{{ $reservation->user->name ?? 'Utilizador removido' }}</td>
                            @endif

                            <td class="text-nowrap">{{ $reservation->requested_start_date->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ $reservation->requested_end_date->format('d/m/Y') }}</td>
                            <td>
                                <span class="{{ $reservation->statusClass() }}">{{ $reservation->statusLabel() }}</span>
                            </td>

                            @if($isAdmin)
                                <td class="text-end pe-3">
                                    <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                        @if($reservation->status === 'pending')
                                            <form action="{{ route('reservations.accept', $reservation->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Aprovar
                                                </button>
                                            </form>
                                            <form action="{{ route('reservations.reject', $reservation->id) }}" method="POST" onsubmit="return confirm('Rejeitar este pedido de reserva?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Rejeitar</button>
                                            </form>
                                            <form action="{{ route('reservations.cancel', $reservation->id) }}" method="POST" onsubmit="return confirm('Cancelar este pedido de reserva?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Cancelar</button>
                                            </form>
                                        @elseif($reservation->status === 'approved' && !$reservation->loan)
                                            <form action="{{ route('reservations.convert', $reservation->id) }}" method="POST" onsubmit="return confirm('Registar o levantamento? É criado o empréstimo deste equipamento.');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>Registar levantamento
                                                </button>
                                            </form>
                                            <form action="{{ route('reservations.cancel', $reservation->id) }}" method="POST" onsubmit="return confirm('Cancelar esta reserva aprovada?');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-secondary">Cancelar</button>
                                            </form>
                                        @elseif($reservation->status === 'approved' && $reservation->loan)
                                            <a href="{{ route('loans.show', $reservation->loan->id) }}" class="small">Ver empréstimo #{{ $reservation->loan->id }}</a>
                                        @else
                                            <span class="text-muted small">Sem ações</span>
                                        @endif
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $reservations->links() }}
        </div>
    @endif

    @unless($isAdmin)
        @include('reservations._my-history')
    @endunless
@endsection
