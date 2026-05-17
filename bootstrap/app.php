<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // ✅ Redirection des guests selon le guard utilisé
        $middleware->redirectGuestsTo(function (Request $request) {
            if (str_starts_with($request->path(), 'admin')) {
                return route('admin.login');
            }
            if (str_starts_with($request->path(), 'employeur')) {
                return route('employeur.login');
            }
            return route('candidat.login');
        });

        // ✅ Redirection des users déjà connectés
        $middleware->redirectUsersTo(function (Request $request) {
            if (str_starts_with($request->path(), 'admin')) {
                return route('admin.dashboard');
            }
            if (str_starts_with($request->path(), 'employeur')) {
                return route('employeur.dashboard');
            }
            return route('candidat.dashboard');
        });

        // ✅ Middleware personnalisé
        $middleware->alias([
            'check.guard' => \App\Http\Middleware\CheckOtherGuards::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();