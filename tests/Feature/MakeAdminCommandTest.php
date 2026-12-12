<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MakeAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_promotes_existing_account_and_copies_role(): void
    {
        config([
            'services.auth0.domain' => 'equipshare-teste.eu.auth0.com',
            'services.auth0_management.client_id' => 'gestao-teste',
            'services.auth0_management.client_secret' => 'segredo-gestao',
        ]);
        Cache::flush();
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 't', 'expires_in' => 86400]),
            '*/api/v2/roles*' => fn (Request $r) => Http::response([['id' => 'rol_' . $r->data()['name_filter'], 'name' => $r->data()['name_filter']]]),
            '*/api/v2/users/*/roles' => fn (Request $r) => $r->method() === 'GET' ? Http::response([]) : Http::response(null, 204),
        ]);
        $user = User::factory()->create(['email' => 'ana@uac.pt', 'role' => 'user', 'auth0_id' => 'auth0|ana']);

        $this->artisan('equipshare:admin', ['email' => 'Ana@UAC.pt'])
            ->expectsOutputToContain('é agora Administrador')
            ->assertExitCode(0);

        $this->assertSame('admin', $user->fresh()->role);
        Http::assertSent(fn (Request $r) => $r->method() === 'POST' && $r->data() === ['roles' => ['rol_Administrador']]);
    }

    public function test_command_explains_when_account_does_not_exist(): void
    {
        $this->artisan('equipshare:admin', ['email' => 'ninguem@uac.pt'])
            ->expectsOutputToContain('entre primeiro na EquipShare pelo Auth0')
            ->assertExitCode(1);
    }

    public function test_command_keeps_the_role_when_auth0_fails_and_says_so(): void
    {
        config([
            'services.auth0.domain' => 'equipshare-teste.eu.auth0.com',
            'services.auth0_management.client_id' => 'gestao-teste',
            'services.auth0_management.client_secret' => 'segredo-gestao',
        ]);
        Cache::flush();
        Http::fake(['*' => Http::response([], 500)]);
        $user = User::factory()->create(['email' => 'rui@uac.pt', 'auth0_id' => 'auth0|rui']);

        $this->artisan('equipshare:admin', ['email' => 'rui@uac.pt'])
            ->expectsOutputToContain('não foi possível copiar o perfil para o Auth0')
            ->assertExitCode(0);

        $this->assertSame('admin', $user->fresh()->role);
    }
}
