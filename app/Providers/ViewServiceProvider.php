<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Category;

class ViewServiceProvider extends ServiceProvider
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
        // Share active categories with all views
        View::composer('*', function ($view) {
            try {
                $categories = Category::active()->ordered()->get();
                $view->with('categories', $categories);
            } catch (\Exception $e) {
                // If categories table doesn't exist yet, don't share anything
                $view->with('categories', collect());
            }
        });
    }
}
