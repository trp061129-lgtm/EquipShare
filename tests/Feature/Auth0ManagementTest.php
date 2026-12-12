<?php

namespace Tests\Feature;

use App\Exceptions\Auth0ManagementException;
use App\Models\User;
use App\Services\Auth0Management;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class Auth0ManagementTest extends TestCase
{
    use RefreshDatabase;

    private const API = 'https://equipshare-teste.eu.auth0.com/api/v2';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.auth0.domain' => 'equipshare-teste.eu.auth0.com',
            'services.auth0_management.client_id' => 'gestao-teste',
            'services.auth0_management.client_secret' => 'segredo-gestao',
        ]);
        Cache::flush();
    }

    // Respostas do Auth0 para os três perfis da EquipShare (e um perfil alheio)
    private function fakeAuth0(array $userRoles = [], array $overrides = []): void
    {
        Http::fake($overrides + [
            'equipshare-teste.eu.auth0.com/oauth/token' => Http::response(['access_token' => 'token-gestao', 'expires_in' => 86400, 'token_type' => 'Bearer']),
            'equipshare-teste.eu.auth0.com/api/v2/roles*' => function (Request $request) {
                $name = $request->data()['name_filter'] ?? '';
                $ids = ['Administrador' => 'rol_admin', 'Gestor' => 'rol_gestor', 'Utilizador' => 'rol_user'];

                return Http::response(isset($ids[$name]) ? [['id' => $ids[$name], 'name' => $name]] : []);
            },
            'equipshare-teste.eu.auth0.com/api/v2/users/*/roles' => function (Request $request) use ($userRoles) {
                return $request->method() === 'GET' ? Http::response($userRoles) : Http::response(null, 204);
            },
            'equipshare-teste.eu.auth0.com/api/v2/users/*' => Http::response(null, 204),
        ]);
    }

    public function test_token_is_requested_once_and_reused(): void
    {
        $this->fakeAuth0();
        $user = User::factory()->create(['auth0_id' => 'auth0|1', 'role' => 'user']);
        $management = app(Auth0Management::class);

        $management->syncRole($user);
        $management->deleteUser('auth0|2');

        $tokenRequests = collect(Http::recorded())->filter(fn ($pair) => str_contains($pair[0]->url(), '/oauth/token'));
        $this->assertCount(1, $tokenRequests);
        $this->assertSame('client_credentials', $tokenRequests->first()[0]->data()['grant_type']);
        $this->assertSame('https://equipshare-teste.eu.auth0.com/api/v2/', $tokenRequests->first()[0]->data()['audience']);
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/api/v2/') && $r->hasHeader('Authorization', 'Bearer token-gestao'));
    }

    public function test_sync_assigns_missing_and_removes_wrong_equipshare_roles_only(): void
    {
        $this->fakeAuth0([
            ['id' => 'rol_gestor', 'name' => 'Gestor'],
            ['id' => 'rol_outro', 'name' => 'Outro sistema'],
        ]);
        $user = User::factory()->admin()->create(['auth0_id' => 'auth0|ana']);

        app(Auth0Management::class)->syncRole($user);

        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE'
            && $r->url() === self::API . '/users/' . rawurlencode('auth0|ana') . '/roles'
            && $r->data() === ['roles' => ['rol_gestor']]);
        Http::assertSent(fn (Request $r) => $r->method() === 'POST'
            && $r->url() === self::API . '/users/' . rawurlencode('auth0|ana') . '/roles'
            && $r->data() === ['roles' => ['rol_admin']]);
        Http::assertNotSent(fn (Request $r) => in_array($r->method(), ['POST', 'DELETE'])
            && str_contains(json_encode($r->data()), 'rol_outro'));
    }

    public function test_sync_sends_nothing_when_roles_already_match(): void
    {
        $this->fakeAuth0([['id' => 'rol_user', 'name' => 'Utilizador']]);
        $user = User::factory()->create(['auth0_id' => 'auth0|rui', 'role' => 'user']);

        app(Auth0Management::class)->syncRole($user);

        Http::assertNotSent(fn (Request $r) => in_array($r->method(), ['POST', 'DELETE']) && str_contains($r->url(), '/roles'));
    }

    public function test_sync_does_nothing_without_auth0_id_or_configuration(): void
    {
        Http::fake();

        app(Auth0Management::class)->syncRole(User::factory()->create(['auth0_id' => null]));

        config(['services.auth0_management.client_secret' => null]);
        $this->assertFalse(app(Auth0Management::class)->isConfigured());
        app(Auth0Management::class)->syncRole(User::factory()->create(['auth0_id' => 'auth0|x']));
        app(Auth0Management::class)->deleteUser('auth0|x');

        Http::assertNothingSent();
    }

    public function test_missing_role_in_auth0_raises_a_clear_error(): void
    {
        config(['services.auth0_management.roles.manager' => 'Gestor Inexistente']);
        $this->fakeAuth0();
        $user = User::factory()->create(['auth0_id' => 'auth0|g', 'role' => 'manager']);

        $this->expectException(Auth0ManagementException::class);
        $this->expectExceptionMessage('Crie o perfil "Gestor Inexistente" no Auth0 (User Management → Roles).');

        app(Auth0Management::class)->syncRole($user);
    }

    public function test_delete_treats_404_as_done(): void
    {
        $this->fakeAuth0([], [
            'equipshare-teste.eu.auth0.com/api/v2/users/*' => Http::response(['statusCode' => 404], 404),
        ]);

        app(Auth0Management::class)->deleteUser('auth0|ja-apagado');

        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && $r->url() === self::API . '/users/' . rawurlencode('auth0|ja-apagado'));
    }

    public function test_delete_raises_on_other_errors(): void
    {
        $this->fakeAuth0([], [
            'equipshare-teste.eu.auth0.com/api/v2/users/*' => Http::response(['statusCode' => 429], 429),
        ]);

        $this->expectException(Auth0ManagementException::class);

        app(Auth0Management::class)->deleteUser('auth0|limite');
    }

    public function test_token_is_cached_until_shortly_before_it_expires(): void
    {
        $this->fakeAuth0([], [
            'equipshare-teste.eu.auth0.com/oauth/token' => Http::response(['access_token' => 'curto', 'expires_in' => 120]),
        ]);

        app(Auth0Management::class)->deleteUser('auth0|a');
        $this->travel(61)->seconds();
        app(Auth0Management::class)->deleteUser('auth0|b');

        $tokenRequests = collect(Http::recorded())->filter(fn ($pair) => str_contains($pair[0]->url(), '/oauth/token'));
        $this->assertCount(2, $tokenRequests);
    }

    public function test_a_rejected_token_is_forgotten(): void
    {
        $this->fakeAuth0([], [
            'equipshare-teste.eu.auth0.com/api/v2/users/*' => Http::response(['statusCode' => 401], 401),
        ]);

        try {
            app(Auth0Management::class)->deleteUser('auth0|a');
        } catch (Auth0ManagementException) {
        }

        $this->assertNull(Cache::get('auth0.management.token'));
    }

    public function test_network_failure_becomes_a_management_exception(): void
    {
        Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('timeout'));

        $this->expectException(Auth0ManagementException::class);

        app(Auth0Management::class)->deleteUser('auth0|a');
    }
}
