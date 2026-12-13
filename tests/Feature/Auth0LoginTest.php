<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class Auth0LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.auth0.client_id' => 'cliente-teste',
            'services.auth0.client_secret' => 'segredo-teste',
            'services.auth0.domain' => 'equipshare-teste.eu.auth0.com',
            'services.auth0.base_url' => 'https://equipshare-teste.eu.auth0.com',
            'services.auth0.redirect' => 'http://localhost/auth/callback',
        ]);
    }

    // Simula a resposta do Auth0 depois do login
    private function auth0Returns(array $profile): void
    {
        $user = (new SocialiteUser())->setRaw($profile)->map([
            'id' => $profile['sub'],
            'name' => $profile['name'] ?? null,
            'email' => $profile['email'] ?? null,
        ]);

        $provider = Mockery::mock(\Laravel\Socialite\Contracts\Provider::class);
        $provider->shouldReceive('user')->andReturn($user);
        Socialite::shouldReceive('driver')->with('auth0')->andReturn($provider);
    }

    private function auth0Throws(\Throwable $e): void
    {
        $provider = Mockery::mock(\Laravel\Socialite\Contracts\Provider::class);
        $provider->shouldReceive('user')->andThrow($e);
        Socialite::shouldReceive('driver')->with('auth0')->andReturn($provider);
    }

    public function test_login_goes_straight_to_auth0(): void
    {
        $this->get('/login')->assertRedirect(route('auth0.redirect'));
    }

    public function test_login_page_shows_the_error_instead_of_redirecting(): void
    {
        $this->withSession(['error' => 'Confirme o seu email no Auth0 antes de entrar.'])
            ->get('/login')
            ->assertOk()
            ->assertSee('Confirme o seu email no Auth0 antes de entrar.')
            ->assertSee('Entrar com Auth0')
            ->assertSee(route('auth0.redirect'), false)
            ->assertDontSee('name="password"', false);
    }

    public function test_a_refused_login_stops_on_the_login_page_without_looping(): void
    {
        $this->auth0Returns(['sub' => 'auth0|pendente', 'name' => 'Pendente', 'email' => 'pendente@uac.pt', 'email_verified' => false]);

        $this->followingRedirects()
            ->get('/auth/callback?code=abc&state=xyz')
            ->assertOk()
            ->assertSee('Confirme o seu email no Auth0 antes de entrar.')
            ->assertSee('Entrar com Auth0');

        $this->assertGuest();
    }

    public function test_redirect_sends_to_auth0(): void
    {
        $response = $this->get('/auth/redirect');

        $response->assertRedirect();
        $this->assertSame('equipshare-teste.eu.auth0.com', parse_url($response->headers->get('Location'), PHP_URL_HOST));
    }

    public function test_new_verified_person_gets_a_user_account(): void
    {
        $this->auth0Returns(['sub' => 'auth0|novo', 'name' => 'Marta Costa', 'email' => 'marta@uac.pt', 'email_verified' => true]);

        $this->get('/auth/callback?code=abc&state=xyz')->assertRedirect(route('home'));

        $user = User::where('email', 'marta@uac.pt')->first();
        $this->assertNotNull($user);
        $this->assertSame('user', $user->role);
        $this->assertSame('auth0|novo', $user->auth0_id);
        $this->assertNotNull($user->email_verified_at);
        $this->assertAuthenticatedAs($user);
    }

    public function test_existing_account_is_linked_by_verified_email(): void
    {
        $existing = User::factory()->create(['email' => 'Ana@UAC.pt', 'role' => 'manager', 'auth0_id' => null]);
        $this->auth0Returns(['sub' => 'google-oauth2|ana', 'name' => 'Ana', 'email' => 'ana@uac.pt', 'email_verified' => true]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $this->assertSame(1, User::count());
        $existing->refresh();
        $this->assertSame('google-oauth2|ana', $existing->auth0_id);
        $this->assertSame('manager', $existing->role);
        $this->assertAuthenticatedAs($existing);
    }

    public function test_known_auth0_id_logs_in_even_if_email_changed(): void
    {
        $existing = User::factory()->create(['email' => 'antigo@uac.pt', 'name' => 'Nome Local', 'auth0_id' => 'auth0|123']);
        $this->auth0Returns(['sub' => 'auth0|123', 'name' => 'Outro Nome', 'email' => 'novo@uac.pt', 'email_verified' => false]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $this->assertAuthenticatedAs($existing);
        $existing->refresh();
        $this->assertSame('antigo@uac.pt', $existing->email);
        $this->assertSame('Nome Local', $existing->name);
        $this->assertSame(1, User::count());
    }

    public function test_account_linked_to_another_auth0_identity_is_refused(): void
    {
        $existing = User::factory()->create(['email' => 'rita@uac.pt', 'auth0_id' => 'google-oauth2|rita']);
        $this->auth0Returns(['sub' => 'auth0|outra', 'name' => 'Rita', 'email' => 'rita@uac.pt', 'email_verified' => true]);

        $this->get('/auth/callback?code=abc&state=xyz')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
        $this->assertSame('google-oauth2|rita', $existing->fresh()->auth0_id);
    }

    public function test_unverified_email_is_refused(): void
    {
        User::factory()->admin()->create(['email' => 'admin@uac.pt']);
        $this->auth0Returns(['sub' => 'auth0|intruso', 'name' => 'Intruso', 'email' => 'admin@uac.pt', 'email_verified' => false]);

        $this->get('/auth/callback?code=abc&state=xyz')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Confirme o seu email no Auth0 antes de entrar.');

        $this->assertGuest();
        $this->assertSame(1, User::count());
        $this->assertNull(User::first()->auth0_id);
    }

    public function test_missing_email_is_refused(): void
    {
        $this->auth0Returns(['sub' => 'twitter|sememail', 'name' => 'Sem Email']);

        $this->get('/auth/callback?code=abc&state=xyz')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        $this->assertGuest();
        $this->assertSame(0, User::count());
    }

    public function test_auth0_error_or_bad_state_returns_to_login(): void
    {
        $this->auth0Throws(new InvalidStateException());

        $this->get('/auth/callback?code=abc&state=adulterado')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', 'Não foi possível iniciar sessão com o Auth0. Tente novamente.');
        $this->assertGuest();

        $this->get('/auth/callback?error=access_denied&error_description=User%20cancelled')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_admin_goes_to_dashboard_after_login(): void
    {
        User::factory()->admin()->create(['auth0_id' => 'auth0|admin']);
        $this->auth0Returns(['sub' => 'auth0|admin', 'name' => 'Admin', 'email' => 'admin@uac.pt', 'email_verified' => true]);

        $this->get('/auth/callback?code=abc&state=xyz')->assertRedirect(route('dashboard'));
    }

    public function test_logout_ends_session_and_goes_to_auth0_logout(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post('/logout');

        $this->assertGuest();
        $location = $response->headers->get('Location');
        $this->assertStringStartsWith('https://equipshare-teste.eu.auth0.com/v2/logout?', $location);
        $this->assertStringContainsString('client_id=cliente-teste', $location);
        $this->assertStringContainsString('returnTo=' . urlencode(rtrim(config('app.url'), '/')), $location);
    }

    public function test_old_login_routes_are_gone(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/two-factor')->assertNotFound();
        $this->postJson('/api/login', ['email' => 'a@uac.pt', 'password' => 'x'])->assertNotFound();
        $this->postJson('/api/register', [])->assertNotFound();
        $this->post('/passkeys/login')->assertNotFound();
        $this->get('/forgot-password')->assertNotFound();
        $this->post('/login', ['email' => 'a@uac.pt', 'password' => 'x'])->assertStatus(405);
    }

    public function test_signed_in_people_are_sent_home_from_the_login_page(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/login')->assertRedirect(route('home'));
    }

    private function configureManagement(): void
    {
        config([
            'services.auth0_management.client_id' => 'gestao-teste',
            'services.auth0_management.client_secret' => 'segredo-gestao',
        ]);
        Cache::flush();
    }

    public function test_login_copies_role_to_auth0(): void
    {
        $this->configureManagement();
        Http::fake([
            '*/oauth/token' => Http::response(['access_token' => 't', 'expires_in' => 86400]),
            '*/api/v2/roles*' => fn (HttpRequest $r) => Http::response([['id' => 'rol_' . $r->data()['name_filter'], 'name' => $r->data()['name_filter']]]),
            '*/api/v2/users/*/roles' => fn (HttpRequest $r) => $r->method() === 'GET' ? Http::response([]) : Http::response(null, 204),
        ]);
        User::factory()->create(['auth0_id' => 'auth0|gestor', 'role' => 'manager']);
        $this->auth0Returns(['sub' => 'auth0|gestor', 'name' => 'G', 'email' => 'g@uac.pt', 'email_verified' => true]);

        $this->get('/auth/callback?code=abc&state=xyz');

        $this->assertAuthenticated();
        Http::assertSent(fn (HttpRequest $r) => $r->method() === 'POST'
            && str_ends_with($r->url(), '/api/v2/users/' . rawurlencode('auth0|gestor') . '/roles')
            && $r->data() === ['roles' => ['rol_Gestor']]);
    }

    public function test_login_still_works_when_role_copy_fails(): void
    {
        $this->configureManagement();
        Http::fake(['*' => Http::response(['error' => 'server_error'], 500)]);
        Log::spy();
        $user = User::factory()->create(['auth0_id' => 'auth0|rui']);
        $this->auth0Returns(['sub' => 'auth0|rui', 'name' => 'Rui', 'email' => 'rui@uac.pt', 'email_verified' => true]);

        $this->get('/auth/callback?code=abc&state=xyz')->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
        Log::shouldHaveReceived('warning')->withArgs(fn ($message) => str_contains($message, 'perfil'))->once();
    }

    public function test_logout_returns_to_app_url_even_behind_a_proxy(): void
    {
        config(['app.url' => 'https://equipshare.laravel.cloud']);
        $this->actingAs(User::factory()->create());

        $location = $this->post('/logout')->headers->get('Location');

        $this->assertStringContainsString('returnTo=' . urlencode('https://equipshare.laravel.cloud'), $location);
    }
}
