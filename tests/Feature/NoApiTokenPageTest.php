<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// A página «Tokens da API» foi retirada: a API protegida só se usa a partir do próprio site (sessão do browser)
class NoApiTokenPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_tokens_page_no_longer_exists(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/tokens')->assertNotFound();
        $this->actingAs($user)->post('/tokens', ['name' => 'Postman'])->assertNotFound();
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_the_account_menu_has_no_tokens_link(): void
    {
        $this->actingAs(User::factory()->create())->get('/')
            ->assertOk()
            ->assertDontSee('Tokens da API');
    }

    public function test_the_public_api_still_works(): void
    {
        $this->getJson('/api/equipment')->assertOk();
    }
}
