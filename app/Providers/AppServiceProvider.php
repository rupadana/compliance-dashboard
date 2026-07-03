<?php

namespace App\Providers;

use App\Models\Risk;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $view->with('openRiskCount', Schema::hasTable('risks')
                ? Risk::whereIn('status', ['open', 'mitigating'])->count()
                : 0);
        });
    }
}
