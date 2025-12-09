<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Si no está autenticado
        if (!auth()->check()) {
            abort(403, 'No autorizado');
        }

        // Si el rol del usuario NO está dentro de los roles permitidos
        if (!in_array(auth()->user()->role->value, $roles)) {
            abort(403, 'Acceso denegado');
        }

        return $next($request);
    }
}