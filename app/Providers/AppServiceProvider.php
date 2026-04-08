<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;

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
        // ✅ Bootstrap pagination style
        Paginator::useBootstrap();

        // ✅ Header categories
        View::composer('*', function ($view) {
            $view->with('headerCategories', Category::orderBy('name')->get());
        });
    }
}