<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // Login pelo Auth0 (Laravel Socialite + socialiteproviders/auth0)
    'auth0' => [
        'client_id' => env('AUTH0_CLIENT_ID'),
        'client_secret' => env('AUTH0_CLIENT_SECRET'),
        'redirect' => env('AUTH0_REDIRECT_URI') ?: rtrim((string) env('APP_URL', 'http://localhost'), '/') . '/auth/callback',
        // Aceita o domínio com ou sem https:// e sem barra final
        'domain' => preg_replace('#^https?://#', '', rtrim((string) env('AUTH0_DOMAIN'), '/')) ?: null,
        'base_url' => env('AUTH0_DOMAIN') ? 'https://' . preg_replace('#^https?://#', '', rtrim((string) env('AUTH0_DOMAIN'), '/')) : null,
    ],

    // Management API do Auth0 (aplicação "Machine to Machine"): apagar contas e copiar perfis
    'auth0_management' => [
        'client_id' => env('AUTH0_MANAGEMENT_CLIENT_ID'),
        'client_secret' => env('AUTH0_MANAGEMENT_CLIENT_SECRET'),
        // Nome de cada perfil da EquipShare no Auth0 (User Management → Roles)
        'roles' => [
            'admin' => env('AUTH0_ROLE_ADMIN') ?: 'Administrador',
            'manager' => env('AUTH0_ROLE_MANAGER') ?: 'Gestor',
            'user' => env('AUTH0_ROLE_USER') ?: 'Utilizador',
        ],
    ],

];
