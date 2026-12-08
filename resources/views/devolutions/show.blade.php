@extends('layouts.app')

@section('title', 'Devolução #' . $devolution->id)

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('devolutions.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Devoluções</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Devolução #{{ $devolution->id }}</h1>
            <p><span class="{{ $devolution->conditionClass() }}">{{ $devolution->conditionLabel() }}</span></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('devolutions.edit', $devolution) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
            </a>
            <form action="{{ route('devolutions.destroy', $devolution) }}" method="POST" onsubmit="return confirm('Apagar esta devolução? O empréstimo volta a ficar em aberto.');">
                @csrf
                @method('DELETE')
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
                        <dd class="col-sm-8">{{ $devolution->loan->equipment->name ?? 'Equipamento removido' }} <code class="ms-1">{{ $devolution->loan->serial_number ?? '' }}</code></dd>

                        <dt class="col-sm-4 text-muted fw-normal">Requisitante</dt>
                        <dd class="col-sm-8">{{ $devolution->loan->user->name ?? 'Utilizador removido' }} <span class="text-muted">{{ $devolution->loan->user->email ?? '' }}</span></dd>

                        <dt class="col-sm-4 text-muted fw-normal">Empréstimo</dt>
                        <dd class="col-sm-8">
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('loans.show', $devolution->loan_id) }}">#{{ $devolution->loan_id }}</a>
                            @else
                                #{{ $devolution->loan_id }}
                            @endif
                        </dd>

                        <dt class="col-sm-4 text-muted fw-normal">Devolvido em</dt>
                        <dd class="col-sm-8">{{ $devolution->returned_at->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Recebido por</dt>
                        <dd class="col-sm-8">{{ $devolution->receiver->name ?? 'Sem registo' }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Observações</dt>
                        <dd class="col-sm-8 mb-0">{{ $devolution->observations ?: 'Sem observações.' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
