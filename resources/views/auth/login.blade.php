@extends('layouts.app')

@section('content')
    <div class="row justify-content-center align-items-center my-5">
        <div class="col-md-5">
            <div class="card border-0 shadow-lg rounded-3">
                <div class="card-body p-4 p-sm-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold">Iniciar Sessão</h3>
                        <p class="text-muted">Introduza as suas credenciais para aceder ao EquipShare</p>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Endereço de Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label font-weight-bold">Endereço de Email</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="exemplo@dominio.com">
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- Palavra-passe -->
                        <div class="mb-3">
                            <label for="password" class="form-label font-weight-bold">Palavra-passe</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required placeholder="••••••••">
                            @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <!-- Lembrar-me -->
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember">Lembrar-me neste dispositivo</label>
                        </div>

                        <!-- Botão de Submissão -->
                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-primary btn-lg fw-bold">Entrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
