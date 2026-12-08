@extends('layouts.app')

@section('title', 'Editar ' . $equipment->name)

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('equipment.show', $equipment->id) }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ $equipment->name }}</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Editar equipamento</h1>
            <p>Altere os dados de {{ $equipment->name }}. Os campos com * são obrigatórios.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('equipment.update', $equipment->id) }}" method="POST" enctype="multipart/form-data" class="card">
                <div class="card-body p-4">
                    @csrf
                    @method('PUT')
                    @include('equipment._form', ['equipment' => $equipment])

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('equipment.show', $equipment->id) }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
