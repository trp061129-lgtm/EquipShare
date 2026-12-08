@extends('layouts.app')

@section('title', 'Editar indisponibilidade')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('unavailabilities.show', $unavailability) }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Indisponibilidade de {{ $unavailability->equipment->name ?? $unavailability->serial_number }}</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Editar indisponibilidade</h1>
            <p>{{ $unavailability->equipment->name ?? 'Equipamento removido' }} <code>{{ $unavailability->serial_number }}</code></p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('unavailabilities.update', $unavailability) }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf
                    @method('PUT')

                    @include('unavailabilities._fields', ['unavailability' => $unavailability])

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('unavailabilities.show', $unavailability) }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
