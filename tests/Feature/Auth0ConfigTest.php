<?php

namespace Tests\Feature;

use Laravel\Socialite\Facades\Socialite;
use SocialiteProviders\Auth0\Provider as Auth0Provider;
use Tests\TestCase;

class Auth0ConfigTest extends TestCase
{
    public function test_the_auth0_driver_is_registered(): void
    {
        config([
            'services.auth0.client_id' => 'cliente-teste',
            'services.auth0.client_secret' => 'segredo-teste',
            'services.auth0.base_url' => 'https://equipshare-teste.eu.auth0.com',
            'services.auth0.redirect' => 'http://localhost/auth/callback',
        ]);

        $this->assertInstanceOf(Auth0Provider::class, Socialite::driver('auth0'));
    }

    public function test_the_redirect_defaults_to_the_callback_on_app_url(): void
    {
        $this->assertSame(rtrim(config('app.url'), '/') . '/auth/callback', config('services.auth0.redirect'));
    }

    public function test_the_auth0_role_names_have_portuguese_defaults(): void
    {
        $this->assertSame(
            ['admin' => 'Administrador', 'manager' => 'Gestor', 'user' => 'Utilizador'],
            config('services.auth0_management.roles')
        );
    }
}
