<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        View::composer('components.navbar', function ($view) {
            $allCategories = collect();

            if (Schema::hasTable('categories')) {
                $allCategories = Category::orderBy('name')->get();
            }

            $view->with('allCategories', $allCategories);
        });
    }
}
