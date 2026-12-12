<?php

namespace App\Services;

use App\Exceptions\Auth0ManagementException;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Management API do Auth0 (aplicação "Machine to Machine").
 *
 * O site é a fonte dos perfis: aqui só se copia o perfil de cada conta para o Auth0
 * e se apaga a conta no Auth0 quando é removida no site.
 * Sem configuração (por exemplo em desenvolvimento) não faz pedidos nenhuns.
 */
class Auth0Management
{
    private const TOKEN_CACHE_KEY = 'auth0.management.token';

    public function isConfigured(): bool
    {
        return filled(config('services.auth0.domain'))
            && filled(config('services.auth0_management.client_id'))
            && filled(config('services.auth0_management.client_secret'));
    }

    // Apaga a conta no Auth0; se já não existir lá (404), não é erro
    public function deleteUser(string $auth0Id): void
    {
        if (!$this->isConfigured()) {
            Log::notice('Management API do Auth0 não configurada: a conta não foi apagada no Auth0.', ['auth0_id' => $auth0Id]);

            return;
        }

        $response = $this->send(fn () => $this->api()->delete($this->userPath($auth0Id)));

        if ($response->status() === 404) {
            return;
        }

        $this->failIfError($response, 'apagar a conta');
    }

    // Deixa no Auth0 exatamente o perfil da EquipShare que a conta tem no site (outros perfis não são tocados)
    public function syncRole(User $user): void
    {
        if (!$user->auth0_id) {
            return;
        }

        if (!$this->isConfigured()) {
            Log::notice('Management API do Auth0 não configurada: o perfil não foi copiado para o Auth0.', ['user_id' => $user->id]);

            return;
        }

        $roleIds = $this->equipshareRoleIds();
        $wanted = $roleIds[$user->role] ?? null;

        if ($wanted === null) {
            throw new Auth0ManagementException("O perfil \"{$user->role}\" não tem correspondência no Auth0.");
        }

        $path = $this->userPath($user->auth0_id) . '/roles';

        $response = $this->send(fn () => $this->api()->get($path));
        $this->failIfError($response, 'ler os perfis');
        $current = collect($response->json())->pluck('id');

        $remove = $current->intersect(array_values($roleIds))->reject(fn ($id) => $id === $wanted)->values()->all();

        if ($remove !== []) {
            $this->failIfError($this->send(fn () => $this->api()->delete($path, ['roles' => $remove])), 'retirar perfis');
        }

        if (!$current->contains($wanted)) {
            $this->failIfError($this->send(fn () => $this->api()->post($path, ['roles' => [$wanted]])), 'atribuir o perfil');
        }
    }

    /**
     * IDs no Auth0 dos três perfis da EquipShare, encontrados pelo nome (guardados 1 dia).
     *
     * @return array<string, string> perfil do site => id do perfil no Auth0
     */
    private function equipshareRoleIds(): array
    {
        $names = config('services.auth0_management.roles');

        return Cache::remember('auth0.management.roles.' . md5(json_encode($names)), now()->addDay(), function () use ($names) {
            $ids = [];

            foreach ($names as $role => $name) {
                $response = $this->send(fn () => $this->api()->get('roles', ['name_filter' => $name]));
                $this->failIfError($response, 'procurar os perfis');

                $match = collect($response->json())->firstWhere('name', $name);

                if (!$match) {
                    throw new Auth0ManagementException("Crie o perfil \"{$name}\" no Auth0 (User Management → Roles).");
                }

                $ids[$role] = $match['id'];
            }

            return $ids;
        });
    }

    private function api(): PendingRequest
    {
        return Http::baseUrl('https://' . config('services.auth0.domain') . '/api/v2/')
            ->withToken($this->token())
            ->acceptJson()
            ->asJson()
            ->timeout(10);
    }

    // Token de acesso à Management API (client credentials), guardado até 1 minuto antes de expirar
    private function token(): string
    {
        $token = Cache::get(self::TOKEN_CACHE_KEY);

        if ($token) {
            return $token;
        }

        $domain = config('services.auth0.domain');

        $response = $this->send(fn () => Http::asJson()->acceptJson()->timeout(10)->post("https://{$domain}/oauth/token", [
            'grant_type' => 'client_credentials',
            'client_id' => config('services.auth0_management.client_id'),
            'client_secret' => config('services.auth0_management.client_secret'),
            'audience' => "https://{$domain}/api/v2/",
        ]));

        $this->failIfError($response, 'obter o token de acesso');

        $token = (string) $response->json('access_token');
        $ttl = max(1, (int) $response->json('expires_in', 86400) - 60);

        Cache::put(self::TOKEN_CACHE_KEY, $token, $ttl);

        return $token;
    }

    private function userPath(string $auth0Id): string
    {
        return 'users/' . rawurlencode($auth0Id);
    }

    // Falhas de rede passam a Auth0ManagementException, para quem chama tratar tudo da mesma forma
    private function send(callable $request): Response
    {
        try {
            return $request();
        } catch (ConnectionException $e) {
            throw new Auth0ManagementException('Sem ligação ao Auth0: ' . $e->getMessage(), 0, $e);
        }
    }

    private function failIfError(Response $response, string $action): void
    {
        if ($response->failed()) {
            // Token recusado: esquece-o, para o próximo pedido pedir um novo
            if ($response->status() === 401) {
                Cache::forget(self::TOKEN_CACHE_KEY);
            }

            throw new Auth0ManagementException("O Auth0 recusou {$action} (HTTP {$response->status()}).");
        }
    }
}
