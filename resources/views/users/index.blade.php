@extends('layouts.app')

@section('content')
    <div class="container">
        <!-- Cabeçalho -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold text-dark mb-0">👥 Lista de Utilizadores</h1>
                <p class="text-muted small">Gerencie todos os utilizadores registados e as suas permissões no sistema.</p>
            </div>
            <a href="{{ route('users.create') }}" class="btn btn-primary fw-semibold shadow-sm">
                ➕ Novo Utilizador
            </a>
        </div>

        <!-- Tabela de Utilizadores -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                        <tr>
                            <th class="ps-3">Nome</th>
                            <th>Email</th>
                            <th>Papel / Função</th>
                            <th class="text-end pe-3">Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-3 fw-semibold text-dark">
                                    {{ $user->name }}
                                </td>
                                <td class="text-muted">
                                    {{ $user->email }}
                                </td>
                                <td>
                                    @if($user->isAdmin())
                                        <span class="badge bg-danger">Administrador</span>
                                    @elseif($user->isManager())
                                        <span class="badge bg-warning text-dark">Gestor/Técnico</span>
                                    @else
                                        <span class="badge bg-secondary">Utilizador Comum</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <!-- Botão Ver Detalhes (GET) -->
                                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-primary" title="Ver Detalhes">
                                        👁️
                                    </a>

                                    <!-- Botão Apagar (DELETE) -->
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja apagar este utilizador?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Apagar">
                                            🗑️
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Nenhum utilizador registado de momento.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- Paginação -->
                <div class="mt-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
