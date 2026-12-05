@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Manutenções e Indisponibilidades</h2>
            <a href="{{ route('unavailabilities.create') }}" class="btn btn-primary">
                + Registar Indisponibilidade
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
                @if($unavailabilities->isEmpty())
                    <p class="text-muted text-center my-4">Não existem registos de manutenção ou indisponibilidade.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Equipamento</th>
                                <th>Nº de Série</th>
                                <th>Motivo</th>
                                <th>Data de Início</th>
                                <th>Data de Fim</th>
                                <th class="text-end">Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($unavailabilities as $unavailability)
                                <tr>
                                    <td>#{{ $unavailability->id }}</td>
                                    <td class="fw-semibold">{{ $unavailability->equipment->name ?? 'N/D' }}</td>
                                    <td><code>{{ $unavailability->serial_number }}</code></td>
                                    <td>
                                        @switch($unavailability->reason)
                                            @case('maintenance')
                                                <span class="badge bg-warning text-dark">Manutenção</span>
                                                @break
                                            @case('damaged')
                                                <span class="badge bg-danger">Danificado</span>
                                                @break
                                            @case('lost')
                                                <span class="badge bg-secondary">Perdido</span>
                                                @break
                                            @default
                                                <span class="badge bg-info text-dark">{{ $unavailability->reason }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($unavailability->start_date)->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($unavailability->end_date)
                                            {{ \Carbon\Carbon::parse($unavailability->end_date)->format('d/m/Y H:i') }}
                                        @else
                                            <span class="text-muted">Em curso</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('unavailabilities.show', $unavailability) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                        <a href="{{ route('unavailabilities.edit', $unavailability) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                        <form action="{{ route('unavailabilities.destroy', $unavailability) }}" method="POST" class="d-inline" onsubmit="return confirm('Tens a certeza que queres remover este registo? O equipamento voltará a ficar disponível.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Remover</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Paginação -->
                    <div class="mt-3">
                        {{ $unavailabilities->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
