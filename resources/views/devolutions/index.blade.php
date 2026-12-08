@extends('layouts.app')

@section('title', 'Devoluções')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>Devoluções</h1>
            <p>Equipamentos devolvidos e o estado em que chegaram. Os danificados ficam em manutenção até serem reparados.</p>
        </div>
        <a href="{{ route('devolutions.create') }}" class="btn btn-primary">
            <i class="bi bi-arrow-return-left me-1" aria-hidden="true"></i>Registar devolução
        </a>
    </div>

    @if($devolutions->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-arrow-return-left fs-2 text-muted" aria-hidden="true"></i>
                <h2 class="h5 mt-3">Ainda não há devoluções</h2>
                <p class="text-muted mb-3">Quando um equipamento emprestado regressar, registe aqui a devolução.</p>
                <a href="{{ route('devolutions.create') }}" class="btn btn-outline-primary">Registar devolução</a>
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
                        <th scope="col">Devolvido em</th>
                        <th scope="col">Condição</th>
                        <th scope="col">Recebido por</th>
                        <th scope="col" class="text-end pe-3">Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($devolutions as $devolution)
                        <tr>
                            <td class="ps-3 text-muted">#{{ $devolution->id }}</td>
                            <td>
                                <span class="fw-bold">{{ $devolution->loan->equipment->name ?? 'Equipamento removido' }}</span>
                                <div class="small text-muted">{{ $devolution->loan->serial_number ?? '' }}, empréstimo #{{ $devolution->loan_id }}</div>
                            </td>
                            <td>{{ $devolution->loan->user->name ?? 'Utilizador removido' }}</td>
                            <td>{{ $devolution->returned_at->format('d/m/Y H:i') }}</td>
                            <td><span class="{{ $devolution->conditionClass() }}">{{ $devolution->conditionLabel() }}</span></td>
                            <td>{{ $devolution->receiver->name ?? 'Sem registo' }}</td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('devolutions.show', $devolution) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver" aria-label="Ver devolução #{{ $devolution->id }}"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <a href="{{ route('devolutions.edit', $devolution) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar" aria-label="Editar devolução #{{ $devolution->id }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form action="{{ route('devolutions.destroy', $devolution) }}" method="POST" class="d-inline" onsubmit="return confirm('Apagar esta devolução? O empréstimo volta a ficar em aberto.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Apagar" aria-label="Apagar devolução #{{ $devolution->id }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $devolutions->links() }}
        </div>
    @endif
@endsection
