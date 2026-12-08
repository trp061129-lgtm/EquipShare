@extends('layouts.app')

@section('title', 'Novo equipamento')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('equipment.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Catálogo de equipamentos</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Novo equipamento</h1>
            <p>Acrescente um equipamento ao catálogo. Os campos com * são obrigatórios.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('equipment.store') }}" method="POST" enctype="multipart/form-data" class="card">
                <div class="card-body p-4">
                    @csrf
                    @include('equipment._form', ['equipment' => null])

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Criar equipamento</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
