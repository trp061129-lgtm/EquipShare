@extends('layouts.app')

@section('title', 'Iniciar sessão')

@section('content')
    <div class="es-auth">
        <div class="card">
            <div class="card-body">
                <h1 class="h3 mb-1">Iniciar sessão</h1>
                <p class="text-muted mb-4">A EquipShare usa o Auth0 para iniciar sessão. Pode entrar com a sua conta Auth0 ou com uma conta Google.</p>

                <a href="{{ route('auth0.redirect') }}" class="btn btn-primary btn-lg w-100">Entrar com Auth0</a>
            </div>
        </div>

        <p class="text-center text-muted mt-3">
            Ainda não tem conta? Crie-a no ecrã do Auth0, em «Sign up».
        </p>
    </div>
@endsection
