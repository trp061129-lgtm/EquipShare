<?php

namespace App\Services;

use App\Exceptions\Auth0ManagementException;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

// Gestão de contas pelo administrador: mudar perfis e apagar contas (no site e no Auth0)
class UserAdminService
{
    public function __construct(private Auth0Management $management)
    {
    }

    /**
     * Muda o perfil no site e copia-o para o Auth0.
     * Devolve false se a cópia para o Auth0 falhou (a mudança no site fica feita).
     */
    public function changeRole(User $user, string $role): bool
    {
        if ($user->role === $role) {
            return true;
        }

        if ($user->isAdmin() && $role !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'A EquipShare precisa de pelo menos um administrador. Dê primeiro o perfil de administrador a outra pessoa.',
            ]);
        }

        $user->update(['role' => $role]);

        try {
            $this->management->syncRole($user);
        } catch (Auth0ManagementException $e) {
            Log::warning('Perfil mudado no site mas não copiado para o Auth0', ['user_id' => $user->id, 'message' => $e->getMessage()]);

            return false;
        }

        return true;
    }

    /**
     * Apaga a conta no Auth0 e depois no site (com o histórico e os tokens da API).
     * Se o Auth0 falhar, lança Auth0ManagementException e nada é apagado.
     */
    public function delete(User $actor, User $user): void
    {
        if ($actor->is($user)) {
            throw ValidationException::withMessages(['user' => 'Não pode apagar a sua própria conta.']);
        }

        if ($user->loans()->whereIn('status', ['active', 'overdue'])->exists()) {
            throw ValidationException::withMessages([
                'user' => 'Esta pessoa tem um empréstimo em curso. Registe primeiro a devolução e depois apague a conta.',
            ]);
        }

        if ($user->auth0_id) {
            $this->management->deleteUser($user->auth0_id);
        }

        DB::transaction(function () use ($user) {
            $user->tokens()->delete();
            $user->delete();
        });
    }
}
