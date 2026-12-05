<?php

namespace Tests\Feature;

use App\Models\Devolution;
use App\Models\Equipment;
use App\Models\Loan;
use App\Models\Unavailability;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Cada perfil só acede às páginas que lhe pertencem (gates access-admin e manage-maintenance).
 */
class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Página => resposta esperada para [visitante, utilizador, gestor, admin].
     * 302 = enviado para o login.
     */
    public static function pages(): array
    {
        return [
            'início' => ['/', [200, 200, 200, 200]],
            'catálogo' => ['/equipment', [200, 200, 200, 200]],
            'detalhe equipamento' => ['/equipment/{equipment}', [200, 200, 200, 200]],
            'criar equipamento' => ['/equipment/create', [302, 403, 403, 200]],
            'editar equipamento' => ['/equipment/{equipment}/edit', [302, 403, 403, 200]],
            'reservas' => ['/reservations', [302, 200, 200, 200]],
            'nova reserva' => ['/reservation', [302, 200, 200, 200]],
            'dashboard' => ['/dashboard', [302, 403, 403, 200]],
            'empréstimos' => ['/loans', [302, 403, 403, 200]],
            'detalhe empréstimo' => ['/loans/{loan}', [302, 403, 403, 200]],
            'devoluções' => ['/devolutions', [302, 403, 200, 200]],
            'registar devolução' => ['/devolutions/create', [302, 403, 200, 200]],
            'editar devolução' => ['/devolutions/{devolution}/edit', [302, 403, 200, 200]],
            'manutenção' => ['/unavailabilities', [302, 403, 200, 200]],
            'editar indisponibilidade' => ['/unavailabilities/{unavailability}/edit', [302, 403, 200, 200]],
            'utilizadores' => ['/users', [302, 403, 403, 200]],
            'criar utilizador' => ['/user', [302, 403, 403, 200]],
        ];
    }

    #[DataProvider('pages')]
    public function test_each_role_gets_the_expected_response(string $path, array $expected): void
    {
        $path = strtr($path, [
            '{equipment}' => Equipment::first()->id,
            '{loan}' => Loan::first()->id,
            '{devolution}' => Devolution::first()->id,
            '{unavailability}' => Unavailability::first()->id,
        ]);

        $roles = [
            null,
            User::where('email', 'user@equipshare.com')->first(),
            User::factory()->create(['role' => 'manager']),
            User::where('email', 'admin@equipshare.com')->first(),
        ];

        foreach ($roles as $i => $user) {
            $this->app['auth']->forgetGuards();
            $response = $user ? $this->actingAs($user)->get($path) : $this->get($path);

            $this->assertSame(
                $expected[$i],
                $response->getStatusCode(),
                "{$path} como " . ($user?->role ?? 'visitante')
            );
        }
    }

    public function test_users_can_only_edit_their_own_profile(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->get("/users/{$user->id}/profile")->assertOk();
        $this->actingAs($user)->get("/users/{$other->id}/profile")->assertForbidden();
    }

    public function test_registration_ignores_a_role_sent_in_the_form(): void
    {
        $this->post('/register', [
            'name' => 'Teste',
            'email' => 'novo@equipshare.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/');

        $this->assertSame('user', User::where('email', 'novo@equipshare.com')->value('role'));
    }
}
