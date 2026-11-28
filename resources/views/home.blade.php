@extends('layouts.app')

@section('content')
    <!-- Secção Hero / Apresentação -->
    <div class="p-5 mb-4 bg-primary text-white rounded-3 shadow-sm">
        <div class="container-fluid py-3">
            <h1 class="display-5 fw-bold">Bem-vindo ao EquipShare</h1>
            <p class="col-md-8 fs-4">
                A plataforma ideal para consulta, gestão e controlo de reservas e empréstimos de equipamentos de forma simples e rápida.
            </p>
            <div class="mt-4">
                @auth
                    <!-- O botão do Dashboard aparece apenas se for Administrador -->
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg fw-bold text-primary">Ir para o Dashboard</a>
                    @else
                        <!-- O que um utilizador normal vê ao iniciar sessão (ex: ver equipamentos) -->
                        <a href="{{ route('equipment.index') }}" class="btn btn-light btn-lg fw-bold text-primary">Ver Equipamentos</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-lg fw-bold text-primary me-2">Iniciar Sessão</a>
                    <a href="{{ route('equipment.index') }}" class="btn btn-outline-light btn-lg">Ver Equipamentos</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Destaques de Equipamentos Disponíveis -->
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h2>Equipamentos em Destaque</h2>
            <a href="{{ route('equipment.index') }}" class="btn btn-outline-primary">Ver Todos</a>
        </div>
    </div>

    <div class="row g-4">
        @forelse($featuredEquipment as $item)
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-info mb-2">{{ $item->category ?? 'Geral' }}</span>
                        <h5 class="card-title fw-bold">{{ $item->name }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($item->description, 90) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center pb-3">
                        <span class="badge bg-success">Disponível</span>
                        <a href="{{ route('equipment.show', $item->id) }}" class="btn btn-sm btn-primary">Ver Detalhes</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="alert alert-info">Nenhum equipamento disponível de momento.</div>
            </div>
        @endforelse
    </div>
@endsection
