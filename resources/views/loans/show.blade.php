@extends('layouts.app')

@section('title', 'Empréstimo #' . $loan->id)

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('loans.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Empréstimos</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Empréstimo #{{ $loan->id }}</h1>
            <p><span class="{{ $loan->statusClass() }}">{{ $loan->statusLabel() }}</span></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @if(in_array($loan->status, ['active', 'overdue']))
                <a href="{{ route('devolutions.create', ['loan_id' => $loan->id]) }}" class="btn btn-primary">
                    <i class="bi bi-arrow-return-left me-1" aria-hidden="true"></i>Registar devolução
                </a>
                <a href="{{ route('loans.edit', $loan) }}" class="btn btn-outline-primary">
                    <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
                </a>
            @endif
            <form action="{{ route('loans.destroy', $loan) }}" method="POST" onsubmit="return confirm('Apagar o empréstimo #{{ $loan->id }}? A devolução associada também é apagada.');">
                @csrf
                <button type="submit" class="btn btn-outline-danger">
                    <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Apagar
                </button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted fw-normal">Equipamento</dt>
                        <dd class="col-sm-8">
                            @if($loan->equipment)
                                <a href="{{ route('equipment.show', $loan->equipment->id) }}">{{ $loan->equipment->name }}</a>
                            @else
                                Equipamento removido
                            @endif
                            <code class="ms-1">{{ $loan->serial_number }}</code>
                        </dd>

                        <dt class="col-sm-4 text-muted fw-normal">Requisitante</dt>
                        <dd class="col-sm-8">{{ $loan->user->name ?? 'Utilizador removido' }} <span class="text-muted">{{ $loan->user->email ?? '' }}</span></dd>

                        @if($loan->reservation_id)
                            <dt class="col-sm-4 text-muted fw-normal">Origem</dt>
                            <dd class="col-sm-8">Reserva #{{ $loan->reservation_id }}</dd>
                        @endif

                        <dt class="col-sm-4 text-muted fw-normal">Levantado em</dt>
                        <dd class="col-sm-8">{{ $loan->borrowed_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Entrega prevista</dt>
                        <dd class="col-sm-8 {{ $loan->status === 'overdue' ? 'text-danger fw-bold' : '' }}">{{ $loan->expected_return_at->format('d/m/Y H:i') }}</dd>

                        @if($loan->devolution)
                            <dt class="col-sm-4 text-muted fw-normal">Devolvido em</dt>
                            <dd class="col-sm-8 mb-0">
                                {{ $loan->devolution->returned_at->format('d/m/Y H:i') }}
                                @can('manage-maintenance')
                                    <a href="{{ route('devolutions.show', $loan->devolution) }}" class="ms-1">Ver devolução</a>
                                @endcan
                            </dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
