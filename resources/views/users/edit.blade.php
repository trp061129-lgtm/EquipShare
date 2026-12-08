@extends('layouts.app')

@section('title', 'O meu perfil')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>O meu perfil</h1>
            <p>Os seus dados de acesso ao EquipShare.</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('users.update', $user->id) }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf
                    @method('PUT')

                    <h2 class="h5 mb-3">Dados pessoais</h2>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <h2 class="h5 mb-1">Palavra-passe</h2>
                    <p class="text-muted small mb-3">Deixe em branco para manter a atual.</p>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Nova palavra-passe</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" autocomplete="new-password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Repetir a nova palavra-passe</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                        </div>
                    </div>

                    <h2 class="h5 mb-3">Segurança</h2>
                    <div class="mb-4">
                        <input type="hidden" name="two_factor_enabled" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="two_factor_enabled" name="two_factor_enabled" value="1"
                                   aria-describedby="2fa-ajuda" @checked(old('two_factor_enabled', $user->two_factor_enabled))>
                            <label class="form-check-label fw-bold" for="two_factor_enabled">Verificação em dois passos</label>
                        </div>
                        <div id="2fa-ajuda" class="form-text">Ao iniciar sessão, pedimos também um código enviado para {{ $user->email }}.</div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
