@extends('layouts.app')

@section('title', 'Editar devolução #' . $devolution->id)

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('devolutions.show', $devolution) }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Devolução #{{ $devolution->id }}</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Editar devolução #{{ $devolution->id }}</h1>
            <p>Corrija a condição registada ou as observações. A data e o empréstimo não se alteram.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('devolutions.update', $devolution) }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf
                    @method('PUT')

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
                        <dd class="col-sm-8">{{ $devolution->loan->equipment->name ?? 'Equipamento removido' }} <code>{{ $devolution->loan->serial_number ?? '' }}</code></dd>
                        <dt class="col-sm-4 text-muted fw-normal">Empréstimo</dt>
                        <dd class="col-sm-8">#{{ $devolution->loan_id }}</dd>
                        <dt class="col-sm-4 text-muted fw-normal">Devolvido em</dt>
                        <dd class="col-sm-8 mb-0">{{ $devolution->returned_at->format('d/m/Y H:i') }}</dd>
                    </dl>

                    <div class="mb-3">
                        <label for="condition_on_return" class="form-label">Condição</label>
                        <select name="condition_on_return" id="condition_on_return" class="form-select" required>
                            <option value="good" @selected(old('condition_on_return', $devolution->condition_on_return) == 'good')>Bom estado</option>
                            <option value="maintenance" @selected(old('condition_on_return', $devolution->condition_on_return) == 'maintenance')>Precisa de manutenção</option>
                            <option value="damaged" @selected(old('condition_on_return', $devolution->condition_on_return) == 'damaged')>Danificado</option>
                        </select>
                        <div class="form-text">Mudar a condição aqui não abre nem fecha indisponibilidades. Para isso, use a página Manutenção.</div>
                    </div>

                    <div class="mb-4">
                        <label for="observations" class="form-label">Observações</label>
                        <textarea name="observations" id="observations" rows="3" class="form-control">{{ old('observations', $devolution->observations) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('devolutions.show', $devolution) }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
