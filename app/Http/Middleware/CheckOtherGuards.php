<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckOtherGuards
{
    public function handle(Request $request, Closure $next, string $targetGuard): mixed
    {
        // Si connecté sur un autre guard, déconnecter d'abord
        $allGuards = ['candidat', 'employeur', 'admin'];

        foreach ($allGuards as $guard) {
            if ($guard !== $targetGuard && Auth::guard($guard)->check()) {
                // Déconnecter l'autre session
                Auth::guard($guard)->logout();
            }
        }

        return $next($request);
    }
}