@extends('layouts.app')

@section('title', 'Registar empréstimo')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('loans.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Empréstimos</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Registar empréstimo</h1>
            <p>Para quem levanta um equipamento sem reserva. Se houver reserva aprovada, registe o levantamento a partir dela.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('loans.store') }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>Não foi possível registar o empréstimo:
                            <ul class="mb-0 mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="user_id" class="form-label">Requisitante</label>
                        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                            <option value="">Escolha quem leva o equipamento</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="serial_number" class="form-label">Equipamento</label>
                        <select name="serial_number" id="serial_number" class="form-select @error('serial_number') is-invalid @enderror" required @disabled($equipment->isEmpty())>
                            <option value="">Escolha um equipamento disponível</option>
                            @foreach($equipment->groupBy('category') as $category => $items)
                                <optgroup label="{{ $category ?: 'Sem categoria' }}">
                                    @foreach($items as $item)
                                        <option value="{{ $item->serial_number }}" @selected(old('serial_number') == $item->serial_number)>{{ $item->name }} ({{ $item->serial_number }})</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @if($equipment->isEmpty())
                            <div class="form-text text-danger">Neste momento não há equipamentos disponíveis.</div>
                        @endif
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="borrowed_at" class="form-label">Levantado em</label>
                            <input type="datetime-local" name="borrowed_at" id="borrowed_at" class="form-control @error('borrowed_at') is-invalid @enderror"
                                   value="{{ old('borrowed_at', now()->format('Y-m-d\TH:i')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="expected_return_at" class="form-label">Entrega prevista</label>
                            <input type="datetime-local" name="expected_return_at" id="expected_return_at" class="form-control @error('expected_return_at') is-invalid @enderror"
                                   value="{{ old('expected_return_at', now()->addDays(3)->format('Y-m-d\TH:i')) }}" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('loans.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary" @disabled($equipment->isEmpty())>Registar empréstimo</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
