@extends('layouts.app')

@section('title', 'Empréstimos')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>Empréstimos</h1>
            <p>Equipamentos levantados, com a data prevista de entrega. Os atrasos são marcados de hora a hora.</p>
        </div>
        <a href="{{ route('loans.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Registar empréstimo
        </a>
    </div>

    @if($loans->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-box-arrow-up-right fs-2 text-muted" aria-hidden="true"></i>
                <h2 class="h5 mt-3">Ainda não há empréstimos</h2>
                <p class="text-muted mb-3">Registe um empréstimo aqui, ou a partir de uma reserva aprovada.</p>
                <a href="{{ route('loans.create') }}" class="btn btn-outline-primary">Registar empréstimo</a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">Nº</th>
                        <th scope="col">Equipamento</th>
                        <th scope="col">Requisitante</th>
                        <th scope="col">Levantado</th>
                        <th scope="col">Entrega prevista</th>
                        <th scope="col">Estado</th>
                        <th scope="col" class="text-end pe-3">Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($loans as $loan)
                        <tr>
                            <td class="ps-3 text-muted">#{{ $loan->id }}</td>
                            <td>
                                <span class="fw-bold">{{ $loan->equipment->name ?? 'Equipamento removido' }}</span>
                                <div class="small text-muted">{{ $loan->serial_number }}</div>
                            </td>
                            <td>{{ $loan->user->name ?? 'Utilizador removido' }}</td>
                            <td>{{ $loan->borrowed_at->format('d/m/Y H:i') }}</td>
                            <td class="{{ $loan->status === 'overdue' ? 'text-danger fw-bold' : '' }}">{{ $loan->expected_return_at->format('d/m/Y H:i') }}</td>
                            <td><span class="{{ $loan->statusClass() }}">{{ $loan->statusLabel() }}</span></td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver" aria-label="Ver empréstimo #{{ $loan->id }}"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                @if($loan->status !== 'returned')
                                    <a href="{{ route('loans.edit', $loan) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar" aria-label="Editar empréstimo #{{ $loan->id }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                @endif
                                <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline" onsubmit="return confirm('Apagar o empréstimo #{{ $loan->id }}? A devolução associada também é apagada.');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Apagar" aria-label="Apagar empréstimo #{{ $loan->id }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $loans->links() }}
        </div>
    @endif
@endsection
