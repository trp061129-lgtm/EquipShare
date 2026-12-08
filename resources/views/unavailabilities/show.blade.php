@extends('layouts.app')

@section('title', 'Indisponibilidade')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('unavailabilities.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Manutenção</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>{{ $unavailability->reasonLabel() }}: {{ $unavailability->equipment->name ?? 'equipamento removido' }}</h1>
            <p><span class="{{ $unavailability->phaseClass() }}">{{ $unavailability->phaseLabel() }}</span></p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('unavailabilities.edit', $unavailability) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
            </a>
            <form action="{{ route('unavailabilities.destroy', $unavailability) }}" method="POST" onsubmit="return confirm('Apagar este registo? Se não houver outro motivo, o equipamento volta a ficar disponível.');">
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
                        <dd class="col-sm-8">
                            @if($unavailability->equipment)
                                <a href="{{ route('equipment.show', $unavailability->equipment->id) }}">{{ $unavailability->equipment->name }}</a>
                            @else
                                Equipamento removido
                            @endif
                            <code class="ms-1">{{ $unavailability->serial_number }}</code>
                        </dd>

                        <dt class="col-sm-4 text-muted fw-normal">Motivo</dt>
                        <dd class="col-sm-8">{{ $unavailability->reasonLabel() }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Descrição</dt>
                        <dd class="col-sm-8">{{ $unavailability->description ?: 'Sem descrição.' }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Início</dt>
                        <dd class="col-sm-8">{{ $unavailability->start_date->format('d/m/Y H:i') }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Fim</dt>
                        <dd class="col-sm-8 mb-0">{{ $unavailability->end_date ? $unavailability->end_date->format('d/m/Y H:i') : 'Sem data marcada' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
