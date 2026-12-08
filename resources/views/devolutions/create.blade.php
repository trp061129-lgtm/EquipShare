@extends('layouts.app')

@section('title', 'Registar devolução')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('devolutions.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Devoluções</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Registar devolução</h1>
            <p>Confira o equipamento antes de o receber. Se vier danificado ou a precisar de manutenção, fica automaticamente em manutenção.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('devolutions.store') }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>Não foi possível registar a devolução:
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="loan_id" class="form-label">Empréstimo</label>
                        <select name="loan_id" id="loan_id" class="form-select @error('loan_id') is-invalid @enderror" required @disabled($activeLoans->isEmpty())>
                            <option value="">Escolha o empréstimo a fechar</option>
                            @foreach($activeLoans as $loan)
                                <option value="{{ $loan->id }}" @selected(old('loan_id', request('loan_id')) == $loan->id)>
                                    #{{ $loan->id }}, {{ $loan->equipment->name ?? 'Equipamento' }} ({{ $loan->serial_number }}), {{ $loan->user->name ?? 'sem requisitante' }}{{ $loan->status === 'overdue' ? ', em atraso' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @if($activeLoans->isEmpty())
                            <div class="form-text">Não há empréstimos em aberto.</div>
                        @endif
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="returned_at" class="form-label">Devolvido em</label>
                            <input type="datetime-local" name="returned_at" id="returned_at" class="form-control @error('returned_at') is-invalid @enderror"
                                   value="{{ old('returned_at', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="condition_on_return" class="form-label">Condição</label>
                            <select name="condition_on_return" id="condition_on_return" class="form-select @error('condition_on_return') is-invalid @enderror" required>
                                <option value="good" @selected(old('condition_on_return') == 'good')>Bom estado (fica disponível)</option>
                                <option value="maintenance" @selected(old('condition_on_return') == 'maintenance')>Precisa de manutenção (fica em manutenção)</option>
                                <option value="damaged" @selected(old('condition_on_return') == 'damaged')>Danificado (fica em manutenção)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="observations" class="form-label">Observações <span class="fw-normal text-muted">(opcional)</span></label>
                        <textarea name="observations" id="observations" rows="3" class="form-control"
                                  placeholder="Ex.: falta o cabo HDMI; lente com risco no canto superior">{{ old('observations') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('devolutions.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary" @disabled($activeLoans->isEmpty())>Registar devolução</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
