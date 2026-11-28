<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // API middleware - Configure Sanctum for browser and SPA requests
        $middleware->api(
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            'stateful:auth.token,sanctum_token',
        );

        // Trust proxy headers for API rate limiting
        $middleware->statefulApi();

        // Redirect Admins to dashboard (optional middleware group)
        $middleware->redirectGuestsTo('/login');;
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
