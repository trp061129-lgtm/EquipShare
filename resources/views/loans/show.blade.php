@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold mb-0">Detalhes do Empréstimo #{{ $loan->id }}</h4>
                        <a href="{{ route('loans.index') }}" class="btn btn-sm btn-outline-secondary">Voltar</a>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Utilizador</dt>
                            <dd class="col-sm-8 fw-semibold">{{ $loan->user->name ?? 'N/D' }} ({{ $loan->user->email ?? '' }})</dd>

                            <dt class="col-sm-4 text-muted">Equipamento</dt>
                            <dd class="col-sm-8 fw-semibold">{{ $loan->equipment->name ?? 'N/D' }}</dd>

                            <dt class="col-sm-4 text-muted">Número de Série</dt>
                            <dd class="col-sm-8"><code>{{ $loan->serial_number }}</code></dd>

                            @if($loan->reservation_id)
                                <dt class="col-sm-4 text-muted">Reserva Associada</dt>
                                <dd class="col-sm-8">#{{ $loan->reservation_id }}</dd>
                            @endif

                            <dt class="col-sm-4 text-muted">Data de Saída</dt>
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($loan->borrowed_at)->format('d/m/Y H:i') }}</dd>

                            <dt class="col-sm-4 text-muted">Entrega Prevista</dt>
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($loan->expected_return_at)->format('d/m/Y H:i') }}</dd>

                            <dt class="col-sm-4 text-muted">Estado</dt>
                            <dd class="col-sm-8">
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
                            </dd>
                        </dl>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="{{ route('loans.edit', $loan) }}" class="btn btn-primary">Editar</a>
                        <form action="{{ route('loans.destroy', $loan) }}" method="POST" onsubmit="return confirm('Tens a certeza que queres eliminar este empréstimo?');">
                            @csrf
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
