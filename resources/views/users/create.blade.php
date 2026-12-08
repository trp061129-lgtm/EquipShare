@extends('layouts.app')

@section('title', 'Criar administrador ou gestor')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('users.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Utilizadores</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Criar administrador ou gestor</h1>
            <p>Para os serviços que gerem os equipamentos. Estudantes e docentes criam a sua conta na página «Criar conta».</p>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form action="{{ route('users.store') }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome completo</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="off">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="off" placeholder="nome@uac.pt">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <span class="form-label d-block" id="perfil-legenda">Perfil</span>
                        <div class="row g-2" role="radiogroup" aria-labelledby="perfil-legenda">
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="role" id="role-admin" value="admin" @checked(old('role', 'admin') === 'admin') required>
                                <label class="btn btn-outline-primary w-100 text-start p-3 h-100" for="role-admin">
                                    <span class="d-block">Administrador</span>
                                    <span class="d-block fw-normal small">Acesso total: catálogo, reservas, empréstimos e utilizadores.</span>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <input type="radio" class="btn-check" name="role" id="role-manager" value="manager" @checked(old('role') === 'manager')>
                                <label class="btn btn-outline-primary w-100 text-start p-3 h-100" for="role-manager">
                                    <span class="d-block">Gestor/Técnico</span>
                                    <span class="d-block fw-normal small">Regista devoluções e trata da manutenção.</span>
                                </label>
                            </div>
                        </div>
                        @error('role')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label">Palavra-passe inicial</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password" aria-describedby="password-ajuda">
                            <div id="password-ajuda" class="form-text">Pelo menos 8 caracteres. A pessoa pode alterá-la no perfil.</div>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Repetir a palavra-passe</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Criar conta</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
