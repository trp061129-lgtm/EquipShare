<?php

namespace App\Services;

use App\Exceptions\Auth0LoginRefused;
use App\Models\User;
use Laravel\Socialite\AbstractUser;

/**
 * Encontra (ou cria) a conta da EquipShare de quem acabou de entrar pelo Auth0.
 *
 * Ordem: conta já ligada (auth0_id) → recusa se o email não estiver verificado →
 * liga a conta com o mesmo email → cria uma conta nova de Utilizador.
 */
class Auth0UserResolver
{
    public function __construct(private UserService $users)
    {
    }

    public function resolve(AbstractUser $auth0User): User
    {
        $auth0Id = (string) $auth0User->getId();

        if ($auth0Id === '') {
            throw new Auth0LoginRefused('Não foi possível iniciar sessão com o Auth0. Tente novamente.');
        }

        // 1. Conta já ligada a esta identidade do Auth0 (nome e email locais não são alterados)
        $user = User::where('auth0_id', $auth0Id)->first();
        if ($user) {
            return $user;
        }

        $email = mb_strtolower(trim((string) $auth0User->getEmail()));

        if ($email === '') {
            throw new Auth0LoginRefused('A sua conta do Auth0 não tem email. Entre com uma conta que tenha email.');
        }

        // 2. Sem email verificado ninguém entra numa conta existente nem cria uma nova
        if (!filter_var($auth0User->getRaw()['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            throw new Auth0LoginRefused('Confirme o seu email no Auth0 antes de entrar.');
        }

        // 3. Conta com o mesmo email (criada pelo administrador ou anterior ao Auth0)
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();
        if ($user) {
            if ($user->auth0_id !== null) {
                throw new Auth0LoginRefused('Esta conta já está ligada a outra forma de entrar no Auth0. Entre da mesma forma que da primeira vez.');
            }

            $user->forceFill([
                'auth0_id' => $auth0Id,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            return $user;
        }

        // 4. Pessoa nova: conta de Utilizador
        return $this->users->createUser([
            'name' => $auth0User->getName() ?: ($auth0User->getNickname() ?: $email),
            'email' => $email,
            'auth0_id' => $auth0Id,
            'email_verified_at' => now(),
        ]);
    }
}
