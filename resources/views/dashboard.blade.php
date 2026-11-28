@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <!-- Cabeçalho de Boas-Vindas -->
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="fw-bold">Painel de Controlo - EquipShare</h1>
                <p class="text-muted">Bem-vindo(a), <strong>{{ auth()->user()->name ?? 'Visitante' }}</strong>! Aqui tens uma visão geral do sistema.</p>
            </div>
        </div>

        <!-- Cartões de Estatísticas / Resumo Dinâmicos -->
        <div class="row g-4 mb-5">
            <!-- Equipamentos Disponíveis -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title text-white-50">Equipamentos Disponíveis</h5>
                        <h2 class="fw-bold mb-0">{{ $availableEquipment }}</h2>
                        <small>Prontos para empréstimo</small>
                    </div>
                </div>
            </div>

            <!-- Reservas Pendentes -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-warning text-dark">
                    <div class="card-body">
                        <h5 class="card-title">Reservas Pendentes</h5>
                        <h2 class="fw-bold mb-0">{{ $pendingReservations }}</h2>
                        <small>A aguardar aprovação</small>
                    </div>
                </div>
            </div>

            <!-- Empréstimos Ativos -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title text-white-50">Empréstimos Ativos</h5>
                        <h2 class="fw-bold mb-0">{{ $activeLoans }}</h2>
                        <small>Equipamentos no exterior</small>
                    </div>
                </div>
            </div>

            <!-- Em Manutenção -->
            <div class="col-md-3">
                <div class="card border-0 shadow-sm bg-danger text-white">
                    <div class="card-body">
                        <h5 class="card-title text-white-50">Em Manutenção</h5>
                        <h2 class="fw-bold mb-0">{{ $maintenanceEquipment ?? 0 }}</h2>
                        <small>Indisponíveis temporariamente</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Secção de Atalhos Rápidos -->
        <div class="row">
            <div class="col-md-12">
                <h3 class="mb-3">Ações Rápidas</h3>
                <div class="list-group shadow-sm">
                    <a href="{{ route('equipment.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span>Consultar e Gerir Equipamentos</span>
                        <span class="badge bg-secondary rounded-pill">Ver</span>
                    </a>
                    <a href="{{ route('reservations.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span>Ver Pedidos de Reservas</span>
                        <span class="badge bg-secondary rounded-pill">Ver</span>
                    </a>
                    <a href="{{ route('loans.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span>Controlar Empréstimos Ativos</span>
                        <span class="badge bg-secondary rounded-pill">Ver</span>
                    </a>
                    <a href="{{ route('devolutions.index') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center py-3">
                        <span>Registar Devoluções</span>
                        <span class="badge bg-secondary rounded-pill">Ver</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
