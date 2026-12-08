@extends('layouts.app')

@section('title', 'Registar indisponibilidade')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('unavailabilities.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Manutenção</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Registar indisponibilidade</h1>
            <p>Retira o equipamento das reservas durante o período indicado.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('unavailabilities.store') }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf

                    <div class="mb-3">
                        <label for="serial_number" class="form-label">Equipamento</label>
                        <select name="serial_number" id="serial_number" class="form-select @error('serial_number') is-invalid @enderror" required>
                            <option value="">Escolha o equipamento</option>
                            @foreach($equipment->groupBy('category') as $category => $items)
                                <optgroup label="{{ $category ?: 'Sem categoria' }}">
                                    @foreach($items as $item)
                                        <option value="{{ $item->serial_number }}" @selected(old('serial_number') == $item->serial_number)>
                                            {{ $item->name }} ({{ $item->serial_number }}), {{ mb_strtolower($item->statusLabel()) }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('serial_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    @include('unavailabilities._fields', ['unavailability' => null])

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('unavailabilities.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Registar indisponibilidade</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
