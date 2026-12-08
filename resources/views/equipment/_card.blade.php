{{-- Cartão de um equipamento (página inicial e catálogo). Recebe $equipment e, opcionalmente, $headingLevel (2 ou 3). --}}
@php($tag = 'h' . ($headingLevel ?? 3))
<article class="es-equip">
    @if($equipment->imageUrl())
        <div class="es-equip-foto">
            <img src="{{ $equipment->imageUrl() }}" alt="" loading="lazy">
            <span class="{{ $equipment->statusClass() }}">{{ $equipment->statusLabel() }}</span>
        </div>
    @else
        <div class="d-flex align-items-start justify-content-between gap-2">
            <span class="es-cat-icone" aria-hidden="true"><i class="bi {{ $equipment->categoryIcon() }}"></i></span>
            <span class="{{ $equipment->statusClass() }}">{{ $equipment->statusLabel() }}</span>
        </div>
    @endif

    <{{ $tag }}>
        <a href="{{ route('equipment.show', $equipment->id) }}">{{ $equipment->name }}</a>
    </{{ $tag }}>
    <p class="mb-2">{{ Str::limit($equipment->description, 120) }}</p>

    <div class="es-equip-rodape">
        <span class="text-muted small">{{ $equipment->category ?? 'Sem categoria' }}</span>
        <code>{{ $equipment->serial_number }}</code>
    </div>
</article>
