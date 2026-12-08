{{-- Campos do formulário de equipamento (criar e editar). Recebe $equipment (ou null) e $categories. --}}
<div class="mb-3">
    <label for="name" class="form-label">Nome <span class="text-danger" aria-hidden="true">*</span></label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
           value="{{ old('name', $equipment?->name) }}" required maxlength="255" placeholder="Ex.: Projetor portátil Full HD">
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label for="category" class="form-label">Categoria</label>
        <input type="text" class="form-control @error('category') is-invalid @enderror" id="category" name="category"
               value="{{ old('category', $equipment?->category) }}" list="categorias-existentes" aria-describedby="category-ajuda">
        <datalist id="categorias-existentes">
            @foreach($categories as $cat)
                <option value="{{ $cat }}">
            @endforeach
        </datalist>
        <div id="category-ajuda" class="form-text">Escolha uma categoria existente para o equipamento aparecer junto dos outros.</div>
        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="serial_number" class="form-label">Número de série @unless($equipment)<span class="text-danger" aria-hidden="true">*</span>@endunless</label>
        @if($equipment)
            <input type="text" class="form-control-plaintext fw-bold @error('serial_number') is-invalid @enderror" id="serial_number" name="serial_number"
                   value="{{ $equipment->serial_number }}" readonly aria-describedby="serial-ajuda">
            <div id="serial-ajuda" class="form-text">O número de série não pode ser alterado depois de criado.</div>
        @else
            <input type="text" class="form-control @error('serial_number') is-invalid @enderror" id="serial_number" name="serial_number"
                   value="{{ old('serial_number') }}" required maxlength="255" placeholder="Ex.: UAC-AV-006" aria-describedby="serial-ajuda">
            <div id="serial-ajuda" class="form-text">Identifica o equipamento nas reservas e nos empréstimos. Não pode ser alterado depois.</div>
        @endif
        @error('serial_number')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-3">
    <label for="status" class="form-label">Estado <span class="text-danger" aria-hidden="true">*</span></label>
    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required aria-describedby="status-ajuda">
        <option value="available" @selected(old('status', $equipment?->status) !== 'unavailable')>Disponível</option>
        <option value="unavailable" @selected(old('status', $equipment?->status) === 'unavailable')>Indisponível (retirado de circulação)</option>
    </select>
    <div id="status-ajuda" class="form-text">«Emprestado» e «Em manutenção» são definidos automaticamente pelos empréstimos e pela manutenção.</div>
    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Fotografia <span class="fw-normal text-muted">(opcional)</span></label>
    @if($equipment?->imageUrl())
        <div class="d-flex align-items-center gap-3 mb-2">
            <img src="{{ $equipment->imageUrl() }}" alt="Fotografia atual de {{ $equipment->name }}" class="es-form-foto">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1" @checked(old('remove_image'))>
                <label class="form-check-label" for="remove_image">Remover a fotografia atual</label>
            </div>
        </div>
    @endif
    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
           accept="image/jpeg,image/png,image/webp" aria-describedby="image-ajuda">
    <div id="image-ajuda" class="form-text">
        JPG, PNG ou WebP, até 2 MB.
        @if($equipment?->imageUrl())
            Uma fotografia nova substitui a atual.
        @else
            Sem fotografia, o catálogo mostra o ícone da categoria.
        @endif
    </div>
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label">Descrição</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5"
              aria-describedby="description-ajuda">{{ old('description', $equipment?->description) }}</textarea>
    <div id="description-ajuda" class="form-text">O que é, o que inclui, para que serve e em que campus se levanta.</div>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
