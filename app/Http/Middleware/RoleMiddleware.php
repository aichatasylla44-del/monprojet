<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('template.login');
        }

        if (!in_array(
    strtolower(Auth::user()->role->role_nom),
    array_map('strtolower', $roles)
)) {
    abort(403, 'Accès refusé');
}
        return $next($request);
    }
}

