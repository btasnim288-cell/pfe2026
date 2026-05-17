<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        View::composer(
            ['employeur.*', 'employeur.*.*', 'employeur.*.*.*'],
            function ($view) {
                $view->with([
                    'notifications' => collect(), // ← collect() vide, AUCUNE requête DB
                ]);
            }
        );
    }
}