@extends('layouts.app')

@section('title', $user->id === auth()->id() ? 'O meu perfil' : 'Editar conta')

@section('content')
    <div class="es-page-header">
        <div>
            @if($user->id === auth()->id())
                <h1>O meu perfil</h1>
                <p>Os seus dados no EquipShare. O início de sessão e a verificação em dois passos são geridos no Auth0.</p>
            @else
                <h1>Editar conta</h1>
                <p>Dados e perfil de {{ $user->name }}.</p>
            @endif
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

                    @can('access-admin')
                        @include('users._role', ['selected' => $user->role])
                    @endcan

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ $user->id === auth()->id() ? route('home') : route('users.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
