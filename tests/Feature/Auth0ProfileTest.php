<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Laravel\Sanctum\Sanctum;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use SocialiteProviders\Manager\OAuth2\User as SocialiteUser;
use Tests\TestCase;

class Auth0ProfileTest extends TestCase
{
    use RefreshDatabase;

    // Simula o Auth0 tal como o socialiteproviders/auth0 monta o utilizador (nome = given_name + ' ' + family_name)
    private function auth0Returns(array $profile): void
    {
        $user = (new SocialiteUser())->setRaw($profile)->map([
            'id' => $profile['sub'],
            'nickname' => $profile['nickname'] ?? null,
            'name' => Arr::get($profile, 'given_name', '') . ' ' . Arr::get($profile, 'family_name', ''),
            'email' => Arr::get($profile, 'email'),
            'avatar' => null,
        ]);

        $provider = Mockery::mock(\Laravel\Socialite\Contracts\Provider::class);
        $provider->shouldReceive('user')->andReturn($user);
        Socialite::shouldReceive('driver')->with('auth0')->andReturn($provider);
    }

    public function test_new_account_gets_name_and_picture_from_auth0(): void
    {
        $this->auth0Returns([
            'sub' => 'google-oauth2|1', 'given_name' => 'Ana', 'family_name' => 'Silva', 'name' => 'Ana Silva',
            'email' => 'ana@uac.pt', 'email_verified' => true, 'picture' => 'https://lh3.googleusercontent.com/a/ana.jpg',
        ]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $user = User::where('email', 'ana@uac.pt')->first();
        $this->assertSame('Ana Silva', $user->name);
        $this->assertSame('https://lh3.googleusercontent.com/a/ana.jpg', $user->avatar_url);
    }

    public function test_email_and_password_accounts_do_not_get_a_blank_name(): void
    {
        // Contas de email e palavra-passe: o Auth0 não envia given_name/family_name e o "name" é o próprio email
        $this->auth0Returns([
            'sub' => 'auth0|2', 'nickname' => '2022113330', 'name' => '2022113330@uac.pt',
            'email' => '2022113330@uac.pt', 'email_verified' => true, 'picture' => 'https://s.gravatar.com/avatar/x.png',
        ]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $this->assertSame('2022113330', User::where('email', '2022113330@uac.pt')->value('name'));
    }

    public function test_name_falls_back_to_the_email_when_auth0_sends_nothing_else(): void
    {
        $this->auth0Returns(['sub' => 'auth0|3', 'email' => 'rui@uac.pt', 'email_verified' => true]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $this->assertSame('rui@uac.pt', User::where('email', 'rui@uac.pt')->value('name'));
    }

    public function test_picture_is_updated_on_each_login_but_name_is_not(): void
    {
        $user = User::factory()->create(['name' => 'Nome Local', 'auth0_id' => 'google-oauth2|4', 'avatar_url' => 'https://lh3.googleusercontent.com/a/antiga.jpg']);
        $this->auth0Returns([
            'sub' => 'google-oauth2|4', 'given_name' => 'Outro', 'family_name' => 'Nome',
            'email' => $user->email, 'email_verified' => true, 'picture' => 'https://lh3.googleusercontent.com/a/nova.jpg',
        ]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $user->refresh();
        $this->assertSame('Nome Local', $user->name);
        $this->assertSame('https://lh3.googleusercontent.com/a/nova.jpg', $user->avatar_url);
    }

    public function test_a_picture_that_is_not_https_is_ignored(): void
    {
        $this->auth0Returns([
            'sub' => 'auth0|5', 'given_name' => 'Eva', 'email' => 'eva@uac.pt', 'email_verified' => true,
            'picture' => 'javascript:alert(1)',
        ]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $this->assertNull(User::where('email', 'eva@uac.pt')->value('avatar_url'));
    }

    public function test_account_menu_shows_the_picture_when_there_is_one(): void
    {
        $this->actingAs(User::factory()->create(['avatar_url' => 'https://lh3.googleusercontent.com/a/ana.jpg']))
            ->get('/')
            ->assertSee('src="https://lh3.googleusercontent.com/a/ana.jpg"', false)
            ->assertDontSee('bi-person-circle', false);
    }

    public function test_account_menu_shows_the_icon_without_a_picture(): void
    {
        $this->actingAs(User::factory()->create(['avatar_url' => null]))
            ->get('/')
            ->assertSee('bi-person-circle', false);
    }

    public function test_users_list_and_profile_page_show_pictures(): void
    {
        $admin = User::factory()->admin()->create();
        $person = User::factory()->create(['avatar_url' => 'https://s.gravatar.com/avatar/pessoa.png']);

        $this->actingAs($admin)->get('/users')->assertSee('src="https://s.gravatar.com/avatar/pessoa.png"', false);
        $this->actingAs($admin)->get("/users/{$person->id}")->assertSee('src="https://s.gravatar.com/avatar/pessoa.png"', false);
    }

    public function test_api_returns_the_picture(): void
    {
        $user = User::factory()->create(['avatar_url' => 'https://s.gravatar.com/avatar/api.png']);
        Sanctum::actingAs($user);

        $this->getJson('/api/user/profile')->assertJsonPath('data.avatar_url', 'https://s.gravatar.com/avatar/api.png');
    }
}
