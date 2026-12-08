@extends('layouts.app')

@section('title', $equipment->name)

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('equipment.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Catálogo de equipamentos</a>
    </nav>

    <div class="row g-4">
        <!-- Informação do equipamento -->
        <div class="col-lg-8">
            <div class="card">
                @if($equipment->imageUrl())
                    <img src="{{ $equipment->imageUrl() }}" alt="Fotografia de {{ $equipment->name }}" class="es-show-foto">
                @endif
                <div class="card-body p-4">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        @unless($equipment->imageUrl())
                            <span class="es-cat-icone lg" aria-hidden="true"><i class="bi {{ $equipment->categoryIcon() }}"></i></span>
                        @endunless
                        <div>
                            <h1 class="h2 mb-1">{{ $equipment->name }}</h1>
                            <span class="{{ $equipment->statusClass() }}">{{ $equipment->statusLabel() }}</span>
                        </div>
                    </div>

                    <p class="fs-5 mb-4" style="max-width: 65ch;">
                        {{ $equipment->description ?: 'Este equipamento ainda não tem descrição.' }}
                    </p>

                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted fw-normal">Categoria</dt>
                        <dd class="col-sm-8">{{ $equipment->category ?? 'Sem categoria' }}</dd>

                        <dt class="col-sm-4 text-muted fw-normal">Número de série</dt>
                        <dd class="col-sm-8 mb-0"><code>{{ $equipment->serial_number }}</code></dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Reservar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h5">Reservar</h2>

                    @auth
                        @if($equipment->isAvailable())
                            <p class="text-muted">Está disponível. Escolha as datas no pedido de reserva.</p>
                            <a href="{{ route('reservations.create', ['serial_number' => $equipment->serial_number]) }}" class="btn btn-primary w-100">
                                <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i>Pedir reserva
                            </a>
                        @elseif($equipment->status === 'unavailable')
                            <p class="text-muted mb-0">Este equipamento foi retirado de circulação e não pode ser reservado.</p>
                        @else
                            <p class="text-muted mb-0">Está {{ mb_strtolower($equipment->statusLabel()) }} neste momento. Volte a consultar mais tarde ou escolha outro equipamento da mesma categoria.</p>
                        @endif
                    @else
                        <p class="text-muted">Inicie sessão com a sua conta da universidade para pedir a reserva.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary w-100">Iniciar sessão para reservar</a>
                    @endauth
                </div>
            </div>

            <!-- Gestão (apenas Administradores) -->
            @if(auth()->check() && auth()->user()->isAdmin())
                <div class="card mt-3">
                    <div class="card-body p-4">
                        <h2 class="h6">Gestão</h2>
                        <div class="d-flex gap-2">
                            <a href="{{ route('equipment.edit', $equipment->id) }}" class="btn btn-outline-primary flex-grow-1">
                                <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
                            </a>
                            <form action="{{ route('equipment.destroy', $equipment->id) }}" method="POST" onsubmit="return confirm('Apagar este equipamento? As reservas e os empréstimos associados também são apagados.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash3 me-1" aria-hidden="true"></i>Apagar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
