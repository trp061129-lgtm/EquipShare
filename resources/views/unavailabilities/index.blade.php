@extends('layouts.app')

@section('title', 'Manutenção')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>Manutenção</h1>
            <p>Avarias, revisões e equipamentos perdidos. Enquanto uma indisponibilidade está em curso, o equipamento não pode ser reservado.</p>
        </div>
        <a href="{{ route('unavailabilities.create') }}" class="btn btn-primary">
            <i class="bi bi-tools me-1" aria-hidden="true"></i>Registar indisponibilidade
        </a>
    </div>

    @if($unavailabilities->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-tools fs-2 text-muted" aria-hidden="true"></i>
                <h2 class="h5 mt-3">Nenhum equipamento em manutenção</h2>
                <p class="text-muted mb-3">Registe aqui uma avaria ou uma revisão programada.</p>
                <a href="{{ route('unavailabilities.create') }}" class="btn btn-outline-primary">Registar indisponibilidade</a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                    <tr>
                        <th scope="col" class="ps-3">Equipamento</th>
                        <th scope="col">Motivo</th>
                        <th scope="col">Início</th>
                        <th scope="col">Fim</th>
                        <th scope="col">Fase</th>
                        <th scope="col" class="text-end pe-3">Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($unavailabilities as $unavailability)
                        <tr>
                            <td class="ps-3">
                                <span class="fw-bold">{{ $unavailability->equipment->name ?? 'Equipamento removido' }}</span>
                                <div class="small text-muted">{{ $unavailability->serial_number }}</div>
                            </td>
                            <td>{{ $unavailability->reasonLabel() }}</td>
                            <td>{{ $unavailability->start_date->format('d/m/Y H:i') }}</td>
                            <td>{{ $unavailability->end_date ? $unavailability->end_date->format('d/m/Y H:i') : 'Sem data' }}</td>
                            <td><span class="{{ $unavailability->phaseClass() }}">{{ $unavailability->phaseLabel() }}</span></td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('unavailabilities.show', $unavailability) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver" aria-label="Ver indisponibilidade de {{ $unavailability->equipment->name ?? $unavailability->serial_number }}"><i class="bi bi-eye" aria-hidden="true"></i></a>
                                <a href="{{ route('unavailabilities.edit', $unavailability) }}" class="btn btn-sm btn-outline-primary btn-icon" title="Editar" aria-label="Editar indisponibilidade de {{ $unavailability->equipment->name ?? $unavailability->serial_number }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                                <form action="{{ route('unavailabilities.destroy', $unavailability) }}" method="POST" class="d-inline" onsubmit="return confirm('Apagar este registo? Se não houver outro motivo, o equipamento volta a ficar disponível.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Apagar" aria-label="Apagar indisponibilidade de {{ $unavailability->equipment->name ?? $unavailability->serial_number }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $unavailabilities->links() }}
        </div>
    @endif
@endsection
