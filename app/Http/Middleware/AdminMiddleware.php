<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica se o utilizador está autenticado e se é admin
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Se não for admin, bloqueia o acesso (Erro 403)
        abort(403, 'Acesso restrito a administradores.');
    }
}
