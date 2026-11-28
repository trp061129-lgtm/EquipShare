@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">✏️ Editar o Meu Perfil</h1>
                <p class="text-muted small">Atualize as suas informações pessoais e credenciais de acesso.</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary fw-semibold">
                ⬅️ Voltar
            </a>
        </div>

        <!-- Formulário -->
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white fw-bold py-3">
                        📝 Alterar Dados de: {{ $user->name }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('users.update', $user->id) }}" method="POST">
                            @csrf
                            <!-- Nome -->
                            <div class="mb-3">
                                <label for="name" class="form-label fw-semibold">Nome Completo <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus>
                                @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Endereço de Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="my-4">

                            <p class="text-muted small">Preencha os campos abaixo apenas se pretender alterar a sua palavra-passe atual.</p>

                            <!-- Nova Password -->
                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Nova Palavra-passe</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Deixe em branco para manter a atual">
                                @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirmação da Nova Password -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label fw-semibold">Confirmar Nova Palavra-passe</label>
                                <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Repita a nova palavra-passe">
                            </div>

                            <!-- Botões de Ação -->
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('home') }}" class="btn btn-secondary fw-semibold">Cancelar</a>
                                <button type="submit" class="btn btn-primary fw-semibold">💾 Guardar Alterações</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
