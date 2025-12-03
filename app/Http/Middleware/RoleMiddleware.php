<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = auth()->user();

        // proteger si no hay usuario o no tiene rol
        if (!$user || !$user->role || $user->role->name !== $role) {
            abort(403, 'Acceso denegado');
        }

        return $next($request);
    }
}
