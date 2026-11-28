@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h4 class="fw-bold mb-0">Detalhes da Indisponibilidade #{{ $unavailability->id }}</h4>
                        <a href="{{ route('unavailabilities.index') }}" class="btn btn-sm btn-outline-secondary">Voltar</a>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-4 text-muted">Equipamento</dt>
                            <dd class="col-sm-8 fw-semibold">{{ $unavailability->equipment->name ?? 'N/D' }}</dd>

                            <dt class="col-sm-4 text-muted">Número de Série</dt>
                            <dd class="col-sm-8"><code>{{ $unavailability->serial_number }}</code></dd>

                            <dt class="col-sm-4 text-muted">Motivo</dt>
                            <dd class="col-sm-8">{{ ucfirst($unavailability->reason) }}</dd>

                            <dt class="col-sm-4 text-muted">Descrição</dt>
                            <dd class="col-sm-8">{{ $unavailability->description ?: 'Sem descrição adicional.' }}</dd>

                            <dt class="col-sm-4 text-muted">Data de Início</dt>
                            <dd class="col-sm-8">{{ \Carbon\Carbon::parse($unavailability->start_date)->format('d/m/Y H:i') }}</dd>

                            <dt class="col-sm-4 text-muted">Data de Fim</dt>
                            <dd class="col-sm-8">
                                {{ $unavailability->end_date ? \Carbon\Carbon::parse($unavailability->end_date)->format('d/m/Y H:i') : 'Ainda em curso' }}
                            </dd>
                        </dl>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-end gap-2">
                        <a href="{{ route('unavailabilities.edit', $unavailability) }}" class="btn btn-primary">Editar</a>
                        <form action="{{ route('unavailabilities.destroy', $unavailability) }}" method="POST" onsubmit="return confirm('Tens a certeza que queres remover este registo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Remover</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
