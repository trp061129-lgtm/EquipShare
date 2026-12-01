<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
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
