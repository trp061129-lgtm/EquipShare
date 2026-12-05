@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">✏️ Editar Equipamento</h1>
                <p class="text-muted small">Atualize as informações do equipamento selecionado.</p>
            </div>
            <a href="{{ route('equipment.index') }}" class="btn btn-outline-secondary fw-semibold">
                ⬅️ Voltar à Lista
            </a>
        </div>

        <!-- Formulário -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold py-3">
                        📝 Formulário de Edição: {{ $equipment->name }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('equipment.update', $equipment->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <!-- Nome -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nome do Equipamento <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $equipment->name) }}" required autofocus>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Categoria -->
                            <div class="mb-3">
                                <label for="category" class="form-label fw-semibold">Categoria</label>
                                <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category" value="{{ old('category', $equipment->category) }}" placeholder="Ex: Audiovisual, Informática, Som...">
                                @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Número de Série -->
                            <div class="mb-3">
                                <label for="serial_number" class="form-label fw-semibold">Número de Série</label>
                                <input type="text" class="form-control-plaintext fw-semibold @error('serial_number') is-invalid @enderror" id="serial_number" name="serial_number" value="{{ $equipment->serial_number }}" readonly>
                                <div class="form-text">O número de série não pode ser alterado depois de criado.</div>
                                @error('serial_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Estado -->
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="available" {{ old('status', $equipment->status) === 'available' ? 'selected' : '' }}>Disponível</option>
                                    <option value="unavailable" {{ old('status', $equipment->status) === 'unavailable' ? 'selected' : '' }}>Indisponível</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Descrição -->
                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">Descrição</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Insira detalhes adicionais sobre o equipamento...">{{ old('description', $equipment->description) }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Botões de Ação -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('equipment.index') }}" class="btn btn-secondary fw-semibold">Cancelar</a>
                                <button type="submit" class="btn btn-primary fw-semibold">💾 Atualizar Equipamento</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
