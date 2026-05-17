<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, string ...$guards): mixed
    {
        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                return match($guard) {
                    'candidat'  => redirect()->route('candidat.dashboard'),
                    'employeur' => redirect()->route('employeur.dashboard'),
                    'admin'     => redirect()->route('admin.dashboard'),
                    default     => redirect('/'),
                };
            }
        }
        return $next($request);
    }
}