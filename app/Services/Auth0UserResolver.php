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

        $avatarUrl = $this->avatarUrl($auth0User);

        // 1. Conta já ligada a esta identidade do Auth0 (nome e email locais não são alterados; a fotografia é)
        $user = User::where('auth0_id', $auth0Id)->first();
        if ($user) {
            $this->updateAvatar($user, $avatarUrl);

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
                'avatar_url' => $avatarUrl,
            ])->save();

            return $user;
        }

        // 4. Pessoa nova: conta de Utilizador
        return $this->users->createUser([
            'name' => $this->displayName($auth0User, $email),
            'email' => $email,
            'auth0_id' => $auth0Id,
            'email_verified_at' => now(),
            'avatar_url' => $avatarUrl,
        ]);
    }

    /**
     * Nome para uma conta nova. O fornecedor do Socialite junta given_name e family_name,
     * que não existem nas contas de email e palavra-passe (aí o "name" do Auth0 é o próprio email).
     */
    private function displayName(AbstractUser $auth0User, string $email): string
    {
        $raw = $auth0User->getRaw();

        $candidates = [
            trim((string) $auth0User->getName()),
            trim((string) ($raw['name'] ?? '')),
            trim((string) $auth0User->getNickname()),
        ];

        foreach ($candidates as $candidate) {
            if ($candidate !== '' && !filter_var($candidate, FILTER_VALIDATE_EMAIL)) {
                return $candidate;
            }
        }

        return $email;
    }

    // Só se guardam fotografias com endereço https
    private function avatarUrl(AbstractUser $auth0User): ?string
    {
        $url = $auth0User->getRaw()['picture'] ?? null;

        return is_string($url) && str_starts_with($url, 'https://') && strlen($url) <= 2048 ? $url : null;
    }

    private function updateAvatar(User $user, ?string $avatarUrl): void
    {
        if ($avatarUrl !== null && $user->avatar_url !== $avatarUrl) {
            $user->forceFill(['avatar_url' => $avatarUrl])->save();
        }
    }
}
