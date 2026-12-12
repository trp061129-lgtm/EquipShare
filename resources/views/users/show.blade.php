@extends('layouts.app')

@section('title', $user->name)

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('users.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Utilizadores</a>
    </nav>

    <div class="es-page-header">
        <div class="d-flex align-items-center gap-3">
            @include('users._avatar', ['user' => $user, 'size' => 'lg'])
            <div>
                <h1>{{ $user->name }}</h1>
                <p>
                    {{ $user->email }}
                    <span class="badge {{ $user->isAdmin() ? 'bg-danger' : ($user->isManager() ? 'bg-warning' : 'bg-secondary') }} ms-1">{{ $user->roleLabel() }}</span>
                </p>
            </div>
        </div>
        <p class="text-muted mb-0">Conta criada em {{ $user->created_at->format('d/m/Y') }}</p>
    </div>

    <!-- Reservas -->
    <section class="mb-4" aria-labelledby="titulo-reservas">
        <h2 id="titulo-reservas" class="h5 mb-3">Reservas ({{ $user->reservations->count() }})</h2>
        <div class="card">
            @if($user->reservations->isEmpty())
                <div class="card-body text-muted">Sem reservas.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th scope="col" class="ps-3">Equipamento</th>
                            <th scope="col">De</th>
                            <th scope="col">Até</th>
                            <th scope="col">Estado</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($user->reservations->sortByDesc('requested_start_date') as $reservation)
                            <tr>
                                <td class="ps-3">
                                    {{ $reservation->equipment->name ?? 'Equipamento removido' }}
                                    <div class="small text-muted">{{ $reservation->serial_number }}</div>
                                </td>
                                <td>{{ $reservation->requested_start_date->format('d/m/Y') }}</td>
                                <td>{{ $reservation->requested_end_date->format('d/m/Y') }}</td>
                                <td><span class="{{ $reservation->statusClass() }}">{{ $reservation->statusLabel() }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    <!-- Empréstimos -->
    <section aria-labelledby="titulo-emprestimos">
        <h2 id="titulo-emprestimos" class="h5 mb-3">Empréstimos ({{ $user->loans->count() }})</h2>
        <div class="card">
            @if($user->loans->isEmpty())
                <div class="card-body text-muted">Sem empréstimos.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th scope="col" class="ps-3">Equipamento</th>
                            <th scope="col">Levantado</th>
                            <th scope="col">Entrega prevista</th>
                            <th scope="col">Estado</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($user->loans->sortByDesc('borrowed_at') as $loan)
                            <tr>
                                <td class="ps-3">
                                    <a href="{{ route('loans.show', $loan) }}" class="text-decoration-none">{{ $loan->equipment->name ?? 'Equipamento removido' }}</a>
                                    <div class="small text-muted">{{ $loan->serial_number }}</div>
                                </td>
                                <td>{{ $loan->borrowed_at->format('d/m/Y') }}</td>
                                <td>{{ $loan->expected_return_at->format('d/m/Y') }}</td>
                                <td><span class="{{ $loan->statusClass() }}">{{ $loan->statusLabel() }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
