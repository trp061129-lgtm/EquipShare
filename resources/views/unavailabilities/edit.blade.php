@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0">Editar Indisponibilidade #{{ $unavailability->id }}</h4>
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

                        <form action="{{ route('unavailabilities.update', $unavailability) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Equipamento</label>
                                <input type="text" class="form-control" value="{{ $unavailability->equipment->name ?? '' }} ({{ $unavailability->serial_number }})" disabled>
                            </div>

                            <div class="mb-3">
                                <label for="reason" class="form-label fw-semibold">Motivo *</label>
                                <select name="reason" id="reason" class="form-select" required>
                                    <option value="maintenance" {{ old('reason', $unavailability->reason) == 'maintenance' ? 'selected' : '' }}>Manutenção</option>
                                    <option value="damaged" {{ old('reason', $unavailability->reason) == 'damaged' ? 'selected' : '' }}>Danificado</option>
                                    <option value="lost" {{ old('reason', $unavailability->reason) == 'lost' ? 'selected' : '' }}>Perdido</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Descrição / Detalhes</label>
                                <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $unavailability->description) }}</textarea>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="start_date" class="form-label fw-semibold">Data e Hora de Início *</label>
                                    <input type="datetime-local" name="start_date" id="start_date" class="form-control"
                                           value="{{ old('start_date', \Carbon\Carbon::parse($unavailability->start_date)->format('Y-m-d\TH:i')) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="end_date" class="form-label fw-semibold">Data e Hora de Fim (Opcional)</label>
                                    <input type="datetime-local" name="end_date" id="end_date" class="form-control"
                                           value="{{ old('end_date', $unavailability->end_date ? \Carbon\Carbon::parse($unavailability->end_date)->format('Y-m-d\TH:i') : '') }}">
                                    <small class="text-muted">Se preencheres uma data/hora igual ou anterior à atual, o equipamento volta a ficar disponível.</small>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('unavailabilities.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Atualizar Registo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
