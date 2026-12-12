@extends('layouts.app')

@section('title', 'Criar conta')

@section('content')
    <nav aria-label="Caminho" class="mb-2">
        <a href="{{ route('users.index') }}"><i class="bi bi-arrow-left me-1" aria-hidden="true"></i>Utilizadores</a>
    </nav>

    <div class="es-page-header">
        <div>
            <h1>Criar conta</h1>
            <p>Para dar um perfil a alguém antes de entrar pela primeira vez. A pessoa entra pelo Auth0 com o email indicado aqui.</p>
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

                    @include('users._role', ['selected' => 'user'])

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Criar conta</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
