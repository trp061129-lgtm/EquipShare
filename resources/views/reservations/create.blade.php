@extends('layouts.app')

@section('title', 'Pedir reserva')

@section('content')
    @php
        // Equipamento vindo da página do equipamento (?serial_number=...)
        $selectedEquipment = $equipment->firstWhere('serial_number', $selectedSerialNumber);
    @endphp

    <nav aria-label="Caminho" class="mb-2">
        @if($selectedEquipment)
            <a href="{{ route('equipment.show', $selectedEquipment->id) }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>{{ $selectedEquipment->name }}</a>
        @else
            <a href="{{ route('equipment.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Catálogo de equipamentos</a>
        @endif
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Pedir reserva</h1>
            <p>Indique as datas em que precisa do equipamento. O pedido fica pendente até ser aprovado pelos serviços.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('reservations.store') }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf

                    <!-- Equipamento -->
                    <div class="mb-4">
                        @if($selectedEquipment)
                            <span class="form-label d-block">Equipamento</span>
                            <div class="d-flex align-items-center gap-3 p-3 border rounded-3 bg-white">
                                <span class="es-cat-icone" aria-hidden="true"><i class="bi {{ $selectedEquipment->categoryIcon() }}"></i></span>
                                <div>
                                    <strong>{{ $selectedEquipment->name }}</strong>
                                    <div class="small text-muted">{{ $selectedEquipment->category }}, <code>{{ $selectedEquipment->serial_number }}</code></div>
                                </div>
                            </div>
                            <input type="hidden" name="serial_number" value="{{ $selectedEquipment->serial_number }}">
                        @else
                            <label for="serial_number" class="form-label">Equipamento</label>
                            <select name="serial_number" id="serial_number" class="form-select @error('serial_number') is-invalid @enderror" required>
                                <option value="">Escolha um equipamento disponível</option>
                                @foreach($equipment->groupBy('category') as $category => $items)
                                    <optgroup label="{{ $category ?: 'Sem categoria' }}">
                                        @foreach($items as $item)
                                            <option value="{{ $item->serial_number }}" @selected(old('serial_number') == $item->serial_number)>
                                                {{ $item->name }} ({{ $item->serial_number }})
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        @endif
                    </div>

                    <!-- Datas -->
                    <div class="row g-3 mb-1">
                        <div class="col-sm-6">
                            <label for="requested_start_date" class="form-label">De</label>
                            <input type="date" name="requested_start_date" id="requested_start_date"
                                   class="form-control @error('requested_start_date') is-invalid @enderror"
                                   value="{{ old('requested_start_date') }}" min="{{ date('Y-m-d') }}" required>
                            @error('requested_start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="requested_end_date" class="form-label">Até</label>
                            <input type="date" name="requested_end_date" id="requested_end_date"
                                   class="form-control @error('requested_end_date') is-invalid @enderror"
                                   value="{{ old('requested_end_date') }}" min="{{ date('Y-m-d') }}" required>
                            @error('requested_end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <p class="form-text mb-4">A data de fim tem de ser posterior à de início. Se o equipamento já estiver reservado nessas datas, o pedido é recusado.</p>

                    <!-- Observações -->
                    <div class="mb-4">
                        <label for="notes" class="form-label">Observações <span class="fw-normal text-muted">(opcional)</span></label>
                        <textarea name="notes" id="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                                  placeholder="Ex.: para a aula prática de Biologia Marinha, no Campus da Horta">{{ old('notes') }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('reservations.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Enviar pedido de reserva</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
