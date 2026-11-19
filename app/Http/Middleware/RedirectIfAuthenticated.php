<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle($request, Closure $next, ...$guards)
{
    if (Auth::check()) {

        $role = Auth::user()->role->role_nom;

        return match ($role) { 
            'agent' => redirect()
                ->route('template.PageFormulaire')
                ->with('success', 'Vous êtes déjà connecté'),

            'manager' => redirect()
                ->route('template.PageAccueil')
                ->with('success', 'Vous êtes déjà connecté'),

            'directeur' => redirect()
                ->route('utilisateurs.index')
                ->with('success', 'Vous êtes déjà connecté'),

            default => redirect('/')->with('success', 'Vous êtes déjà connecté'),
        };
    }

    return $next($request);
}
}
