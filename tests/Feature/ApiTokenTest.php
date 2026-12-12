<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class ApiTokenTest extends TestCase
{
    use RefreshDatabase;

    public function test_person_creates_a_token_and_sees_it_once(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/tokens', ['name' => 'Postman'])
            ->assertRedirect(route('tokens.index'))
            ->assertSessionHas('plainTextToken');

        $plain = session('plainTextToken');
        $this->actingAs($user)->get('/tokens')->assertSee($plain)->assertSee('Postman');
        $this->actingAs($user)->get('/tokens')->assertDontSee($plain)->assertSee('Postman');

        // O token serve na API (sem sessão)
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', 'Bearer ' . $plain)
            ->getJson('/api/user/profile')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_token_name_is_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/tokens', ['name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_person_revokes_own_token(): void
    {
        $user = User::factory()->create();
        $plain = $user->createToken('Portátil')->plainTextToken;
        $token = $user->tokens()->first();

        $this->actingAs($user)->delete("/tokens/{$token->id}")
            ->assertRedirect(route('tokens.index'))
            ->assertSessionHas('success');

        $this->assertNull(PersonalAccessToken::find($token->id));
        $this->app['auth']->forgetGuards();
        $this->withHeader('Authorization', 'Bearer ' . $plain)->getJson('/api/user/profile')->assertUnauthorized();
    }

    public function test_person_cannot_revoke_someone_elses_token(): void
    {
        $owner = User::factory()->create();
        $owner->createToken('Do dono');
        $token = $owner->tokens()->first();

        $this->actingAs(User::factory()->create())->delete("/tokens/{$token->id}")->assertNotFound();

        $this->assertNotNull(PersonalAccessToken::find($token->id));
    }

    public function test_tokens_page_lists_only_own_tokens(): void
    {
        $user = User::factory()->create();
        $user->createToken('O meu token');
        User::factory()->create()->createToken('Token alheio');

        $this->actingAs($user)->get('/tokens')->assertSee('O meu token')->assertDontSee('Token alheio');
    }

    public function test_tokens_page_requires_login(): void
    {
        $this->get('/tokens')->assertRedirect('/login');
    }

    public function test_account_menu_links_to_tokens(): void
    {
        $this->actingAs(User::factory()->create())->get('/')->assertSee(route('tokens.index'), false);
    }
}
