@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0">Editar Devolução #{{ $devolution->id }}</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('devolutions.update', $devolution) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Empréstimo / Equipamento</label>
                                <input type="text" class="form-control"
                                       value="#{{ $devolution->loan_id }} - {{ $devolution->loan->equipment->name ?? 'N/D' }} ({{ $devolution->loan->serial_number ?? '' }})" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Data e Hora da Devolução</label>
                                <input type="datetime-local" class="form-control"
                                       value="{{ \Carbon\Carbon::parse($devolution->returned_at)->format('Y-m-d\TH:i') }}" disabled>
                            </div>

                            <div class="mb-3">
                                <label for="condition_on_return" class="form-label fw-semibold">Condição na Devolução *</label>
                                <select name="condition_on_return" id="condition_on_return" class="form-select" required>
                                    <option value="good" {{ old('condition_on_return', $devolution->condition_on_return) == 'good' ? 'selected' : '' }}>Bom Estado</option>
                                    <option value="maintenance" {{ old('condition_on_return', $devolution->condition_on_return) == 'maintenance' ? 'selected' : '' }}>Manutenção</option>
                                    <option value="damaged" {{ old('condition_on_return', $devolution->condition_on_return) == 'damaged' ? 'selected' : '' }}>Danificado</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="observations" class="form-label fw-semibold">Observações</label>
                                <textarea name="observations" id="observations" rows="3" class="form-control">{{ old('observations', $devolution->observations) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('devolutions.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
