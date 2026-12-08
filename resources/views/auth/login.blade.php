@extends('layouts.app')

@section('title', 'Iniciar sessão')

@section('content')
    <div class="es-auth">
        <div class="card">
            <div class="card-body">
                <h1 class="h3 mb-1">Iniciar sessão</h1>
                <p class="text-muted mb-4">Entre com o email e a palavra-passe da sua conta EquipShare.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                               value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nome@uac.pt">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Palavra-passe</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                               required autocomplete="current-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Manter a sessão iniciada neste computador</label>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Iniciar sessão</button>
                </form>
            </div>
        </div>

        <p class="text-center text-muted mt-3">
            Ainda não tem conta? <a href="{{ route('register') }}">Criar conta</a>
        </p>
    </div>
@endsection
