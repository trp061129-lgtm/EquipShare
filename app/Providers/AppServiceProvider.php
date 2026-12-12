<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use SocialiteProviders\Auth0\Auth0ExtendSocialite;
use SocialiteProviders\Manager\SocialiteWasCalled;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // A interface usa Bootstrap 5: a paginação segue o mesmo estilo
        Paginator::useBootstrapFive();

        // Login pelo Auth0: regista o driver 'auth0' no Socialite
        Event::listen(SocialiteWasCalled::class, [Auth0ExtendSocialite::class, 'handle']);

        // Administrador: acesso total
        Gate::define('access-admin', function (User $user): bool {
            return $user->isAdmin();
        });

        // Devoluções e indisponibilidades: Administrador ou Gestor/Técnico
        Gate::define('manage-maintenance', function (User $user): bool {
            return $user->isAdmin() || $user->isManager();
        });
    }
}
