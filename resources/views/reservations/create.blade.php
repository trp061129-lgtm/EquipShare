@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Cabeçalho -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 fw-bold text-dark mb-0">📅 Nova Reserva</h1>
                        <p class="text-muted small">Preencha os dados abaixo para solicitar a reserva de um equipamento.</p>
                    </div>
                    <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary btn-sm">
                        ⬅️ Voltar
                    </a>
                </div>

                <!-- Exibir erros de validação, se houver -->
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulário -->
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <form action="{{ route('reservations.store') }}" method="POST">
                            @csrf

                            <!-- Equipamento Selecionado (Fixo / Bloqueado) -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Equipamento a Reservar</label>

                                @php
                                    // Encontra o equipamento correspondente ao serial_number recebido
                                    $selectedEquipment = $equipment->firstWhere('serial_number', $selectedSerialNumber);
                                @endphp

                                @if($selectedEquipment)
                                    <!-- Mostra o nome de forma bonita e fixa para o utilizador ver -->
                                    <div class="p-3 bg-light border rounded text-dark fw-semibold">
                                        📦 {{ $selectedEquipment->name }}
                                        <span class="text-muted fw-normal">({{ $selectedEquipment->category }})</span>
                                        <code class="ms-2">S/N: {{ $selectedEquipment->serial_number }}</code>
                                    </div>

                                    <!-- Campo oculto para enviar o serial_number no POST -->
                                    <input type="hidden" name="serial_number" value="{{ $selectedEquipment->serial_number }}">
                                @else
                                    <!-- Caso venha sem equipamento pré-selecionado, mostra o select normal -->
                                    <select name="serial_number" id="serial_number" class="form-select @error('serial_number') is-invalid @enderror" required>
                                        <option value="">Selecione um equipamento...</option>
                                        @foreach($equipment as $item)
                                            <option value="{{ $item->serial_number }}" {{ old('serial_number') == $item->serial_number ? 'selected' : '' }}>
                                                {{ $item->name }} ({{ $item->category }}) - S/N: {{ $item->serial_number }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('serial_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                @endif
                            </div>

                            <!-- Data de Início -->
                            <div class="mb-3">
                                <label for="requested_start_date" class="form-label fw-semibold">Data de Início Pretendida</label>
                                <input type="date"
                                       name="requested_start_date"
                                       id="requested_start_date"
                                       class="form-control @error('requested_start_date') is-invalid @enderror"
                                       value="{{ old('requested_start_date') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('requested_start_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Data de Fim -->
                            <div class="mb-3">
                                <label for="requested_end_date" class="form-label fw-semibold">Data de Fim Pretendida</label>
                                <input type="date"
                                       name="requested_end_date"
                                       id="requested_end_date"
                                       class="form-control @error('requested_end_date') is-invalid @enderror"
                                       value="{{ old('requested_end_date') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('requested_end_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Notas / Observações -->
                            <div class="mb-4">
                                <label for="notes" class="form-label fw-semibold">Observações (Opcional)</label>
                                <textarea name="notes"
                                          id="notes"
                                          rows="3"
                                          class="form-control @error('notes') is-invalid @enderror"
                                          placeholder="Indique alguma justificação ou detalhe relevante para a reserva...">{{ old('notes') }}</textarea>
                                @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Botões de Ação -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('reservations.index') }}" class="btn btn-light border">Cancelar</a>
                                <button type="submit" class="btn btn-primary fw-semibold px-4">Submeter Reserva</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
