@extends('layouts.app')

@section('title', 'Tokens da API')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>Tokens da API</h1>
            <p>Para usar a API da EquipShare (por exemplo no Postman), envie um destes tokens no cabeçalho <code>Authorization: Bearer …</code>. Cada token tem as permissões do seu perfil.</p>
        </div>
    </div>

    @if(session('plainTextToken'))
        <div class="alert alert-info" role="status">
            <label for="novo-token" class="form-label fw-bold">O seu novo token</label>
            <div class="input-group">
                <input type="text" class="form-control font-monospace" id="novo-token" value="{{ session('plainTextToken') }}" readonly onfocus="this.select()">
                <button type="button" class="btn btn-outline-primary" onclick="navigator.clipboard.writeText(document.getElementById('novo-token').value); this.textContent = 'Copiado';">Copiar</button>
            </div>
            <div class="form-text">Guarde-o agora num sítio seguro: depois de sair desta página não o voltamos a mostrar.</div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            <form action="{{ route('tokens.store') }}" method="POST" class="card">
                <div class="card-body p-4">
                    @csrf
                    <h2 class="h5 mb-3">Criar token</h2>
                    <div class="mb-3">
                        <label for="name" class="form-label">Nome</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required maxlength="60" placeholder="Postman" aria-describedby="nome-ajuda">
                        <div id="nome-ajuda" class="form-text">Para saber onde o usa e o poder revogar mais tarde.</div>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Criar token</button>
                </div>
            </form>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                        <tr>
                            <th scope="col" class="ps-3">Nome</th>
                            <th scope="col">Criado em</th>
                            <th scope="col">Último uso</th>
                            <th scope="col" class="text-end pe-3">Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($tokens as $token)
                            <tr>
                                <td class="ps-3 fw-bold">{{ $token->name }}</td>
                                <td>{{ $token->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $token->last_used_at ? $token->last_used_at->format('d/m/Y H:i') : 'Nunca' }}</td>
                                <td class="text-end pe-3 text-nowrap">
                                    <form action="{{ route('tokens.destroy', $token->id) }}" method="POST" class="d-inline" onsubmit="return confirm({{ Js::from('Revogar o token «' . $token->name . '»? Deixa de funcionar na API imediatamente.') }});">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Revogar" aria-label="Revogar {{ $token->name }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Ainda não criou nenhum token.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
