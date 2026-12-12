@extends('layouts.app')

@section('title', 'Utilizadores')

@section('content')
    <div class="es-page-header">
        <div>
            <h1>Utilizadores</h1>
            <p>Contas registadas e o perfil de cada uma. Quem entra pelo Auth0 fica com uma conta de Utilizador; aqui muda-se o perfil ou cria-se uma conta antes do primeiro login.</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Criar conta
        </a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                <tr>
                    <th scope="col" class="ps-3">Nome</th>
                    <th scope="col">Email</th>
                    <th scope="col">Perfil</th>
                    <th scope="col" class="text-end pe-3">Ações</th>
                </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="ps-3">
                            @include('users._avatar', ['user' => $user, 'size' => 'md', 'class' => 'me-2'])
                            <a href="{{ route('users.show', $user->id) }}" class="fw-bold text-decoration-none">{{ $user->name }}</a>
                            @if($user->id === auth()->id())
                                <span class="small text-muted">(a sua conta)</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $user->email }}</td>
                        <td>
                            @if($user->isAdmin())
                                <span class="badge bg-danger">Administrador</span>
                            @elseif($user->isManager())
                                <span class="badge bg-warning">Gestor/Técnico</span>
                            @else
                                <span class="badge bg-secondary">Utilizador</span>
                            @endif
                        </td>
                        <td class="text-end pe-3 text-nowrap">
                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Ver" aria-label="Ver {{ $user->name }}"><i class="bi bi-eye" aria-hidden="true"></i></a>
                            <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary btn-icon" title="Editar" aria-label="Editar {{ $user->name }}"><i class="bi bi-pencil" aria-hidden="true"></i></a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm({{ Js::from('Apagar a conta de ' . $user->name . '? A conta também é apagada no Auth0, e as reservas e os empréstimos desta pessoa são apagados.') }});">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-icon" title="Apagar" aria-label="Apagar {{ $user->name }}"><i class="bi bi-trash3" aria-hidden="true"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Ainda não há utilizadores registados.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
@endsection
