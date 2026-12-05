@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Devoluções de Equipamentos</h2>
            <a href="{{ route('devolutions.create') }}" class="btn btn-primary">
                + Registar Devolução
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                @if($devolutions->isEmpty())
                    <p class="text-muted text-center my-4">Não existem devoluções registadas.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Empréstimo</th>
                                <th>Utilizador</th>
                                <th>Equipamento</th>
                                <th>Data de Devolução</th>
                                <th>Estado na Entrega</th>
                                <th>Recebido por</th>
                                <th class="text-end">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($devolutions as $devolution)
                                <tr>
                                    <td>#{{ $devolution->id }}</td>
                                    <td>#{{ $devolution->loan_id }}</td>
                                    <td class="fw-semibold">{{ $devolution->loan->user->name ?? 'N/D' }}</td>
                                    <td>
                                        {{ $devolution->loan->equipment->name ?? 'N/D' }}
                                        <small class="text-muted d-block"><code>{{ $devolution->loan->serial_number ?? '' }}</code></small>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($devolution->returned_at)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @switch($devolution->condition_on_return)
                                            @case('good')
                                                <span class="badge bg-success">Bom Estado</span>
                                                @break
                                            @case('damaged')
                                                <span class="badge bg-danger">Danificado</span>
                                                @break
                                            @case('maintenance')
                                                <span class="badge bg-warning text-dark">Manutenção</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $devolution->condition_on_return }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $devolution->receiver->name ?? 'N/D' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('devolutions.show', $devolution) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                        <a href="{{ route('devolutions.edit', $devolution) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                        <form action="{{ route('devolutions.destroy', $devolution) }}" method="POST" class="d-inline" onsubmit="return confirm('Tens a certeza que queres eliminar este registo de devolução?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginação -->
                    <div class="mt-3">
                        {{ $devolutions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
