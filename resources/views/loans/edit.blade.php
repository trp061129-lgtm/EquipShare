@extends('layouts.app')

@section('title', 'Editar empréstimo #' . $loan->id)

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('loans.show', $loan) }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Empréstimo #{{ $loan->id }}</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Editar empréstimo #{{ $loan->id }}</h1>
            <p>Pode prolongar a data de entrega ou corrigir o estado. Para dar o equipamento como devolvido, registe a devolução.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('loans.update', $loan) }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>Não foi possível guardar:
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <dl class="row mb-4">
                        <dt class="col-sm-4 text-muted fw-normal">Equipamento</dt>
                        <dd class="col-sm-8">{{ $loan->equipment->name ?? 'Equipamento removido' }} <code>{{ $loan->serial_number }}</code></dd>
                        <dt class="col-sm-4 text-muted fw-normal">Requisitante</dt>
                        <dd class="col-sm-8">{{ $loan->user->name ?? 'Utilizador removido' }}</dd>
                        <dt class="col-sm-4 text-muted fw-normal">Levantado em</dt>
                        <dd class="col-sm-8 mb-0">{{ $loan->borrowed_at->format('d/m/Y H:i') }}</dd>
                    </dl>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="expected_return_at" class="form-label">Entrega prevista</label>
                            <input type="datetime-local" name="expected_return_at" id="expected_return_at" class="form-control @error('expected_return_at') is-invalid @enderror"
                                   value="{{ old('expected_return_at', $loan->expected_return_at->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Estado</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="active" @selected(old('status', $loan->status) == 'active')>A decorrer</option>
                                <option value="overdue" @selected(old('status', $loan->status) == 'overdue')>Em atraso</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('loans.show', $loan) }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
