@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0">Registar Indisponibilidade / Manutenção</h4>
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

                        <form action="{{ route('unavailabilities.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="serial_number" class="form-label fw-semibold">Equipamento *</label>
                                <select name="serial_number" id="serial_number" class="form-select" required>
                                    <option value="">-- Seleciona um equipamento --</option>
                                    @foreach($equipment as $item)
                                        <option value="{{ $item->serial_number }}" {{ old('serial_number') == $item->serial_number ? 'selected' : '' }}>
                                            {{ $item->name }} ({{ $item->serial_number }}) - Estado: {{ $item->status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="reason" class="form-label fw-semibold">Motivo *</label>
                                <select name="reason" id="reason" class="form-select" required>
                                    <option value="maintenance" {{ old('reason') == 'maintenance' ? 'selected' : '' }}>Manutenção</option>
                                    <option value="damaged" {{ old('reason') == 'damaged' ? 'selected' : '' }}>Danificado</option>
                                    <option value="lost" {{ old('reason') == 'lost' ? 'selected' : '' }}>Perdido</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Descrição / Detalhes</label>
                                <textarea name="description" id="description" rows="3" class="form-control" placeholder="Descreve o problema ou intervenção a realizar...">{{ old('description') }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_date" class="form-label fw-semibold">Data e Hora de Início *</label>
                                    <input type="datetime-local" name="start_date" id="start_date" class="form-control" value="{{ old('start_date', now()->format('Y-m-d\TH:i')) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="end_date" class="form-label fw-semibold">Data e Hora de Fim (Opcional)</label>
                                    <input type="datetime-local" name="end_date" id="end_date" class="form-control" value="{{ old('end_date') }}">
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('unavailabilities.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar Registo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
