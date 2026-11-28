@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0">Editar Empréstimo #{{ $loan->id }}</h4>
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

                        <form action="{{ route('loans.update', $loan) }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Utilizador</label>
                                <input type="text" class="form-control" value="{{ $loan->user->name ?? 'N/D' }} ({{ $loan->user->email ?? '' }})" disabled>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Equipamento</label>
                                <input type="text" class="form-control" value="{{ $loan->equipment->name ?? 'N/D' }} ({{ $loan->serial_number }})" disabled>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-semibold">Data e Hora de Saída</label>
                                    <input type="datetime-local" class="form-control"
                                           value="{{ \Carbon\Carbon::parse($loan->borrowed_at)->format('Y-m-d\TH:i') }}" disabled>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="expected_return_at" class="form-label fw-semibold">Data Prevista de Devolução *</label>
                                    <input type="datetime-local" name="expected_return_at" id="expected_return_at" class="form-control"
                                           value="{{ old('expected_return_at', \Carbon\Carbon::parse($loan->expected_return_at)->format('Y-m-d\TH:i')) }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Estado do Empréstimo *</label>
                                <select name="status" id="status" class="form-select" required>
                                    <option value="active" {{ old('status', $loan->status) == 'active' ? 'selected' : '' }}>Ativo</option>
                                    <option value="returned" {{ old('status', $loan->status) == 'returned' ? 'selected' : '' }}>Devolvido</option>
                                    <option value="overdue" {{ old('status', $loan->status) == 'overdue' ? 'selected' : '' }}>Em Atraso</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('loans.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Guardar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
