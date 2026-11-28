@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold mb-0">Detalhes da Devolução #{{ $devolution->id }}</h4>
                        <a href="{{ route('devolutions.index') }}" class="btn btn-sm btn-outline-secondary">Voltar</a>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Empréstimo Associado</dt>
                            <dd class="col-sm-8 fw-semibold">#{{ $devolution->loan_id }}</dd>

                            <dt class="col-sm-4 text-muted">Utilizador</dt>
                            <dd class="col-sm-8">{{ $devolution->loan->user->name ?? 'N/D' }} ({{ $devolution->loan->user->email ?? '' }})</dd>

                            <dt class="col-sm-4 text-muted">Equipamento</dt>
                            <dd class="col-sm-8 fw-semibold">{{ $devolution->loan->equipment->name ?? 'N/D' }}</dd>

                            <dt class="col-sm-4 text-muted">Número de Série</dt>
                            <dd class="col-sm-8"><code>{{ $devolution->loan->serial_number ?? 'N/D' }}</code></dd>

                            <dt class="col-sm-4 text-muted">Data da Devolução</dt>
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($devolution->returned_at)->format('d/m/Y H:i') }}</dd>

                            <dt class="col-sm-4 text-muted">Condição na Entrega</dt>
                            <dd class="col-sm-8">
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
                            </dd>

                            <dt class="col-sm-4 text-muted">Recebido por (Admin)</dt>
                            <dd class="col-sm-8">{{ $devolution->receiver->name ?? 'N/D' }}</dd>

                            <dt class="col-sm-4 text-muted">Observações</dt>
                            <dd class="col-sm-8">{{ $devolution->observations ?: 'Sem observações registadas.' }}</dd>
                        </dl>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="{{ route('devolutions.edit', $devolution) }}" class="btn btn-primary">Editar</a>
                        <form action="{{ route('devolutions.destroy', $devolution) }}" method="POST" onsubmit="return confirm('Tens a certeza que queres eliminar este registo de devolução?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
