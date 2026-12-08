@extends('layouts.app')

@section('title', 'Painel de controlo')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>Painel de controlo</h1>
            <p>Estado dos equipamentos e o que espera por decisão, {{ now()->format('d/m/Y') }}.</p>
        </div>
    </div>

    <!-- Números do dia: cada um leva à lista onde se trata -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl">
            <a href="{{ route('reservations.index') }}" class="card h-100 text-decoration-none es-metrica {{ $pendingReservations > 0 ? 'es-metrica-atencao' : '' }}">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $pendingReservations }}</span>
                    <span class="es-metrica-nome">Reservas por aprovar</span>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl">
            <a href="{{ route('loans.index') }}" class="card h-100 text-decoration-none es-metrica {{ $overdueLoans > 0 ? 'es-metrica-alerta' : '' }}">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $overdueLoans }}</span>
                    <span class="es-metrica-nome">Empréstimos em atraso</span>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl">
            <a href="{{ route('loans.index') }}" class="card h-100 text-decoration-none es-metrica">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $activeLoans }}</span>
                    <span class="es-metrica-nome">Empréstimos dentro do prazo</span>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl">
            <a href="{{ route('unavailabilities.index') }}" class="card h-100 text-decoration-none es-metrica">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $maintenanceEquipment }}</span>
                    <span class="es-metrica-nome">Em manutenção</span>
                </div>
            </a>
        </div>
        <div class="col-sm-6 col-xl">
            <a href="{{ route('equipment.index', ['status' => 'available']) }}" class="card h-100 text-decoration-none es-metrica">
                <div class="card-body">
                    <span class="es-metrica-valor">{{ $availableEquipment }}</span>
                    <span class="es-metrica-nome">Disponíveis agora</span>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Ocupação por categoria -->
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-1">Ocupação por categoria</h2>
                    <p class="text-muted small mb-3">Equipamentos emprestados, em manutenção ou retirados, face ao total da categoria.</p>

                    @forelse($categories as $category)
                        @php
                            $inUse = $category->total - (int) $category->available;
                            $rate = $category->total > 0 ? round($inUse / $category->total * 100) : 0;
                        @endphp
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span><i class="bi {{ \App\Models\Equipment::iconForCategory($category->category) }} me-2 text-primary" aria-hidden="true"></i>{{ $category->category }}</span>
                                <span class="text-muted">{{ $inUse }} de {{ $category->total }} ({{ $rate }}%)</span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="Ocupação de {{ $category->category }}" aria-valuenow="{{ $rate }}" aria-valuemin="0" aria-valuemax="100" style="height: .5rem;">
                                <div class="progress-bar" style="width: {{ $rate }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Ainda não há equipamentos no catálogo.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Atalhos -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h5 mb-3">Atalhos</h2>
                    <div class="list-group list-group-flush">
                        <a href="{{ route('loans.create') }}" class="list-group-item list-group-item-action px-0">
                            <i class="bi bi-box-arrow-up-right me-2 text-primary" aria-hidden="true"></i>Registar um empréstimo
                        </a>
                        <a href="{{ route('devolutions.create') }}" class="list-group-item list-group-item-action px-0">
                            <i class="bi bi-arrow-return-left me-2 text-primary" aria-hidden="true"></i>Registar uma devolução
                        </a>
                        <a href="{{ route('unavailabilities.create') }}" class="list-group-item list-group-item-action px-0">
                            <i class="bi bi-tools me-2 text-primary" aria-hidden="true"></i>Registar uma avaria ou manutenção
                        </a>
                        <a href="{{ route('equipment.create') }}" class="list-group-item list-group-item-action px-0">
                            <i class="bi bi-plus-lg me-2 text-primary" aria-hidden="true"></i>Acrescentar um equipamento
                        </a>
                        <a href="{{ route('users.create') }}" class="list-group-item list-group-item-action px-0">
                            <i class="bi bi-person-plus me-2 text-primary" aria-hidden="true"></i>Criar conta de administrador ou gestor
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
