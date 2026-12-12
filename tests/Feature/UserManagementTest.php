<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.auth0.domain' => 'equipshare-teste.eu.auth0.com',
            'services.auth0_management.client_id' => 'gestao-teste',
            'services.auth0_management.client_secret' => 'segredo-gestao',
        ]);
        Cache::flush();

        $this->admin = User::factory()->admin()->create(['auth0_id' => 'auth0|admin']);
    }

    // Auth0 a funcionar: perfis encontrados pelo nome, pedidos aceites
    private function auth0Works(): void
    {
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 't', 'expires_in' => 86400]),
            '*/api/v2/roles*' => fn (Request $r) => Http::response([['id' => 'rol_' . $r->data()['name_filter'], 'name' => $r->data()['name_filter']]]),
            '*/api/v2/users/*/roles' => fn (Request $r) => $r->method() === 'GET' ? Http::response([]) : Http::response(null, 204),
            '*/api/v2/users/*' => Http::response(null, 204),
        ]);
    }

    private function auth0Fails(): void
    {
        Http::fake(['*' => Http::response(['error' => 'server_error'], 500)]);
    }

    private function personWithHistory(array $attributes = []): User
    {
        $user = User::factory()->create($attributes + ['auth0_id' => 'auth0|pessoa']);
        $equipment = Equipment::factory()->create(['status' => 'available']);
        Reservation::factory()->create(['user_id' => $user->id, 'serial_number' => $equipment->serial_number]);
        $user->createToken('postman');

        return $user;
    }

    public function test_admin_changes_someone_elses_role_and_it_is_copied(): void
    {
        $this->auth0Works();
        $user = User::factory()->create(['auth0_id' => 'auth0|rui', 'role' => 'user']);

        $this->actingAs($this->admin)
            ->put("/users/{$user->id}", ['name' => $user->name, 'email' => $user->email, 'role' => 'manager'])
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        $this->assertSame('manager', $user->fresh()->role);
        Http::assertSent(fn (Request $r) => $r->method() === 'POST'
            && str_ends_with($r->url(), '/users/' . rawurlencode('auth0|rui') . '/roles')
            && $r->data() === ['roles' => ['rol_Gestor']]);
    }

    public function test_admin_sees_the_role_choice_when_editing_another_account(): void
    {
        $user = User::factory()->create();

        $this->actingAs($this->admin)->get("/users/{$user->id}/profile")
            ->assertOk()
            ->assertSee('Editar conta')
            ->assertSee('name="role"', false)
            ->assertDontSee('name="password"', false)
            ->assertDontSee('two_factor_enabled', false);
    }

    public function test_role_change_keeps_site_change_and_warns_when_auth0_fails(): void
    {
        $this->auth0Fails();
        $user = User::factory()->create(['auth0_id' => 'auth0|rui']);

        $this->actingAs($this->admin)
            ->put("/users/{$user->id}", ['name' => $user->name, 'email' => $user->email, 'role' => 'manager'])
            ->assertSessionHas('warning', 'Perfil atualizado no site, mas não foi possível atualizá-lo no Auth0. Será corrigido no próximo login desta pessoa.');

        $this->assertSame('manager', $user->fresh()->role);
    }

    public function test_last_admin_cannot_lose_admin_role(): void
    {
        $this->auth0Works();

        $this->actingAs($this->admin)
            ->put("/users/{$this->admin->id}", ['name' => $this->admin->name, 'email' => $this->admin->email, 'role' => 'user'])
            ->assertSessionHasErrors('role');

        $this->assertSame('admin', $this->admin->fresh()->role);
    }

    public function test_an_admin_can_step_down_when_another_admin_exists(): void
    {
        $this->auth0Works();
        User::factory()->admin()->create();

        $this->actingAs($this->admin)
            ->put("/users/{$this->admin->id}", ['name' => $this->admin->name, 'email' => $this->admin->email, 'role' => 'manager'])
            ->assertSessionHasNoErrors();

        $this->assertSame('manager', $this->admin->fresh()->role);
    }

    public function test_regular_user_cannot_change_roles(): void
    {
        Http::fake();
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->put("/users/{$user->id}", ['name' => 'Novo Nome', 'email' => $user->email, 'role' => 'admin'])
            ->assertRedirect(route('home'));

        $this->assertSame('user', $user->fresh()->role);
        $this->assertSame('Novo Nome', $user->fresh()->name);
        $this->actingAs($user)->get("/users/{$user->id}/profile")->assertDontSee('name="role"', false);
    }

    public function test_api_admin_changes_role_and_regular_user_cannot(): void
    {
        $this->auth0Works();
        $user = User::factory()->create(['role' => 'user', 'auth0_id' => 'auth0|api']);

        Sanctum::actingAs($user);
        $this->putJson("/api/users/{$user->id}", ['name' => $user->name, 'email' => $user->email, 'role' => 'admin'])->assertOk();
        $this->assertSame('user', $user->fresh()->role);

        Sanctum::actingAs($this->admin);
        $this->putJson("/api/users/{$user->id}", ['name' => $user->name, 'email' => $user->email, 'role' => 'manager'])
            ->assertOk()
            ->assertJsonPath('data.role', 'manager');
        $this->assertSame('manager', $user->fresh()->role);
    }

    public function test_delete_removes_in_auth0_then_on_site_with_history_and_tokens(): void
    {
        $this->auth0Works();
        $user = $this->personWithHistory();

        $this->actingAs($this->admin)->delete("/users/{$user->id}")
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');

        Http::assertSent(fn (Request $r) => $r->method() === 'DELETE' && str_ends_with($r->url(), '/users/' . rawurlencode('auth0|pessoa')));
        $this->assertModelMissing($user);
        $this->assertSame(0, Reservation::where('user_id', $user->id)->count());
        $this->assertDatabaseMissing('personal_access_tokens', ['tokenable_id' => $user->id, 'tokenable_type' => User::class]);
    }

    public function test_delete_keeps_everything_when_auth0_fails(): void
    {
        $this->auth0Fails();
        $user = $this->personWithHistory();

        $this->actingAs($this->admin)->delete("/users/{$user->id}")
            ->assertSessionHas('error', 'Não foi possível apagar a conta no Auth0. A conta não foi removida; tente de novo.');

        $this->assertModelExists($user);
        $this->assertSame(1, Reservation::where('user_id', $user->id)->count());
        $this->assertSame(1, $user->tokens()->count());
    }

    public function test_delete_without_auth0_id_skips_auth0(): void
    {
        Http::fake();
        $user = User::factory()->create(['auth0_id' => null]);

        $this->actingAs($this->admin)->delete("/users/{$user->id}")->assertSessionHas('success');

        Http::assertNothingSent();
        $this->assertModelMissing($user);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        Http::fake();

        $this->actingAs($this->admin)->delete("/users/{$this->admin->id}")->assertSessionHas('error');
        $this->assertModelExists($this->admin);

        Sanctum::actingAs($this->admin);
        $this->deleteJson("/api/users/{$this->admin->id}")->assertStatus(422);
        $this->assertModelExists($this->admin);
        Http::assertNothingSent();
    }

    public function test_cannot_delete_person_with_open_loan(): void
    {
        Http::fake();
        $user = User::factory()->create(['auth0_id' => 'auth0|emprestimo']);
        $equipment = Equipment::factory()->create(['status' => 'borrowed']);
        Loan::factory()->create(['user_id' => $user->id, 'serial_number' => $equipment->serial_number, 'status' => 'overdue']);

        $this->actingAs($this->admin)->delete("/users/{$user->id}")
            ->assertSessionHas('error', 'Esta pessoa tem um empréstimo em curso. Registe primeiro a devolução e depois apague a conta.');
        $this->assertModelExists($user);

        Sanctum::actingAs($this->admin);
        $this->deleteJson("/api/users/{$user->id}")->assertStatus(422);
        $this->assertModelExists($user);
        Http::assertNothingSent();
    }

    public function test_api_delete_reports_auth0_failure(): void
    {
        $this->auth0Fails();
        $user = User::factory()->create(['auth0_id' => 'auth0|falha']);

        Sanctum::actingAs($this->admin);
        $this->deleteJson("/api/users/{$user->id}")->assertStatus(502);
        $this->assertModelExists($user);
    }

    public function test_admin_creates_account_without_password(): void
    {
        $this->actingAs($this->admin)
            ->post('/users', ['name' => 'Joana Reis', 'email' => 'Joana@UAC.pt', 'role' => 'user'])
            ->assertRedirect(route('users.index'));
        $this->assertDatabaseHas('users', ['email' => 'joana@uac.pt', 'role' => 'user', 'auth0_id' => null]);

        Sanctum::actingAs($this->admin);
        $this->postJson('/api/users', ['name' => 'Tiago Paz', 'email' => 'tiago@uac.pt', 'role' => 'manager'])
            ->assertCreated()
            ->assertJsonPath('data.role', 'manager');
        $this->postJson('/api/users', ['name' => 'Sem Perfil', 'email' => 'semperfil@uac.pt'])
            ->assertCreated()
            ->assertJsonPath('data.role', 'user');
    }

    public function test_create_form_offers_three_roles_and_no_password(): void
    {
        $this->actingAs($this->admin)->get('/user')
            ->assertOk()
            ->assertSee('value="user"', false)
            ->assertSee('value="manager"', false)
            ->assertSee('value="admin"', false)
            ->assertDontSee('name="password"', false);
    }
}
