@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0">Registar Devolução de Equipamento</h4>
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

                        <form action="{{ route('devolutions.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="loan_id" class="form-label fw-semibold">Empréstimo Ativo *</label>
                                <select name="loan_id" id="loan_id" class="form-select" required>
                                    <option value="">-- Seleciona o empréstimo a devolver --</option>
                                    @foreach($activeLoans as $loan)
                                        <option value="{{ $loan->id }}" {{ old('loan_id') == $loan->id ? 'selected' : '' }}>
                                            #{{ $loan->id }} - {{ $loan->equipment->name ?? 'Equipamento' }} ({{ $loan->serial_number }}) | Utilizador: {{ $loan->user->name ?? 'N/D' }}
                                        </option>
                                    @endforeach
                                </select>
                                @if($activeLoans->isEmpty())
                                    <small class="text-danger">Não existem empréstimos ativos para devolver de momento.</small>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="returned_at" class="form-label fw-semibold">Data e Hora da Devolução *</label>
                                    <input type="datetime-local" name="returned_at" id="returned_at" class="form-control"
                                           value="{{ old('returned_at', now()->format('Y-m-d\TH:i')) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="condition_on_return" class="form-label fw-semibold">Condição na Devolução *</label>
                                    <select name="condition_on_return" id="condition_on_return" class="form-select" required>
                                        <option value="good" {{ old('condition_on_return') == 'good' ? 'selected' : '' }}>Bom Estado (Fica disponível)</option>
                                        <option value="maintenance" {{ old('condition_on_return') == 'maintenance' ? 'selected' : '' }}>Precisa de Manutenção (Fica indisponível)</option>
                                        <option value="damaged" {{ old('condition_on_return') == 'damaged' ? 'selected' : '' }}>Danificado (Fica indisponível)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="observations" class="form-label fw-semibold">Observações</label>
                                <textarea name="observations" id="observations" rows="3" class="form-control" placeholder="Notas sobre o estado do equipamento ou eventuais danos...">{{ old('observations') }}</textarea>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('devolutions.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Confirmar Devolução</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
