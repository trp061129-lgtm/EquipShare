@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="fw-bold mb-0">Registar Novo Empréstimo</h4>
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

                        <form action="{{ route('loans.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="user_id" class="form-label fw-semibold">Utilizador *</label>
                                <select name="user_id" id="user_id" class="form-select" required>
                                    <option value="">-- Seleciona um utilizador --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="serial_number" class="form-label fw-semibold">Equipamento Disponível *</label>
                                <select name="serial_number" id="serial_number" class="form-select" required>
                                    <option value="">-- Seleciona um equipamento --</option>
                                    @foreach($equipment as $item)
                                        <option value="{{ $item->serial_number }}" {{ old('serial_number') == $item->serial_number ? 'selected' : '' }}>
                                            {{ $item->name }} ({{ $item->serial_number }})
                                        </option>
                                    @endforeach
                                </select>
                                @if($equipment->isEmpty())
                                    <small class="text-danger">Não existem equipamentos disponíveis de momento.</small>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="borrowed_at" class="form-label fw-semibold">Data e Hora de Saída *</label>
                                    <input type="datetime-local" name="borrowed_at" id="borrowed_at" class="form-control"
                                           value="{{ old('borrowed_at', now()->format('Y-m-d\TH:i')) }}" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="expected_return_at" class="form-label fw-semibold">Data Prevista de Devolução *</label>
                                    <input type="datetime-local" name="expected_return_at" id="expected_return_at" class="form-control"
                                           value="{{ old('expected_return_at', now()->addDays(3)->format('Y-m-d\TH:i')) }}" required>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <a href="{{ route('loans.index') }}" class="btn btn-secondary">Cancelar</a>
                                <button type="submit" class="btn btn-primary">Registar Empréstimo</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
