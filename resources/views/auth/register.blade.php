@extends('layouts.app')

@section('title', 'Criar conta')

@section('content')
    <div class="es-auth">
        <div class="card">
            <div class="card-body">
                <h1 class="h3 mb-1">Criar conta</h1>
                <p class="text-muted mb-4">Para estudantes, docentes e funcionários da Universidade dos Açores.</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
                               value="{{ old('name') }}" required autofocus autocomplete="name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
                               value="{{ old('email') }}" required autocomplete="email" placeholder="nome@uac.pt">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Palavra-passe</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password"
                               required autocomplete="new-password" aria-describedby="password-ajuda">
                        <div id="password-ajuda" class="form-text">Pelo menos 8 caracteres.</div>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label">Repetir a palavra-passe</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation"
                               required autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">Criar conta</button>
                </form>
            </div>
        </div>

        <p class="text-center text-muted mt-3">
            Já tem conta? <a href="{{ route('login') }}">Iniciar sessão</a>
        </p>
    </div>
@endsection
