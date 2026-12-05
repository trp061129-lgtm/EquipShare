@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Empréstimos de Equipamentos</h2>
            <a href="{{ route('loans.create') }}" class="btn btn-primary">
                + Registar Empréstimo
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
                @if($loans->isEmpty())
                    <p class="text-muted text-center my-4">Não existem empréstimos registados.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Utilizador</th>
                                <th>Equipamento</th>
                                <th>Nº de Série</th>
                                <th>Data de Saída</th>
                                <th>Entrega Prevista</th>
                                <th>Estado</th>
                                <th class="text-end">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($loans as $loan)
                                <tr>
                                    <td>#{{ $loan->id }}</td>
                                    <td class="fw-semibold">{{ $loan->user->name ?? 'N/D' }}</td>
                                    <td>{{ $loan->equipment->name ?? 'N/D' }}</td>
                                    <td><code>{{ $loan->serial_number }}</code></td>
                                    <td>{{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d/m/Y H:i') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($loan->expected_return_at)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @switch($loan->status)
                                            @case('active')
                                                <span class="badge bg-primary">Ativo</span>
                                                @break
                                            @case('returned')
                                                <span class="badge bg-success">Devolvido</span>
                                                @break
                                            @case('overdue')
                                                <span class="badge bg-danger">Em Atraso</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $loan->status }}</span>
                                        @endswitch
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                        <a href="{{ route('loans.edit', $loan) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                        <form action="{{ route('loans.destroy', $loan) }}" method="POST" class="d-inline" onsubmit="return confirm('Tens a certeza que queres eliminar este empréstimo?');">
                                            @csrf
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
                        {{ $loans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
